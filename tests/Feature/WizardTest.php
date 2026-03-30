<?php

use Livewire\Livewire;
use VoltWizard\Step;
use VoltWizard\Tests\Fixtures\TestWizard;
use VoltWizard\Tests\Fixtures\BranchingWizard;

use VoltWizard\Tests\Fixtures\ComponentStepWizard;

/* ─── Basic navigation ──────────────────────────────────────────────── */

it('renders the wizard and shows first step', function () {
    Livewire::test(TestWizard::class)
        ->assertSee('Step One')
        ->assertSet('currentStepSlug', 'step-one')
        ->assertSet('wizardCompleted', false);
});

it('navigates to next step', function () {
    Livewire::test(TestWizard::class)
        ->set('wizardState.name', 'John Doe')
        ->call('nextStep')
        ->assertSet('currentStepSlug', 'step-two');
});

it('navigates back to previous step', function () {
    Livewire::test(TestWizard::class)
        ->set('wizardState.name', 'John Doe')
        ->call('nextStep')
        ->assertSet('currentStepSlug', 'step-two')
        ->call('previousStep')
        ->assertSet('currentStepSlug', 'step-one');
});

it('does not go back on first step', function () {
    Livewire::test(TestWizard::class)
        ->call('previousStep')
        ->assertSet('currentStepSlug', 'step-one');
});

it('completes wizard on last step', function () {
    Livewire::test(TestWizard::class)
        ->set('wizardState.name', 'John Doe')
        ->call('nextStep')
        ->set('wizardState.email', 'john@example.com')
        ->call('nextStep')
        ->assertSet('wizardCompleted', true)
        ->assertDispatched('wizard-completed');
});

it('resets wizard', function () {
    Livewire::test(TestWizard::class)
        ->set('wizardState.name', 'John Doe')
        ->call('nextStep')
        ->call('resetWizard')
        ->assertSet('currentStepSlug', 'step-one')
        ->assertSet('wizardState.name', '')
        ->assertSet('wizardCompleted', false);
});

it('cancels wizard and resets', function () {
    Livewire::test(TestWizard::class)
        ->set('wizardState.name', 'John Doe')
        ->call('nextStep')
        ->call('cancelWizard')
        ->assertSet('currentStepSlug', 'step-one')
        ->assertDispatched('wizard-reset');
});

/* ─── Validation ────────────────────────────────────────────────────── */

it('validates before navigating forward', function () {
    Livewire::test(TestWizard::class)
        ->call('nextStep')
        ->assertHasErrors(['wizardState.name']);
});

it('does not validate when step has no rules', function () {
    Livewire::test(TestWizard::class)
        ->set('wizardState.name', 'John')
        ->call('nextStep')
        ->assertSet('currentStepSlug', 'step-two')
        ->assertHasNoErrors();
});

/* ─── Progress ──────────────────────────────────────────────────────── */

it('calculates progress correctly', function () {
    $component = Livewire::test(TestWizard::class);

    expect($component->get('currentStepSlug'))->toBe('step-one');

    $wizard = $component->instance();
    expect($wizard->currentStepIndex())->toBe(1);
    expect($wizard->totalSteps())->toBe(2);
    expect($wizard->progressPercent())->toBe(50);
    expect($wizard->isFirstStep())->toBeTrue();
    expect($wizard->isLastStep())->toBeFalse();
});

/* ─── State management ──────────────────────────────────────────────── */

it('sets and gets state', function () {
    $component = Livewire::test(TestWizard::class);
    $wizard = $component->instance();

    $wizard->setState('key', 'value');
    expect($wizard->getState('key'))->toBe('value');

    $wizard->mergeState(['another' => 'data']);
    expect($wizard->getState('another'))->toBe('data');

    $wizard->forgetState('key');
    expect($wizard->hasState('key'))->toBeFalse();
});

/* ─── Branching paths ───────────────────────────────────────────────── */

it('follows branch A when type is a', function () {
    Livewire::test(BranchingWizard::class)
        ->set('wizardState.type', 'a')
        ->call('nextStep')
        ->assertSet('currentStepSlug', 'branch-a');
});

it('follows branch B when type is b', function () {
    Livewire::test(BranchingWizard::class)
        ->set('wizardState.type', 'b')
        ->call('nextStep')
        ->assertSet('currentStepSlug', 'branch-b');
});

it('only shows relevant steps for path A', function () {
    $component = Livewire::test(BranchingWizard::class)
        ->set('wizardState.type', 'a');

    $wizard = $component->instance();
    $slugs = array_map(fn ($s) => $s->getSlug(), $wizard->activeSteps());

    expect($slugs)->toContain('choose');
    expect($slugs)->toContain('branch-a');
    expect($slugs)->not->toContain('branch-b');
});

/* ─── Step history ──────────────────────────────────────────────────── */

it('maintains step history on forward navigation', function () {
    Livewire::test(TestWizard::class)
        ->set('wizardState.name', 'John')
        ->call('nextStep')
        ->assertSet('stepHistory', ['step-one', 'step-two']);
});

it('pops history on back navigation', function () {
    Livewire::test(TestWizard::class)
        ->set('wizardState.name', 'John')
        ->call('nextStep')
        ->call('previousStep')
        ->assertSet('stepHistory', ['step-one']);
});

/* ─── canProceed (button disabled state) ────────────────────────────── */

it('cannot proceed when required fields are empty', function () {
    $component = Livewire::test(TestWizard::class);

    // step-one has rules: ['name' => 'required|min:2']
    // name is empty string by default
    $wizard = $component->instance();
    expect($wizard->canProceed())->toBeFalse();
});

it('can proceed when required fields are filled', function () {
    $component = Livewire::test(TestWizard::class)
        ->set('wizardState.name', 'John');

    $wizard = $component->instance();
    expect($wizard->canProceed())->toBeTrue();
});

it('cannot proceed when required field is set back to empty', function () {
    $component = Livewire::test(TestWizard::class)
        ->set('wizardState.name', 'John');

    expect($component->instance()->canProceed())->toBeTrue();

    $component->set('wizardState.name', '');
    expect($component->instance()->canProceed())->toBeFalse();
});

it('can proceed when step has no rules', function () {
    // BranchingWizard step "choose" has rules: ['type' => 'required|in:a,b']
    // but after navigating to branch-a (which has no rules), canProceed is true
    $component = Livewire::test(BranchingWizard::class)
        ->set('wizardState.type', 'a')
        ->call('nextStep');

    $wizard = $component->instance();
    expect($wizard->currentStepSlug)->toBe('branch-a');
    expect($wizard->canProceed())->toBeTrue();
});

/* ─── Step component state sync (wizard-state-merged) ───────────────── */

it('merges state when wizard-state-merged event is received', function () {
    Livewire::test(TestWizard::class)
        ->dispatch('wizard-state-merged', data: ['name' => 'Synced Name'])
        ->assertSet('wizardState.name', 'Synced Name');
});

it('sets state when wizard-state-updated event is received', function () {
    Livewire::test(TestWizard::class)
        ->dispatch('wizard-state-updated', key: 'name', value: 'Updated Name')
        ->assertSet('wizardState.name', 'Updated Name');
});

it('advances to next step when wizard-step-completed event is received', function () {
    Livewire::test(TestWizard::class)
        ->set('wizardState.name', 'John')
        ->dispatch('wizard-step-completed')
        ->assertSet('currentStepSlug', 'step-two');
});

it('navigates to specific step when wizard-child-go-to-step event is received', function () {
    Livewire::test(TestWizard::class)
        ->set('wizardState.name', 'John')
        ->call('nextStep') // go to step-two
        ->dispatch('wizard-child-go-to-step', slug: 'step-one')
        ->assertSet('currentStepSlug', 'step-one');
});

it('canProceed becomes true after wizard-state-merged fills required fields', function () {
    $component = Livewire::test(TestWizard::class);
    expect($component->instance()->canProceed())->toBeFalse();

    $component->dispatch('wizard-state-merged', data: ['name' => 'John Doe']);
    expect($component->instance()->canProceed())->toBeTrue();
});

/* ─── onStepStateMerged via $wire.call() (browser event bridge) ──────── */

it('onStepStateMerged called directly updates state and enables canProceed', function () {
    $component = Livewire::test(TestWizard::class);
    expect($component->instance()->canProceed())->toBeFalse();

    // Simulate what Alpine does: $wire.call('onStepStateMerged', state)
    $component->call('onStepStateMerged', ['name' => 'John Doe']);
    expect($component->instance()->canProceed())->toBeTrue();
    expect($component->instance()->wizardState['name'])->toBe('John Doe');
});

it('onStepCompleted called directly advances to next step', function () {
    Livewire::test(TestWizard::class)
        ->set('wizardState.name', 'John')
        ->call('onStepCompleted')
        ->assertSet('currentStepSlug', 'step-two');
});

/* ─── onStepChanged hook ─────────────────────────────────────────────── */

it('dispatches wizard-step-changed when navigating forward', function () {
    Livewire::test(TestWizard::class)
        ->set('wizardState.name', 'John Doe')
        ->call('nextStep')
        ->assertDispatched('wizard-step-changed');
});

it('dispatches wizard-step-changed when navigating backward', function () {
    Livewire::test(TestWizard::class)
        ->set('wizardState.name', 'John')
        ->call('nextStep')
        ->call('previousStep')
        ->assertDispatched('wizard-step-changed');
});

/* ─── stepCanProceed (child component unlock) ───────────────────────── */

it('stepCanProceed defaults to false', function () {
    $component = Livewire::test(TestWizard::class);

    expect($component->instance()->stepCanProceed)->toBeFalse();
});

it('onStepCanProceed unlocks the button', function () {
    $component = Livewire::test(TestWizard::class);

    $component->call('onStepCanProceed', true);
    expect($component->instance()->stepCanProceed)->toBeTrue();
});

it('onStepCanProceed locks the button when false', function () {
    $component = Livewire::test(TestWizard::class);

    $component->call('onStepCanProceed', true);
    expect($component->instance()->stepCanProceed)->toBeTrue();

    $component->call('onStepCanProceed', false);
    expect($component->instance()->stepCanProceed)->toBeFalse();
});

it('stepCanProceed resets to false on step change', function () {
    $component = Livewire::test(TestWizard::class)
        ->set('wizardState.name', 'John');

    $component->call('onStepCanProceed', true);
    expect($component->instance()->stepCanProceed)->toBeTrue();

    $component->call('nextStep');
    expect($component->instance()->stepCanProceed)->toBeFalse();
});

it('stepCanProceed resets to false on previousStep', function () {
    $component = Livewire::test(TestWizard::class)
        ->set('wizardState.name', 'John')
        ->call('nextStep');

    $component->call('onStepCanProceed', true);
    expect($component->instance()->stepCanProceed)->toBeTrue();

    $component->call('previousStep');
    expect($component->instance()->stepCanProceed)->toBeFalse();
});

it('stepCanProceed resets to false on resetWizard', function () {
    $component = Livewire::test(TestWizard::class);

    $component->call('onStepCanProceed', true);
    expect($component->instance()->stepCanProceed)->toBeTrue();

    $component->call('resetWizard');
    expect($component->instance()->stepCanProceed)->toBeFalse();
});

it('wizard-step-can-proceed event unlocks button', function () {
    $component = Livewire::test(TestWizard::class);

    $component->dispatch('wizard-step-can-proceed', canProceed: true);
    expect($component->instance()->stepCanProceed)->toBeTrue();
});

it('wizard-step-can-proceed event locks button', function () {
    $component = Livewire::test(TestWizard::class);

    $component->dispatch('wizard-step-can-proceed', canProceed: true);
    expect($component->instance()->stepCanProceed)->toBeTrue();

    $component->dispatch('wizard-step-can-proceed', canProceed: false);
    expect($component->instance()->stepCanProceed)->toBeFalse();
});

/* ─── Component step canProceed (defers to stepCanProceed) ───────────── */

it('component step without rules defaults canProceed to false', function () {
    // Test the canProceed logic directly with a step that is a component
    // without wizard-level rules. canProceed should defer to stepCanProceed.
    $wizard = new ComponentStepWizard();
    $wizard->mount();

    $step = $wizard->currentStep();
    expect($step->isComponent())->toBeTrue();
    expect($step->getRules())->toBe([]);
    expect($wizard->canProceed())->toBeFalse();
});

it('component step canProceed becomes true after stepCanProceed is set', function () {
    $wizard = new ComponentStepWizard();
    $wizard->mount();

    expect($wizard->canProceed())->toBeFalse();

    $wizard->stepCanProceed = true;
    expect($wizard->canProceed())->toBeTrue();
});

it('component step canProceed reverts to false after stepCanProceed is unset', function () {
    $wizard = new ComponentStepWizard();
    $wizard->mount();

    $wizard->stepCanProceed = true;
    expect($wizard->canProceed())->toBeTrue();

    $wizard->stepCanProceed = false;
    expect($wizard->canProceed())->toBeFalse();
});
