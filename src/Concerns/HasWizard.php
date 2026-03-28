<?php

declare(strict_types=1);

namespace VoltWizard\Concerns;

use Illuminate\Contracts\View\View;

/**
 * Composition-based alternative to extending `\VoltWizard\Wizard`.
 *
 * Use this trait in any Livewire or Volt component when you prefer
 * composition over inheritance:
 *
 *   new class extends \Livewire\Volt\Component {
 *       use \VoltWizard\Concerns\HasWizard;
 *
 *       public function steps(): array { return [...]; }
 *       public function onComplete(array $state): void { ... }
 *   };
 *
 * Livewire's trait-based `mount` / `hydrate` hooks are registered
 * automatically via `mountHasWizard()` and `hydrateHasWizard()`.
 */
trait HasWizard
{
    use ManagesState;
    use ManagesSteps;
    use ManagesNavigation;

    /* ─── Lifecycle (auto-registered by Livewire) ───────────────────── */

    public function mountHasWizard(): void
    {
        $this->wizardState = $this->initialState();
        $this->initializeStep();
    }

    public function hydrateHasWizard(): void
    {
        // Reset animation direction so the slide plays only once per request.
        $this->animDirection = '';
    }

    /* ─── Configurable labels & options (override as needed) ────────── */

    public function wizardTitle(): string
    {
        return config('volt-wizard.defaults.title', 'Wizard');
    }

    public function wizardSubtitle(): string
    {
        return config('volt-wizard.defaults.subtitle', '');
    }

    public function wizardIcon(): string
    {
        return 'default';
    }

    public function wizardTheme(): string
    {
        return config('volt-wizard.theme', 'dark');
    }

    public function wizardModalName(): string
    {
        return '';
    }

    public function showDebugBar(): bool
    {
        return config('volt-wizard.debug', false);
    }

    public function stepsViewPrefix(): string
    {
        return config('volt-wizard.views_prefix', 'wizard.steps');
    }

    public function nextLabel(): string
    {
        return $this->isLastStep()
            ? $this->finishLabel()
            : config('volt-wizard.labels.next', 'Próximo');
    }

    public function backLabel(): string
    {
        return config('volt-wizard.labels.back', 'Voltar');
    }

    public function cancelLabel(): string
    {
        return config('volt-wizard.labels.cancel', 'Cancelar');
    }

    public function closeLabel(): string
    {
        return config('volt-wizard.labels.close', 'Fechar');
    }

    public function finishLabel(): string
    {
        return config('volt-wizard.labels.finish', 'Finalizar');
    }

    public function completedTitle(): string
    {
        return config('volt-wizard.completed.title', 'Concluído!');
    }

    public function completedMessage(): string
    {
        return config('volt-wizard.completed.message', 'O processo foi finalizado com sucesso.');
    }

    public function showRestartButton(): bool
    {
        return config('volt-wizard.completed.show_restart', true);
    }

    public function restartLabel(): string
    {
        return config('volt-wizard.completed.restart_label', 'Criar outro');
    }

    /* ─── Render helper ─────────────────────────────────────────────── */

    /**
     * Build the view data and return the wizard Blade view.
     *
     * Call from your component's `render()`:
     *
     *   public function render(): mixed
     *   {
     *       return $this->renderWizard();
     *   }
     */
    public function renderWizard(): View
    {
        $step = $this->currentStep();

        return view('volt-wizard::wizard', [
            'wizard'          => $this,
            'step'            => $step,
            'steps'           => $this->activeSteps(),
            'currentIndex'    => $this->currentStepIndex(),
            'totalSteps'      => $this->totalSteps(),
            'progressPercent' => $this->progressPercent(),
            'isFirst'         => $this->isFirstStep(),
            'isLast'          => $this->isLastStep(),
            'completed'       => $this->wizardCompleted,
            'processing'      => $this->wizardProcessing,
            'animDirection'   => $this->animDirection,
            'state'           => $this->wizardState,
            'canProceed'      => $this->canProceed(),
        ]);
    }
}
