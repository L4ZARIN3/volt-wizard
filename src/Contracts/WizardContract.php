<?php

declare(strict_types=1);

namespace VoltWizard\Contracts;

/**
 * Contract that every wizard implementation should satisfy.
 *
 * This is optional — the abstract `Wizard` class and the `HasWizard`
 * trait already implement these methods. Use it when you need to
 * type-hint against the wizard in service containers or interfaces.
 */
interface WizardContract
{
    /**
     * Return the ordered list of steps in this wizard.
     *
     * @return \VoltWizard\Step[]
     */
    public function steps(): array;

    /**
     * Called when every step has been completed.
     *
     * @param  array<string, mixed>  $state
     */
    public function onComplete(array $state): void;

    /**
     * Provide the default (empty) state for the wizard.
     *
     * @return array<string, mixed>
     */
    public function initialState(): array;
}
