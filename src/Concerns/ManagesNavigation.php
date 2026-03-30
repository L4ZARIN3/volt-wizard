<?php

declare(strict_types=1);

namespace VoltWizard\Concerns;

/**
 * Wizard navigation, validation, completion, and child-component communication.
 *
 * Communication flow for component-based steps:
 *
 *   Child component (InteractsWithWizard)
 *       ─dispatch browser event──▶  Alpine listener on wizard.blade.php
 *       ─filters by wizardId────▶  $wire.call('onStepStateMerged', ...)
 *
 * The parent also exposes Livewire `#[On()]` listeners so that view-based
 * steps (or direct testing) can communicate without the Alpine bridge.
 */
trait ManagesNavigation
{
    /**
     * Ordered slugs the user has visited (enables proper "back" navigation).
     *
     * @var list<string>
     */
    public array $stepHistory = [];

    /**
     * Whether the wizard finished successfully.
     */
    public bool $wizardCompleted = false;

    /**
     * Whether an asynchronous completion handler is running.
     */
    public bool $wizardProcessing = false;

    /**
     * Direction hint consumed by Alpine for the slide animation.
     * Cleared after every Livewire hydration so the animation plays only once.
     */
    public string $animDirection = '';

    /**
     * Unlocked by a child component when its local rules pass.
     *
     * For component-based steps that handle their own validation,
     * this flag determines whether the "Next" button is enabled.
     * It is reset to `false` on every step change.
     */
    public bool $stepCanProceed = false;

    /* ─── Inbound events from child step components ─────────────────── */

    /**
     * Accept a single key-value state update from a child component.
     */
    #[\Livewire\Attributes\On('wizard-state-updated')]
    public function onStepStateUpdated(string $key, mixed $value): void
    {
        $this->setState($key, $value);
    }

    /**
     * Accept a merged state payload from a child component.
     */
    #[\Livewire\Attributes\On('wizard-state-merged')]
    public function onStepStateMerged(array $data): void
    {
        $this->mergeState($data);
    }

    /**
     * A child component signals that its step is complete —
     * automatically advance to the next step.
     */
    #[\Livewire\Attributes\On('wizard-step-completed')]
    public function onStepCompleted(): void
    {
        $this->nextStep();
    }

    /**
     * A child component tells us whether its local validation passed,
     * controlling the enabled state of the "Next" button.
     */
    #[\Livewire\Attributes\On('wizard-step-can-proceed')]
    public function onStepCanProceed(bool $canProceed = true): void
    {
        $this->stepCanProceed = $canProceed;
    }

    /**
     * A child component requests navigation to a specific step.
     */
    #[\Livewire\Attributes\On('wizard-child-go-to-step')]
    public function onChildGoToStep(string $slug): void
    {
        $this->goToStep($slug);
    }

    /* ─── Public navigation actions ─────────────────────────────────── */

    /**
     * Can the user click "Next" right now?
     *
     * - Component steps without wizard-level rules: defers to `$stepCanProceed`.
     * - View steps with rules: checks that all required fields have non-empty values.
     * - Steps with no rules at all: always true.
     */
    public function canProceed(): bool
    {
        $step = $this->currentStep();

        if ($step === null) {
            return false;
        }

        // Component-based steps without wizard-level rules delegate to stepCanProceed
        if ($step->isComponent() && $step->getRules() === []) {
            return $this->stepCanProceed;
        }

        $required = $step->getRequiredFields();

        if ($required === []) {
            return true;
        }

        foreach ($required as $field) {
            $val = data_get($this->wizardState, $field);

            if ($val === null || $val === '' || $val === []) {
                return false;
            }
        }

        return true;
    }

    /**
     * Move forward: validate → beforeLeave hook → resolve next → go.
     *
     * When the current step is the last one, the wizard completes instead.
     */
    public function nextStep(): void
    {
        $current = $this->currentStep();

        if ($current === null) {
            return;
        }

        if (! $this->runStepValidation()) {
            return;
        }

        if (! $current->fireBeforeLeave($this->wizardState)) {
            return;
        }

        $nextSlug = $this->resolveNextStepSlug();

        if ($nextSlug === null) {
            $this->finishWizard();

            return;
        }

        $this->goToStep($nextSlug, 'forward');
    }

    /**
     * Move backward using the navigation history.
     */
    public function previousStep(): void
    {
        $prevSlug = $this->resolvePreviousStepSlug();

        if ($prevSlug === null) {
            return;
        }

        $fromSlug = $this->currentStepSlug;

        array_pop($this->stepHistory);

        $this->currentStepSlug = $prevSlug;
        $this->animDirection   = 'backward';
        $this->stepCanProceed  = false;

        $this->currentStep()?->fireOnEnter($this->wizardState);

        $this->onStepChanged($fromSlug, $prevSlug, 'backward');
        $this->dispatch('wizard-step-changed', slug: $prevSlug, direction: 'backward');
    }

    /**
     * Jump to an arbitrary step by slug.
     *
     * The step must exist and satisfy its `showWhen` condition.
     */
    public function goToStep(string $slug, string $direction = 'forward'): void
    {
        $target = $this->findStep($slug);

        if ($target === null || ! $target->shouldShow($this->wizardState)) {
            return;
        }

        $fromSlug = $this->currentStepSlug;

        $this->currentStepSlug = $slug;
        $this->animDirection   = $direction;
        $this->stepCanProceed  = false;

        if ($direction === 'forward') {
            $this->stepHistory[] = $slug;
        }

        $target->fireOnEnter($this->wizardState);

        $this->onStepChanged($fromSlug, $slug, $direction);
        $this->dispatch('wizard-step-changed', slug: $slug, direction: $direction);
    }

    /**
     * Cancel the wizard — runs the `onCancel()` hook, then resets.
     */
    public function cancelWizard(): void
    {
        $this->onCancel();
        $this->resetWizard();
    }

    /**
     * Hard-reset every piece of wizard state back to initial values.
     */
    public function resetWizard(): void
    {
        $this->wizardState      = $this->initialState();
        $this->currentStepSlug  = '';
        $this->stepHistory      = [];
        $this->wizardCompleted  = false;
        $this->wizardProcessing = false;
        $this->stepCanProceed   = false;
        $this->animDirection    = '';

        $this->resetValidation();
        $this->initializeStep();

        $this->dispatch('wizard-reset');
    }

    /* ─── Completion ────────────────────────────────────────────────── */

    /**
     * Run the user-defined completion handler and mark the wizard done.
     */
    protected function finishWizard(): void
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
     * Validate the current step's fields using Livewire's built-in validation.
     *
     * Component steps without wizard-level rules are skipped — their child
     * component handles validation and communicates via `stepCanProceed`.
     */
    protected function runStepValidation(): bool
    {
        $step = $this->currentStep();

        if ($step === null) {
            return true;
        }

        $rules = $step->getRules();

        if ($rules === []) {
            return true;
        }

        // Prefix every rule key with "wizardState." so Livewire validates
        // against the correct public property path.
        $prefixedRules    = [];
        $prefixedMessages = [];

        foreach ($rules as $field => $rule) {
            $prefixedRules["wizardState.{$field}"] = $rule;
        }

        foreach ($step->getMessages() as $field => $msg) {
            $prefixedMessages["wizardState.{$field}"] = $msg;
        }

        $this->validate($prefixedRules, $prefixedMessages);

        return true;
    }

    /* ─── User-overridable hooks ────────────────────────────────────── */

    /**
     * Called once after the wizard completes successfully.
     *
     * @param  array<string, mixed>  $state  The full wizard state
     */
    public function onComplete(array $state): void {}

    /**
     * Called when the user cancels the wizard (before reset).
     */
    public function onCancel(): void {}

    /**
     * Called when `onComplete()` throws an exception.
     */
    public function onError(\Throwable $e): void {}

    /**
     * Called whenever the active step changes. Useful for analytics/logging.
     */
    public function onStepChanged(string $from, string $to, string $direction): void {}
}
