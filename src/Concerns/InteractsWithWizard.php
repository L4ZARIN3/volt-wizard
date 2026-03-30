<?php

declare(strict_types=1);

namespace VoltWizard\Concerns;

use Illuminate\Support\Facades\Validator;

/**
 * Trait for Livewire/Volt components that act as individual wizard steps.
 *
 * The parent wizard passes `wizardState` and `wizardId` as component props.
 * This trait provides helpers to push state changes back to the parent,
 * validate local rules, and control the "Next" button.
 *
 * Communication happens through browser events that the Alpine listener
 * in the wizard Blade template intercepts and routes to the correct
 * parent wizard instance (filtered by `wizardId`).
 *
 * Usage in a Volt component:
 *
 *   new class extends Component {
 *       use InteractsWithWizard;
 *
 *       public function stepRules(): array
 *       {
 *           return ['name' => 'required|min:2'];
 *       }
 *   };
 */
trait InteractsWithWizard
{
    /**
     * Snapshot of the parent wizard's state, passed as a component prop.
     *
     * Bind inputs with `wire:model.live="wizardState.fieldName"`.
     *
     * @var array<string, mixed>
     */
    public array $wizardState = [];

    /**
     * Livewire component ID of the parent wizard.
     */
    public string $wizardId = '';

    /* ─── Overridable rule definitions ──────────────────────────────── */

    /**
     * Validation rules that must pass to unlock the "Next" button.
     *
     * @return array<string, mixed>
     */
    public function stepRules(): array
    {
        return [];
    }

    /**
     * Custom validation messages for this step's rules.
     *
     * @return array<string, string>
     */
    public function stepMessages(): array
    {
        return [];
    }

    /* ─── Automatic state sync on wire:model changes ────────────────── */

    /**
     * Livewire lifecycle hook: fires whenever any `wizardState.*` property
     * is updated via `wire:model.live`. Syncs the full state to the parent
     * and re-evaluates the step's validation rules.
     */
    public function updatedWizardState(): void
    {
        $this->syncStateToParent();
        $this->validateStep();
    }

    /* ─── Validation ────────────────────────────────────────────────── */

    /**
     * Run this step's rules against `wizardState`. If they pass the
     * "Next" button is unlocked; otherwise it is locked.
     *
     * @return bool Whether validation passed.
     */
    public function validateStep(): bool
    {
        $rules = $this->stepRules();

        if ($rules === []) {
            $this->unlockStep();

            return true;
        }

        $result = Validator::make(
            $this->wizardState,
            $rules,
            $this->stepMessages(),
        );

        if ($result->passes()) {
            $this->unlockStep();

            return true;
        }

        $this->lockStep();

        return false;
    }

    /* ─── Button control ────────────────────────────────────────────── */

    /**
     * Tell the parent wizard that this step is ready to proceed.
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
     * Tell the parent wizard that this step is NOT ready to proceed.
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

    /* ─── Imperative state helpers ──────────────────────────────────── */

    /**
     * Set a single field in `wizardState`, sync to parent, and re-validate.
     */
    public function updateWizardState(string $key, mixed $value): void
    {
        $this->wizardState[$key] = $value;
        $this->syncStateToParent();
        $this->validateStep();
    }

    /**
     * Merge multiple values into `wizardState`, sync, and re-validate.
     */
    public function mergeWizardState(array $data): void
    {
        $this->wizardState = array_merge($this->wizardState, $data);
        $this->syncStateToParent();
        $this->validateStep();
    }

    /**
     * Signal the parent that this step is done (e.g. external process finished).
     * The wizard will automatically advance to the next step.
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
     * Tell the parent wizard to jump to a specific step by slug.
     *
     * Useful for navigating to shared steps like error screens,
     * confirmation pages, or any arbitrary step from within a component step.
     */
    public function goToStep(string $slug): void
    {
        if ($this->wizardId === '') {
            return;
        }

        $this->dispatch('wizard-child-go-to-step',
            wizardId: $this->wizardId,
            slug: $slug,
        );
    }

    /* ─── Internal ──────────────────────────────────────────────────── */

    /**
     * Push the current `wizardState` to the parent wizard via a browser event.
     *
     * The Alpine bridge in the wizard Blade template picks this up,
     * checks that `wizardId` matches, and calls `$wire.call('onStepStateMerged', state)`.
     */
    protected function syncStateToParent(): void
    {
        if ($this->wizardId === '') {
            return;
        }

        $this->dispatch('wizard-child-state-changed',
            wizardId: $this->wizardId,
            state: $this->wizardState,
        );
    }
}
