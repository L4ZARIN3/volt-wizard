<?php

declare(strict_types=1);

namespace VoltWizard\Tests\Fixtures;

use VoltWizard\Wizard;
use VoltWizard\Step;

/**
 * Wizard fixture with a component-based step (no wizard-level rules).
 * Uses a view as fallback since we can't register a real Livewire component
 * in tests, but marks the step as a component to test canProceed logic.
 */
class ComponentStepWizard extends Wizard
{
    public function steps(): array
    {
        return [
            Step::make('component-step')
                ->title('Component Step')
                ->view('test-step-one')
                ->component('dummy-component')
                ->actions(back: false),

            Step::make('final-step')
                ->title('Final Step')
                ->view('test-step-two'),
        ];
    }

    public function wizardTitle(): string
    {
        return 'Component Step Wizard';
    }

    public function stepsViewPrefix(): string
    {
        return 'wizard.steps';
    }

    public function initialState(): array
    {
        return ['name' => ''];
    }

    public function onComplete(array $state): void
    {
        //
    }

    /**
     * Override render to avoid loading the actual Livewire component.
     * We're testing canProceed() logic, not component rendering.
     */
    public function render(): \Illuminate\Contracts\View\View
    {
        return view('volt-wizard::wizard', $this->wizardViewData());
    }
}
