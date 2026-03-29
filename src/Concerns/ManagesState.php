<?php

declare(strict_types=1);

namespace VoltWizard\Concerns;

/**
 * Wizard state management.
 *
 * Provides a key-value store (`$wizardState`) serialized by Livewire
 * between requests. All operations are instance-scoped, making the
 * wizard fully Octane-safe — no static or global state is used.
 */
trait ManagesState
{
    /**
     * Collected form data across all steps.
     *
     * @var array<string, mixed>
     */
    public array $wizardState = [];

    /**
     * Assign a value to a (possibly nested) key.
     */
    public function setState(string $key, mixed $value): void
    {
        data_set($this->wizardState, $key, $value);
    }

    /**
     * Read a value, returning `$default` when the key is absent.
     */
    public function getState(string $key, mixed $default = null): mixed
    {
        return data_get($this->wizardState, $key, $default);
    }

    /**
     * Shallow-merge an associative array into the state.
     */
    public function mergeState(array $data): void
    {
        $this->wizardState = array_merge($this->wizardState, $data);
    }

    /**
     * Remove a (possibly nested) key from the state.
     */
    public function forgetState(string $key): void
    {
        data_forget($this->wizardState, $key);
    }

    /**
     * Check whether a key exists and is not null.
     */
    public function hasState(string $key): bool
    {
        return data_get($this->wizardState, $key) !== null;
    }

    /**
     * Replace the entire state with the values returned by `initialState()`.
     */
    public function resetState(): void
    {
        $this->wizardState = $this->initialState();
    }

    /**
     * Provide starting values for the wizard state.
     *
     * Override this in your concrete wizard class:
     *
     *   public function initialState(): array
     *   {
     *       return ['name' => '', 'email' => '', 'plan' => null];
     *   }
     *
     * @return array<string, mixed>
     */
    public function initialState(): array
    {
        return [];
    }
}
