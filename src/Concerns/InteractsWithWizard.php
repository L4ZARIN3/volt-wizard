<?php

declare(strict_types=1);

namespace VoltWizard\Concerns;

use Illuminate\Support\Facades\Validator;

/**
 * Use this trait in Livewire/Volt components that act as wizard steps.
 *
 * The step component receives 'wizardState' and 'wizardId' as props
 * from the parent wizard, and can push state updates back via events.
 *
 * Define validation rules in your component by overriding stepRules():
 *
 *   public function stepRules(): array
 *   {
 *       return ['name' => 'required|min:2', 'email' => 'required|email'];
 *   }
 *
 * Call $this->validateStep() to validate and auto-unlock the Next button:
 *
 *   public function updatedWizardState(): void
 *   {
 *       $this->syncStateToParent();
 *       $this->validateStep();
 *   }
 */
trait InteractsWithWizard
{
    /**
     * State from the parent wizard. Passed as prop.
     */
    public array $wizardState = [];

    /**
     * The parent wizard's Livewire component ID.
     */
    public string $wizardId = '';

    /**
     * Validation rules for this step.
     * Override this method to define rules that unlock the "Next" button.
     *
     * @return array<string, mixed>
     */
    public function stepRules(): array
    {
        return [];
    }

    /**
     * Custom validation messages for this step.
     *
     * @return array<string, string>
     */
    public function stepMessages(): array
    {
        return [];
    }

    /**
     * Automatically sync the full wizardState to the parent wizard whenever
     * any wizardState.* property changes via wire:model.
     *
     * Also validates the step rules and emits unlock/lock accordingly.
     */
    public function updatedWizardState(): void
    {
        $this->syncStateToParent();
        $this->validateStep();
    }

    /**
     * Validate this step's rules against the current wizardState.
     *
     * If validation passes, the "Next" button in the parent is unlocked.
     * If validation fails, the button is locked.
     *
     * @return bool Whether validation passed.
     */
    public function validateStep(): bool
    {
        $rules = $this->stepRules();

        if (empty($rules)) {
            // No rules means always valid — unlock the button
            $this->unlockStep();
            return true;
        }

        $validator = Validator::make($this->wizardState, $rules, $this->stepMessages());

        if ($validator->passes()) {
            $this->unlockStep();
            return true;
        }

        $this->lockStep();
        return false;
    }

    /**
     * Signal the parent wizard that this step is ready to proceed.
     * Unlocks the "Next" button.
     */
    public function unlockStep(): void
    {
        if ($this->wizardId === '') {
            return;
        }

        $this->dispatch('wizard-child-can-proceed',
            wizardId: $this->wizardId,
            canProceed: true,
        );
    }

    /**
     * Signal the parent wizard that this step is NOT ready to proceed.
     * Locks the "Next" button.
     */
    public function lockStep(): void
    {
        if ($this->wizardId === '') {
            return;
        }

        $this->dispatch('wizard-child-can-proceed',
            wizardId: $this->wizardId,
            canProceed: false,
        );
    }

    /**
     * Push a single state value to the parent wizard.
     */
    public function updateWizardState(string $key, mixed $value): void
    {
        $this->wizardState[$key] = $value;
        $this->syncStateToParent();
        $this->validateStep();
    }

    /**
     * Merge multiple state values into the parent wizard state.
     */
    public function mergeWizardState(array $data): void
    {
        $this->wizardState = array_merge($this->wizardState, $data);
        $this->syncStateToParent();
        $this->validateStep();
    }

    /**
     * Notify the parent wizard that this step is "done"
     * (e.g., QR code scanned, file uploaded, external process completed).
     * The wizard will call nextStep() automatically.
     */
    public function completeStep(): void
    {
        if ($this->wizardId === '') {
            return;
        }

        $this->dispatch('wizard-child-step-completed',
            wizardId: $this->wizardId,
        );
    }

    /**
     * Dispatch the current wizardState to the parent wizard component.
     * Used internally by updatedWizardState(), updateWizardState(), and mergeWizardState().
     */
    protected function syncStateToParent(): void
    {
        if ($this->wizardId === '') {
            return;
        }

        // Dispatch a browser event. The parent wizard's Alpine listener will
        // pick this up and call the appropriate $wire method.
        $this->dispatch('wizard-child-state-changed',
            wizardId: $this->wizardId,
            state: $this->wizardState,
        );
    }
}
