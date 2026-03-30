<?php

declare(strict_types=1);

namespace VoltWizard\Contracts;

interface WizardContract
{
    /**
     * Define the wizard steps.
     *
     * @return \VoltWizard\Step[]
     */
    public function steps(): array;

    /**
     * Handle wizard completion.
     */
    public function onComplete(array $state): void;

    /**
     * Provide initial state values.
     */
    public function initialState(): array;
}
