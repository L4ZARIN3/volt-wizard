<?php

declare(strict_types=1);

namespace VoltWizard;

use Closure;

/**
 * Defines a single step in a multi-step wizard.
 *
 * Uses a fluent builder pattern to configure title, view, validation,
 * actions, branching, conditional visibility, and lifecycle hooks.
 *
 * Example:
 *   Step::make('account')
 *       ->title('Account Details')
 *       ->view('account-form')
 *       ->rules(['email' => 'required|email'])
 *       ->actions(back: false);
 */
class Step
{
    private string $label = '';
    private string $description = '';
    private ?string $viewName = null;
    private ?string $componentName = null;
    private ?string $iconMarkup = null;
    private array $validationRules = [];
    private array $validationMessages = [];
    private array $buttonVisibility = [
        'next' => true, 'back' => true, 'cancel' => true, 'close' => false,
    ];
    private ?string $fixedNextSlug = null;
    private ?Closure $dynamicNextResolver = null;
    private ?Closure $visibilityCondition = null;
    private ?Closure $beforeLeaveHook = null;
    private ?Closure $onEnterHook = null;
    private array $metadata = [];

    public function __construct(
        private readonly string $slug,
    ) {}

    /**
     * Named constructor for fluent step creation.
     */
    public static function make(string $slug): static
    {
        return new static($slug);
    }

    /* ─── Builder methods ───────────────────────────────────────────── */

    public function title(string $title): static
    {
        $this->label = $title;

        return $this;
    }

    public function description(string $text): static
    {
        $this->description = $text;

        return $this;
    }

    public function view(string $name): static
    {
        $this->viewName = $name;

        return $this;
    }

    /**
     * Render this step as an independent Livewire/Volt component.
     *
     * The component receives `wizardState` and `wizardId` as props
     * and communicates with the parent through browser events.
     */
    public function component(string $name): static
    {
        $this->componentName = $name;

        return $this;
    }

    public function icon(string $markup): static
    {
        $this->iconMarkup = $markup;

        return $this;
    }

    /**
     * Laravel validation rules checked before leaving this step.
     *
     * @param  array<string, mixed>  $rules
     * @param  array<string, string>  $messages
     */
    public function rules(array $rules, array $messages = []): static
    {
        $this->validationRules = $rules;
        $this->validationMessages = $messages;

        return $this;
    }

    /**
     * Toggle visibility of individual footer buttons.
     *
     * Only the parameters you pass will be changed; the rest keep
     * their defaults (next=true, back=true, cancel=true, close=false).
     */
    public function actions(
        ?bool $next = null,
        ?bool $back = null,
        ?bool $cancel = null,
        ?bool $close = null,
    ): static {
        $overrides = array_filter(
            ['next' => $next, 'back' => $back, 'cancel' => $cancel, 'close' => $close],
            static fn (mixed $v): bool => $v !== null,
        );
        $this->buttonVisibility = array_merge($this->buttonVisibility, $overrides);

        return $this;
    }

    /**
     * Hard-wire the slug of the step that follows this one.
     */
    public function nextStep(string $slug): static
    {
        $this->fixedNextSlug = $slug;

        return $this;
    }

    /**
     * Resolve the next step at runtime based on the current wizard state.
     *
     * Example:
     *   ->nextStepUsing(fn (array $s) => $s['plan'] === 'pro' ? 'billing' : 'summary')
     */
    public function nextStepUsing(Closure $resolver): static
    {
        $this->dynamicNextResolver = $resolver;

        return $this;
    }

    /**
     * Only include this step when the closure returns true.
     *
     * Example:
     *   ->showWhen(fn (array $s) => ($s['role'] ?? '') === 'admin')
     */
    public function showWhen(Closure $condition): static
    {
        $this->visibilityCondition = $condition;

        return $this;
    }

    /**
     * Called before the user leaves this step. Return false to block.
     */
    public function beforeLeave(Closure $hook): static
    {
        $this->beforeLeaveHook = $hook;

        return $this;
    }

    /**
     * Called when the user arrives at this step.
     */
    public function onEnter(Closure $hook): static
    {
        $this->onEnterHook = $hook;

        return $this;
    }

    /**
     * Attach arbitrary key/value metadata (merged on repeated calls).
     */
    public function meta(array $data): static
    {
        $this->metadata = array_merge($this->metadata, $data);

        return $this;
    }

    /* ─── Read accessors ────────────────────────────────────────────── */

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function getTitle(): string
    {
        return $this->label !== '' ? $this->label : $this->slug;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getView(): ?string
    {
        return $this->viewName;
    }

    public function getComponent(): ?string
    {
        return $this->componentName;
    }

    public function isComponent(): bool
    {
        return $this->componentName !== null;
    }

    public function getIcon(): ?string
    {
        return $this->iconMarkup;
    }

    public function getRules(): array
    {
        return $this->validationRules;
    }

    public function getMessages(): array
    {
        return $this->validationMessages;
    }

    public function getActions(): array
    {
        return $this->buttonVisibility;
    }

    /**
     * Return all metadata or a single key with optional default.
     */
    public function getMeta(?string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return $this->metadata;
        }

        return $this->metadata[$key] ?? $default;
    }

    /**
     * Extract field names whose rules contain "required", "accepted",
     * or any "required_*" variant.
     *
     * @return list<string>
     */
    public function getRequiredFields(): array
    {
        $fields = [];

        foreach ($this->validationRules as $field => $ruleDef) {
            $parts = is_array($ruleDef) ? $ruleDef : explode('|', $ruleDef);

            foreach ($parts as $singleRule) {
                if (! is_string($singleRule)) {
                    continue;
                }

                if ($singleRule === 'required'
                    || $singleRule === 'accepted'
                    || str_starts_with($singleRule, 'required_')
                ) {
                    $fields[] = $field;
                    break;
                }
            }
        }

        return $fields;
    }

    /* ─── Runtime evaluators ────────────────────────────────────────── */

    /**
     * Should this step be included in the active step list?
     */
    public function shouldShow(array $state): bool
    {
        if ($this->visibilityCondition === null) {
            return true;
        }

        return (bool) call_user_func($this->visibilityCondition, $state);
    }

    /**
     * Determine which step comes next. Returns null when nothing is configured.
     */
    public function resolveNextStep(array $state): ?string
    {
        if ($this->dynamicNextResolver !== null) {
            return call_user_func($this->dynamicNextResolver, $state);
        }

        return $this->fixedNextSlug;
    }

    /**
     * Run the beforeLeave hook. Returns true when navigation is allowed.
     */
    public function fireBeforeLeave(array $state): bool
    {
        if ($this->beforeLeaveHook === null) {
            return true;
        }

        return call_user_func($this->beforeLeaveHook, $state) !== false;
    }

    /**
     * Run the onEnter hook.
     */
    public function fireOnEnter(array $state): void
    {
        if ($this->onEnterHook !== null) {
            call_user_func($this->onEnterHook, $state);
        }
    }
}
