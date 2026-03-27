<?php

declare(strict_types=1);

namespace VoltWizard\Tests\Fixtures;

use VoltWizard\Wizard;
use VoltWizard\Step;

class BranchingWizard extends Wizard
{
    public function steps(): array
    {
        return [
            Step::make('choose')
                ->title('Choose Path')
                ->view('test-choose')
                ->actions(back: false)
                ->rules(['type' => 'required|in:a,b'])
                ->nextStepUsing(fn (array $state) => match ($state['type'] ?? null) {
                    'a' => 'branch-a',
                    'b' => 'branch-b',
                    default => null,
                }),

            Step::make('branch-a')
                ->title('Branch A')
                ->view('test-branch-a')
                ->showWhen(fn (array $state) => ($state['type'] ?? '') === 'a'),

            Step::make('branch-b')
                ->title('Branch B')
                ->view('test-branch-b')
                ->showWhen(fn (array $state) => ($state['type'] ?? '') === 'b'),
        ];
    }

    public function wizardTitle(): string
    {
        return 'Branching Wizard';
    }

    public function stepsViewPrefix(): string
    {
        return 'wizard.steps';
    }

    public function initialState(): array
    {
        return ['type' => null];
    }

    public function onComplete(array $state): void
    {
        //
    }

    public function render(): \Illuminate\Contracts\View\View
    {
        return view('volt-wizard::wizard', $this->wizardViewData());
    }
}
