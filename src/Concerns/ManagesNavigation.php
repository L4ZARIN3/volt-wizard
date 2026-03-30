<?php

declare(strict_types=1);

namespace VoltWizard\Concerns;

trait ManagesNavigation
{
    /**
     * Navigation history stack. Serialized by Livewire — Octane-safe.
     */
    public array $stepHistory = [];

    /**
     * Whether the wizard is in a completed state.
     */
    public bool $wizardCompleted = false;

    /**
     * Whether an async operation is in progress.
     */
    public bool $wizardProcessing = false;

    /**
     * Animation direction hint for the frontend.
     */
    public string $animDirection = '';

    /**
     * Whether the current step has been unlocked by a child component.
     *
     * For component-based steps that manage their own validation,
     * this flag is set to true when the child emits 'wizard-step-can-proceed'.
     * It is reset to false on every step change.
     */
    public bool $stepCanProceed = false;

    /* ─── Listeners for step components ─────────────────────────────── */

    /**
     * Receive a single state update from a step component.
     */
    #[\Livewire\Attributes\On('wizard-state-updated')]
    public function onStepStateUpdated(string $key, mixed $value): void
    {
        $this->setState($key, $value);
    }

    /**
     * Receive merged state from a step component.
     */
    #[\Livewire\Attributes\On('wizard-state-merged')]
    public function onStepStateMerged(array $data): void
    {
        $this->mergeState($data);
    }

    /**
     * A step component signals it's done (e.g. QR scanned).
     * Auto-advance to the next step.
     */
    #[\Livewire\Attributes\On('wizard-step-completed')]
    public function onStepCompleted(): void
    {
        $this->nextStep();
    }

    /**
     * A child component signals that its local rules passed.
     * Unlocks the "Next" button in the parent wizard.
     */
    #[\Livewire\Attributes\On('wizard-step-can-proceed')]
    public function onStepCanProceed(bool $canProceed = true): void
    {
        $this->stepCanProceed = $canProceed;
    }

    /* ─── Navigation actions ────────────────────────────────────────── */

    /**
     * Check if the current step allows proceeding.
     *
     * For component-based steps without wizard-level rules, the child
     * component controls this via the 'wizard-step-can-proceed' event.
     * For view-based steps, required fields from the step's rules are checked.
     */
    public function canProceed(): bool
    {
        $step = $this->currentStep();

        if (! $step) {
            return false;
        }

        // Component steps without wizard-level rules: defer to stepCanProceed
        if ($step->isComponent() && empty($step->getRules())) {
            return $this->stepCanProceed;
        }

        $requiredFields = $step->getRequiredFields();

        // No required fields = always can proceed
        if (empty($requiredFields)) {
            return true;
        }

        foreach ($requiredFields as $field) {
            $value = data_get($this->wizardState, $field);

            if ($value === null || $value === '' || $value === []) {
                return false;
            }
        }

        return true;
    }

    /**
     * Navigate to the next step.
     */
    public function nextStep(): void
    {
        $current = $this->currentStep();

        if (! $current) {
            return;
        }

        // Validate current step
        if (! $this->validateCurrentStep()) {
            return;
        }

        // Fire beforeLeave hook
        if (! $current->fireBeforeLeave($this->wizardState)) {
            return;
        }

        // Resolve next step
        $nextSlug = $this->resolveNextStepSlug();

        if ($nextSlug === null) {
            // We're at the last step — complete the wizard
            $this->completeWizard();
            return;
        }

        $this->goToStep($nextSlug, 'forward');
    }

    /**
     * Navigate to the previous step.
     */
    public function previousStep(): void
    {
        $prevSlug = $this->resolvePreviousStepSlug();

        if ($prevSlug === null) {
            return;
        }

        $fromSlug = $this->currentStepSlug;

        // Pop the current step from history
        array_pop($this->stepHistory);

        $this->currentStepSlug = $prevSlug;
        $this->animDirection = 'backward';
        $this->stepCanProceed = false;

        $step = $this->currentStep();
        $step?->fireOnEnter($this->wizardState);

        $this->onStepChanged($fromSlug, $prevSlug, 'backward');
        $this->dispatch('wizard-step-changed', slug: $prevSlug, direction: 'backward');
    }

    /**
     * Jump to a specific step by slug (only if reachable from history).
     */
    public function goToStep(string $slug, string $direction = 'forward'): void
    {
        $step = $this->findStep($slug);

        if (! $step || ! $step->shouldShow($this->wizardState)) {
            return;
        }

        $fromSlug = $this->currentStepSlug;

        $this->currentStepSlug = $slug;
        $this->animDirection = $direction;
        $this->stepCanProceed = false;

        if ($direction === 'forward') {
            $this->stepHistory[] = $slug;
        }

        $step->fireOnEnter($this->wizardState);

        $this->onStepChanged($fromSlug, $slug, $direction);
        $this->dispatch('wizard-step-changed', slug: $slug, direction: $direction);
    }

    /**
     * Cancel the wizard — resets everything.
     */
    public function cancelWizard(): void
    {
        $this->onCancel();
        $this->resetWizard();
    }

    /**
     * Reset wizard to its initial state.
     */
    public function resetWizard(): void
    {
        $this->wizardState = $this->initialState();
        $this->currentStepSlug = '';
        $this->stepHistory = [];
        $this->wizardCompleted = false;
        $this->wizardProcessing = false;
        $this->stepCanProceed = false;
        $this->animDirection = '';
        $this->resetValidation();

        $this->initializeStep();

        $this->dispatch('wizard-reset');
    }

    /* ─── Completion ────────────────────────────────────────────────── */

    /**
     * Complete the wizard.
     */
    protected function completeWizard(): void
    {
        $this->wizardProcessing = true;

        try {
            $this->onComplete($this->wizardState);
            $this->wizardCompleted = true;
            $this->dispatch('wizard-completed', state: $this->wizardState);
        } catch (\Throwable $e) {
            $this->addError('wizard', $e->getMessage());
            $this->onError($e);
            throw $e;
        } finally {
            $this->wizardProcessing = false;
        }
    }

    /* ─── Validation ────────────────────────────────────────────────── */

    /**
     * Validate the current step's fields.
     *
     * For component-based steps without wizard-level rules, validation
     * is handled by the child component itself — we trust stepCanProceed.
     */
    protected function validateCurrentStep(): bool
    {
        $step = $this->currentStep();

        if (! $step) {
            return true;
        }

        $rules = $step->getRules();

        // Component steps without wizard-level rules: child already validated
        if ($step->isComponent() && empty($rules)) {
            return true;
        }

        if (empty($rules)) {
            return true;
        }

        // Prefix rules with "wizardState." for Livewire validation
        $prefixedRules = [];
        foreach ($rules as $field => $rule) {
            $prefixedRules["wizardState.{$field}"] = $rule;
        }

        $prefixedMessages = [];
        foreach ($step->getMessages() as $field => $message) {
            $prefixedMessages["wizardState.{$field}"] = $message;
        }

        $this->validate($prefixedRules, $prefixedMessages);

        return true;
    }

    /* ─── Hooks (override in your wizard) ───────────────────────────── */

    /**
     * Called when the wizard is completed successfully.
     */
    public function onComplete(array $state): void
    {
        // Override this method in your wizard
    }

    /**
     * Called when the wizard is cancelled.
     */
    public function onCancel(): void
    {
        // Override this method in your wizard
    }

    /**
     * Called when an error occurs during completion.
     */
    public function onError(\Throwable $e): void
    {
        // Override this method in your wizard
    }

    /**
     * Called when a step changes. Useful for analytics.
     */
    public function onStepChanged(string $from, string $to, string $direction): void
    {
        // Override this method in your wizard
    }
}
