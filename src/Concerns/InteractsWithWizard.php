<?php

declare(strict_types=1);

namespace VoltWizard\Concerns;

/**
 * Use this trait in Livewire/Volt components that act as wizard steps.
 *
 * The step component receives 'wizardState' and 'wizardId' as props
 * from the parent wizard, and can push state updates back via events.
 *
 * Example (Volt class-based):
 *
 *   new class extends Component {
 *       use InteractsWithWizard;
 *
 *       public function mount(): void
 *       {
 *           $this->instances = Instance::all();
 *       }
 *
 *       // Use wire:poll for QR code updates, queries, etc.
 *   };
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
     * Automatically sync state to the parent wizard whenever any wizardState.*
     * property changes via wire:model. This is what makes ->component() behave
     * like ->view() for the Next button's canProceed() check.
     *
     * Livewire calls updatedWizardState() (and updatedWizardStateXxx() variants)
     * automatically after each wire:model update on the child component.
     */
    public function updatedWizardState(): void
    {
        $this->dispatch(
            'wizard-state-merged',
            data: $this->wizardState,
        )->to($this->wizardId);
    }

    /**
     * Push a state update to the parent wizard.
     * This dispatches an event that the wizard listens for.
     */
    public function updateWizardState(string $key, mixed $value): void
    {
        $this->wizardState[$key] = $value;

        $this->dispatch(
            'wizard-state-updated',
            key: $key,
            value: $value,
        )->to($this->wizardId);
    }

    /**
     * Push multiple state updates to the parent wizard.
     */
    public function mergeWizardState(array $data): void
    {
        $this->wizardState = array_merge($this->wizardState, $data);

        $this->dispatch(
            'wizard-state-merged',
            data: $data,
        )->to($this->wizardId);
    }

    /**
     * Notify the parent wizard that this step is "done"
     * (e.g., QR code scanned, file uploaded, external process completed).
     * The wizard will call nextStep() automatically.
     */
    public function completeStep(): void
    {
        $this->dispatch(
            'wizard-step-completed',
        )->to($this->wizardId);
    }
}
