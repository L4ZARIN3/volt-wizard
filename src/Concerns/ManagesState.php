<?php

declare(strict_types=1);

namespace VoltWizard\Concerns;

trait ManagesState
{
    /**
     * All form data collected across steps.
     * Livewire serializes this between requests — Octane-safe.
     */
    public array $wizardState = [];

    /**
     * Set a single value in the wizard state.
     */
    public function setState(string $key, mixed $value): void
    {
        data_set($this->wizardState, $key, $value);
    }

    /**
     * Get a value from the wizard state.
     */
    public function getState(string $key, mixed $default = null): mixed
    {
        return data_get($this->wizardState, $key, $default);
    }

    /**
     * Merge an array into the wizard state.
     */
    public function mergeState(array $data): void
    {
        $this->wizardState = array_merge($this->wizardState, $data);
    }

    /**
     * Remove a key from the wizard state.
     */
    public function forgetState(string $key): void
    {
        data_forget($this->wizardState, $key);
    }

    /**
     * Check if a key exists in the wizard state.
     */
    public function hasState(string $key): bool
    {
        return data_get($this->wizardState, $key) !== null;
    }

    /**
     * Reset wizard state to initial values.
     */
    public function resetState(): void
    {
        $this->wizardState = $this->initialState();
    }

    /**
     * Override this to provide initial state values.
     */
    public function initialState(): array
    {
        return [];
    }
}
