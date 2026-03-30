<?php

declare(strict_types=1);

namespace VoltWizard\Concerns;

use VoltWizard\Step;

trait ManagesSteps
{
    /**
     * Current step slug. Serialized by Livewire — Octane-safe.
     */
    public string $currentStepSlug = '';

    /**
     * Define wizard steps. Must be implemented by the concrete wizard.
     *
     * @return Step[]
     */
    abstract public function steps(): array;

    /**
     * Get all steps that should be visible given the current state.
     *
     * @return Step[]
     */
    public function activeSteps(): array
    {
        return collect($this->steps())
            ->filter(fn (Step $step) => $step->shouldShow($this->wizardState))
            ->values()
            ->all();
    }

    /**
     * Get the currently active step definition.
     */
    public function currentStep(): ?Step
    {
        return $this->findStep($this->currentStepSlug);
    }

    /**
     * Find a step by its slug (searches all defined steps, not just active ones).
     */
    public function findStep(string $slug): ?Step
    {
        return collect($this->steps())
            ->first(fn (Step $step) => $step->getSlug() === $slug);
    }

    /**
     * Get the index (1-based) of the current step within active steps.
     */
    public function currentStepIndex(): int
    {
        $steps = $this->activeSteps();

        foreach ($steps as $i => $step) {
            if ($step->getSlug() === $this->currentStepSlug) {
                return $i + 1;
            }
        }

        return 1;
    }

    /**
     * Get total count of active steps.
     */
    public function totalSteps(): int
    {
        return count($this->activeSteps());
    }

    /**
     * Get progress percentage (0–100).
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
     * Check if the current step is the first active step.
     */
    public function isFirstStep(): bool
    {
        return $this->currentStepIndex() === 1;
    }

    /**
     * Check if the current step is the last active step.
     */
    public function isLastStep(): bool
    {
        return $this->currentStepIndex() === $this->totalSteps();
    }

    /**
     * Get the next step slug based on resolution logic.
     */
    public function resolveNextStepSlug(): ?string
    {
        $current = $this->currentStep();

        if (! $current) {
            return null;
        }

        // 1. Try the step's own resolver / fixed nextStep
        $resolved = $current->resolveNextStep($this->wizardState);

        if ($resolved) {
            // Verify the resolved step exists and is visible
            $target = $this->findStep($resolved);
            if ($target && $target->shouldShow($this->wizardState)) {
                return $resolved;
            }
        }

        // 2. Fall back to the next active step in sequence
        $active = $this->activeSteps();
        $found  = false;

        foreach ($active as $step) {
            if ($found) {
                return $step->getSlug();
            }
            if ($step->getSlug() === $this->currentStepSlug) {
                $found = true;
            }
        }

        return null;
    }

    /**
     * Get the previous step slug from navigation history.
     */
    public function resolvePreviousStepSlug(): ?string
    {
        if (count($this->stepHistory) <= 1) {
            return null;
        }

        return $this->stepHistory[count($this->stepHistory) - 2] ?? null;
    }

    /**
     * Ensure the wizard is initialized with the first step.
     */
    protected function initializeStep(): void
    {
        if ($this->currentStepSlug === '') {
            $active = $this->activeSteps();

            if (count($active) > 0) {
                $this->currentStepSlug = $active[0]->getSlug();
                $this->stepHistory = [$this->currentStepSlug];
            }
        }
    }
}
