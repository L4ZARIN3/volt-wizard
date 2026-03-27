<?php

declare(strict_types=1);

namespace VoltWizard\Tests\Fixtures;

use VoltWizard\Wizard;
use VoltWizard\Step;

class TestWizard extends Wizard
{
    public bool $completedCalled = false;

    public function steps(): array
    {
        return [
            Step::make('step-one')
                ->title('Step One')
                ->description('First step')
                ->view('test-step-one')
                ->actions(back: false)
                ->rules(['name' => 'required|min:2']),

            Step::make('step-two')
                ->title('Step Two')
                ->description('Second step')
                ->view('test-step-two')
                ->rules(['email' => 'required|email']),
        ];
    }

    public function wizardTitle(): string
    {
        return 'Test Wizard';
    }

    public function stepsViewPrefix(): string
    {
        return 'wizard.steps';
    }

    public function initialState(): array
    {
        return [
            'name'  => '',
            'email' => '',
        ];
    }

    public function onComplete(array $state): void
    {
        $this->completedCalled = true;
    }

    public function render(): \Illuminate\Contracts\View\View
    {
        return view('volt-wizard::wizard', $this->wizardViewData());
    }
}
