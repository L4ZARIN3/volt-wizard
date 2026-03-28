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
 *       // Wire inputs directly to wizardState so state is auto-synced:
 *       // wire:model.live="wizardState.name"
 *
 *       // Or call helpers for imperative sync:
 *       // $this->updateWizardState('name', $value);
 *       // $this->mergeWizardState(['name' => $value, 'email' => $email]);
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
     * Automatically sync the full wizardState to the parent wizard whenever
     * any wizardState.* property changes via wire:model.
     *
     * Livewire v3 calls updatedWizardState() for both direct updates to
     * $wizardState AND for nested key updates (e.g. wire:model="wizardState.name"),
     * making this the single hook needed for complete auto-sync.
     */
    public function updatedWizardState(): void
    {
        $this->syncStateToParent();
    }

    /**
     * Push a single state value to the parent wizard.
     */
    public function updateWizardState(string $key, mixed $value): void
    {
        $this->wizardState[$key] = $value;
        $this->syncStateToParent();
    }

    /**
     * Merge multiple state values into the parent wizard state.
     */
    public function mergeWizardState(array $data): void
    {
        $this->wizardState = array_merge($this->wizardState, $data);
        $this->syncStateToParent();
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
