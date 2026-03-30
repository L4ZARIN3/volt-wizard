<?php

declare(strict_types=1);

namespace VoltWizard;

use Closure;

class Step
{
    protected string $slug;
    protected string $title;
    protected string $description = '';
    protected ?string $view = null;
    protected array $rules = [];
    protected array $messages = [];
    protected array $actions = [
        'next'   => true,
        'back'   => true,
        'cancel' => true,
        'close'  => false,
    ];
    protected ?string $nextStepSlug = null;
    protected ?Closure $nextStepResolver = null;
    protected ?Closure $showWhen = null;
    protected ?Closure $beforeLeave = null;
    protected ?Closure $onEnter = null;
    protected ?string $icon = null;
    protected array $meta = [];
    protected ?string $component = null;

    public function __construct(string $slug)
    {
        $this->slug = $slug;
    }

    /* ─── Factory ───────────────────────────────────────────────────── */

    public static function make(string $slug): static
    {
        return new static($slug);
    }

    /* ─── Fluent setters ────────────────────────────────────────────── */

    public function title(string $title): static
    {
        $this->title = $title;
        return $this;
    }

    public function description(string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function view(string $view): static
    {
        $this->view = $view;
        return $this;
    }

    /**
     * Use a Livewire/Volt component instead of a Blade partial.
     * The component receives 'wizardState' and 'wizardId' as props.
     *
     *   ->component('steps.emulator-connect')
     *   ->component('App\Livewire\Steps\EmulatorConnect')
     */
    public function component(string $component): static
    {
        $this->component = $component;
        return $this;
    }

    public function icon(string $icon): static
    {
        $this->icon = $icon;
        return $this;
    }

    /**
     * Validation rules applied when leaving this step via "next".
     */
    public function rules(array $rules, array $messages = []): static
    {
        $this->rules = $rules;
        $this->messages = $messages;
        return $this;
    }

    /**
     * Configure which action buttons are visible.
     */
    public function actions(
        ?bool $next = null,
        ?bool $back = null,
        ?bool $cancel = null,
        ?bool $close = null,
    ): static {
        if ($next !== null) $this->actions['next'] = $next;
        if ($back !== null) $this->actions['back'] = $back;
        if ($cancel !== null) $this->actions['cancel'] = $cancel;
        if ($close !== null) $this->actions['close'] = $close;
        return $this;
    }

    /**
     * Set a fixed next step slug.
     */
    public function nextStep(string $slug): static
    {
        $this->nextStepSlug = $slug;
        return $this;
    }

    /**
     * Resolve the next step dynamically based on state.
     *
     *   ->nextStepUsing(fn(array $state) => $state['type'] === 'cloud' ? 'cloud-config' : 'emu-config')
     */
    public function nextStepUsing(Closure $resolver): static
    {
        $this->nextStepResolver = $resolver;
        return $this;
    }

    /**
     * Only show this step when the condition is met.
     *
     *   ->showWhen(fn(array $state) => ($state['type'] ?? '') === 'emulator')
     */
    public function showWhen(Closure $condition): static
    {
        $this->showWhen = $condition;
        return $this;
    }

    /**
     * Hook executed before navigating away from this step.
     * Return false to prevent navigation.
     */
    public function beforeLeave(Closure $callback): static
    {
        $this->beforeLeave = $callback;
        return $this;
    }

    /**
     * Hook executed when entering this step.
     */
    public function onEnter(Closure $callback): static
    {
        $this->onEnter = $callback;
        return $this;
    }

    /**
     * Arbitrary metadata for use in views.
     */
    public function meta(array $meta): static
    {
        $this->meta = array_merge($this->meta, $meta);
        return $this;
    }

    /* ─── Accessors ─────────────────────────────────────────────────── */

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function getTitle(): string
    {
        return $this->title ?? $this->slug;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getView(): ?string
    {
        return $this->view;
    }

    public function getComponent(): ?string
    {
        return $this->component;
    }

    /**
     * Whether this step renders as an independent Livewire component.
     */
    public function isComponent(): bool
    {
        return $this->component !== null;
    }

    public function getIcon(): ?string
    {
        return $this->icon;
    }

    public function getRules(): array
    {
        return $this->rules;
    }

    /**
     * Get the field names that have a 'required' rule.
     *
     * @return string[]
     */
    public function getRequiredFields(): array
    {
        $required = [];

        foreach ($this->rules as $field => $rules) {
            $ruleList = is_string($rules) ? explode('|', $rules) : (array) $rules;

            foreach ($ruleList as $rule) {
                $ruleName = is_string($rule) ? $rule : '';

                if (in_array($ruleName, ['required', 'accepted'], true)
                    || str_starts_with($ruleName, 'required_')
                ) {
                    $required[] = $field;
                    break;
                }
            }
        }

        return $required;
    }

    public function getMessages(): array
    {
        return $this->messages;
    }

    public function getActions(): array
    {
        return $this->actions;
    }

    public function getMeta(string $key = null, mixed $default = null): mixed
    {
        if ($key === null) return $this->meta;
        return $this->meta[$key] ?? $default;
    }

    /* ─── Evaluators ────────────────────────────────────────────────── */

    /**
     * Determine if this step should be visible given the current state.
     */
    public function shouldShow(array $state): bool
    {
        if ($this->showWhen === null) {
            return true;
        }

        return (bool) ($this->showWhen)($state);
    }

    /**
     * Resolve the next step slug.
     */
    public function resolveNextStep(array $state): ?string
    {
        if ($this->nextStepResolver) {
            return ($this->nextStepResolver)($state);
        }

        return $this->nextStepSlug;
    }

    /**
     * Execute beforeLeave hook. Returns true if navigation is allowed.
     */
    public function fireBeforeLeave(array $state): bool
    {
        if ($this->beforeLeave === null) {
            return true;
        }

        return ($this->beforeLeave)($state) !== false;
    }

    /**
     * Execute onEnter hook.
     */
    public function fireOnEnter(array $state): void
    {
        if ($this->onEnter) {
            ($this->onEnter)($state);
        }
    }
}
