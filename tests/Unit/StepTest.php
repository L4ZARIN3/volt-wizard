<?php

use VoltWizard\Step;

it('creates a step with make factory', function () {
    $step = Step::make('my-step');

    expect($step)->toBeInstanceOf(Step::class);
    expect($step->getSlug())->toBe('my-step');
});

it('sets and gets title', function () {
    $step = Step::make('test')
        ->title('My Title');

    expect($step->getTitle())->toBe('My Title');
});

it('falls back to slug for title', function () {
    $step = Step::make('step-one');

    expect($step->getTitle())->toBe('step-one');
});

it('sets and gets description', function () {
    $step = Step::make('test')
        ->description('A description');

    expect($step->getDescription())->toBe('A description');
});

it('sets and gets view', function () {
    $step = Step::make('test')
        ->view('my-view');

    expect($step->getView())->toBe('my-view');
});

it('sets and gets icon', function () {
    $step = Step::make('test')
        ->icon('<svg>icon</svg>');

    expect($step->getIcon())->toBe('<svg>icon</svg>');
});

it('sets and gets validation rules and messages', function () {
    $step = Step::make('test')
        ->rules(
            ['name' => 'required|min:3'],
            ['name.required' => 'O nome é obrigatório']
        );

    expect($step->getRules())->toBe(['name' => 'required|min:3']);
    expect($step->getMessages())->toBe(['name.required' => 'O nome é obrigatório']);
});

it('configures actions', function () {
    $step = Step::make('test')
        ->actions(next: true, back: false, cancel: false, close: true);

    expect($step->getActions())->toBe([
        'next'   => true,
        'back'   => false,
        'cancel' => false,
        'close'  => true,
    ]);
});

it('has default actions', function () {
    $step = Step::make('test');

    expect($step->getActions())->toBe([
        'next'   => true,
        'back'   => true,
        'cancel' => true,
        'close'  => false,
    ]);
});

it('only overrides specified actions', function () {
    $step = Step::make('test')
        ->actions(back: false);

    expect($step->getActions()['next'])->toBeTrue();
    expect($step->getActions()['back'])->toBeFalse();
    expect($step->getActions()['cancel'])->toBeTrue();
    expect($step->getActions()['close'])->toBeFalse();
});

it('sets a fixed next step', function () {
    $step = Step::make('test')
        ->nextStep('step-two');

    expect($step->resolveNextStep([]))->toBe('step-two');
});

it('resolves next step dynamically', function () {
    $step = Step::make('test')
        ->nextStepUsing(fn (array $state) => match ($state['type'] ?? null) {
            'a' => 'path-a',
            'b' => 'path-b',
            default => null,
        });

    expect($step->resolveNextStep(['type' => 'a']))->toBe('path-a');
    expect($step->resolveNextStep(['type' => 'b']))->toBe('path-b');
    expect($step->resolveNextStep([]))->toBeNull();
});

it('dynamic resolver takes precedence over fixed', function () {
    $step = Step::make('test')
        ->nextStep('fallback')
        ->nextStepUsing(fn () => 'dynamic');

    expect($step->resolveNextStep([]))->toBe('dynamic');
});

it('returns null for resolveNextStep when nothing configured', function () {
    $step = Step::make('test');

    expect($step->resolveNextStep([]))->toBeNull();
});

it('evaluates showWhen condition', function () {
    $step = Step::make('test')
        ->showWhen(fn (array $state) => ($state['type'] ?? '') === 'cloud');

    expect($step->shouldShow(['type' => 'cloud']))->toBeTrue();
    expect($step->shouldShow(['type' => 'emulator']))->toBeFalse();
    expect($step->shouldShow([]))->toBeFalse();
});

it('shows by default when no showWhen set', function () {
    $step = Step::make('test');

    expect($step->shouldShow([]))->toBeTrue();
    expect($step->shouldShow(['anything' => 'here']))->toBeTrue();
});

it('fires beforeLeave hook', function () {
    $called = false;
    $step = Step::make('test')
        ->beforeLeave(function (array $state) use (&$called) {
            $called = true;
            return true;
        });

    $result = $step->fireBeforeLeave(['key' => 'value']);

    expect($called)->toBeTrue();
    expect($result)->toBeTrue();
});

it('blocks navigation when beforeLeave returns false', function () {
    $step = Step::make('test')
        ->beforeLeave(fn () => false);

    expect($step->fireBeforeLeave([]))->toBeFalse();
});

it('allows navigation when no beforeLeave set', function () {
    $step = Step::make('test');

    expect($step->fireBeforeLeave([]))->toBeTrue();
});

it('fires onEnter hook', function () {
    $entered = false;
    $step = Step::make('test')
        ->onEnter(function () use (&$entered) {
            $entered = true;
        });

    $step->fireOnEnter(['key' => 'value']);

    expect($entered)->toBeTrue();
});

it('sets and gets meta data', function () {
    $step = Step::make('test')
        ->meta(['color' => 'blue', 'priority' => 1]);

    expect($step->getMeta())->toBe(['color' => 'blue', 'priority' => 1]);
    expect($step->getMeta('color'))->toBe('blue');
    expect($step->getMeta('missing', 'default'))->toBe('default');
});

it('merges meta data', function () {
    $step = Step::make('test')
        ->meta(['color' => 'blue'])
        ->meta(['size' => 'large']);

    expect($step->getMeta())->toBe(['color' => 'blue', 'size' => 'large']);
});

it('supports full fluent chain', function () {
    $step = Step::make('cloud-config')
        ->title('Cloud Config')
        ->description('Configure cloud settings')
        ->view('cloud-config')
        ->icon('<svg>cloud</svg>')
        ->rules(['url' => 'required|url'])
        ->actions(back: true, cancel: false)
        ->showWhen(fn (array $s) => ($s['type'] ?? '') === 'cloud')
        ->nextStep('cloud-token')
        ->beforeLeave(fn () => true)
        ->onEnter(fn () => null)
        ->meta(['section' => 'cloud']);

    expect($step->getSlug())->toBe('cloud-config');
    expect($step->getTitle())->toBe('Cloud Config');
    expect($step->getDescription())->toBe('Configure cloud settings');
    expect($step->getView())->toBe('cloud-config');
    expect($step->getIcon())->toBe('<svg>cloud</svg>');
    expect($step->getRules())->toBe(['url' => 'required|url']);
    expect($step->getActions()['cancel'])->toBeFalse();
    expect($step->shouldShow(['type' => 'cloud']))->toBeTrue();
    expect($step->resolveNextStep([]))->toBe('cloud-token');
    expect($step->fireBeforeLeave([]))->toBeTrue();
    expect($step->getMeta('section'))->toBe('cloud');
});

/* ─── getRequiredFields ─────────────────────────────────────────────── */

it('extracts required fields from string rules', function () {
    $step = Step::make('test')
        ->rules([
            'name'  => 'required|min:3',
            'email' => 'required|email',
            'phone' => 'nullable|min:10',
        ]);

    expect($step->getRequiredFields())->toBe(['name', 'email']);
});

it('extracts required fields from array rules', function () {
    $step = Step::make('test')
        ->rules([
            'name'  => ['required', 'min:3'],
            'age'   => ['nullable', 'integer'],
            'terms' => ['accepted'],
        ]);

    expect($step->getRequiredFields())->toBe(['name', 'terms']);
});

it('detects required_* variants', function () {
    $step = Step::make('test')
        ->rules([
            'token' => 'required_if:type,cloud',
            'url'   => 'required_with:token',
            'name'  => 'nullable',
        ]);

    expect($step->getRequiredFields())->toBe(['token', 'url']);
});

it('returns empty array when no required fields', function () {
    $step = Step::make('test')
        ->rules([
            'phone' => 'nullable|min:10',
            'note'  => 'string|max:255',
        ]);

    expect($step->getRequiredFields())->toBe([]);
});

it('returns empty array when no rules defined', function () {
    $step = Step::make('test');

    expect($step->getRequiredFields())->toBe([]);
});

/* ─── component() ───────────────────────────────────────────────────── */

it('sets and gets component', function () {
    $step = Step::make('test')
        ->component('steps.emulator-connect');

    expect($step->getComponent())->toBe('steps.emulator-connect');
    expect($step->isComponent())->toBeTrue();
});

it('is not a component by default', function () {
    $step = Step::make('test')->view('my-view');

    expect($step->getComponent())->toBeNull();
    expect($step->isComponent())->toBeFalse();
});

it('component takes precedence when both view and component set', function () {
    $step = Step::make('test')
        ->view('fallback-view')
        ->component('steps.my-step');

    expect($step->isComponent())->toBeTrue();
    expect($step->getComponent())->toBe('steps.my-step');
});
