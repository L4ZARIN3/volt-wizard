<?php

declare(strict_types=1);

namespace VoltWizard\Concerns;

use VoltWizard\Step;

/**
 * Step registry and resolution logic.
 *
 * Provides methods to query the step list, resolve the current/next/previous
 * step, and calculate progress. Every public property is serialized by
 * Livewire between requests — no static state is involved.
 */
trait ManagesSteps
{
    /**
     * Slug of the step the user is currently viewing.
     */
    public string $currentStepSlug = '';

    /**
     * Return the full list of steps that make up this wizard.
     *
     * @return Step[]
     */
    abstract public function steps(): array;

    /* ─── Step queries ──────────────────────────────────────────────── */

    /**
     * Steps that are visible given the current state.
     *
     * @return Step[]
     */
    public function activeSteps(): array
    {
        $visible = [];

        foreach ($this->steps() as $step) {
            if ($step->shouldShow($this->wizardState)) {
                $visible[] = $step;
            }
        }

        return $visible;
    }

    /**
     * The Step object for the current slug, or null if unresolvable.
     */
    public function currentStep(): ?Step
    {
        return $this->findStep($this->currentStepSlug);
    }

    /**
     * Look up a step by slug across ALL defined steps (not just active ones).
     */
    public function findStep(string $slug): ?Step
    {
        foreach ($this->steps() as $step) {
            if ($step->getSlug() === $slug) {
                return $step;
            }
        }

        return null;
    }

    /* ─── Progress ──────────────────────────────────────────────────── */

    /**
     * 1-based index of the current step within the active step list.
     */
    public function currentStepIndex(): int
    {
        foreach ($this->activeSteps() as $index => $step) {
            if ($step->getSlug() === $this->currentStepSlug) {
                return $index + 1;
            }
        }

        return 1;
    }

    /**
     * How many steps are currently active.
     */
    public function totalSteps(): int
    {
        return count($this->activeSteps());
    }

    /**
     * Progress as an integer percentage (0 – 100).
     */
    public function progressPercent(): int
    {
        $total = $this->totalSteps();

        if ($total <= 1) {
            return 100;
        }

        return (int) round(($this->currentStepIndex() / $total) * 100);
    }

    /**
     * Is the current step the first active step?
     */
    public function isFirstStep(): bool
    {
        return $this->currentStepIndex() === 1;
    }

    /**
     * Is the current step the last active step?
     */
    public function isLastStep(): bool
    {
        return $this->currentStepIndex() === $this->totalSteps();
    }

    /* ─── Next / previous resolution ────────────────────────────────── */

    /**
     * Determine the slug of the step that should come after the current one.
     *
     * Resolution order:
     *  1. The step's own resolver or hard-wired nextStep (if the target is visible).
     *  2. The next step in the active sequence.
     *  3. null (we are on the last step).
     */
    public function resolveNextStepSlug(): ?string
    {
        $current = $this->currentStep();

        if ($current === null) {
            return null;
        }

        $explicit = $current->resolveNextStep($this->wizardState);

        if ($explicit !== null) {
            $target = $this->findStep($explicit);

            if ($target !== null && $target->shouldShow($this->wizardState)) {
                return $explicit;
            }
        }

        // Fall through to the next step in natural order.
        $passedCurrent = false;

        foreach ($this->activeSteps() as $step) {
            if ($passedCurrent) {
                return $step->getSlug();
            }

            if ($step->getSlug() === $this->currentStepSlug) {
                $passedCurrent = true;
            }
        }

        return null;
    }

    /**
     * Determine the slug of the previous step from navigation history.
     */
    public function resolvePreviousStepSlug(): ?string
    {
        $historyLength = count($this->stepHistory);

        if ($historyLength <= 1) {
            return null;
        }

        return $this->stepHistory[$historyLength - 2] ?? null;
    }

    /* ─── Initialization ────────────────────────────────────────────── */

    /**
     * Set the current step to the first active one if not already set.
     */
    protected function initializeStep(): void
    {
        if ($this->currentStepSlug !== '') {
            return;
        }

        $active = $this->activeSteps();

        if ($active !== []) {
            $this->currentStepSlug = $active[0]->getSlug();
            $this->stepHistory = [$this->currentStepSlug];
        }
    }
}
