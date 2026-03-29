<?php

declare(strict_types=1);

namespace VoltWizard;

use Illuminate\Contracts\View\View;
use Livewire\Component;

/**
 * Base wizard component — extend this in a Livewire or Volt class.
 *
 * Inheritance usage:
 *
 *   // Volt (class-based page):
 *   new class extends \VoltWizard\Wizard {
 *       public function steps(): array { ... }
 *       public function onComplete(array $state): void { ... }
 *   };
 *
 *   // Regular Livewire component:
 *   class CreateOrderWizard extends \VoltWizard\Wizard { ... }
 *
 * All mutable state lives in Livewire public properties, which are
 * serialized per-component on every request — fully Octane-safe.
 */
abstract class Wizard extends Component
{
    use Concerns\ManagesState;
    use Concerns\ManagesSteps;
    use Concerns\ManagesNavigation;

    /* ─── Lifecycle ──────────────────────────────────────────────────── */

    public function mount(): void
    {
        $this->wizardState = $this->initialState();
        $this->initializeStep();
        $this->mountWizard();
    }

    /**
     * Hook for additional setup. Override instead of `mount()`.
     */
    protected function mountWizard(): void {}

    public function hydrate(): void
    {
        // Clear the animation direction so it only plays once per navigation.
        $this->animDirection = '';
    }

    /* ─── Configurable labels & options ─────────────────────────────── */

    public function wizardTitle(): string
    {
        return config('volt-wizard.defaults.title', 'Wizard');
    }

    public function wizardSubtitle(): string
    {
        return config('volt-wizard.defaults.subtitle', '');
    }

    /**
     * Return `'default'` for the built-in icon, or raw HTML/SVG.
     */
    public function wizardIcon(): string
    {
        return 'default';
    }

    public function wizardTheme(): string
    {
        return config('volt-wizard.theme', 'dark');
    }

    /**
     * Modal name for `close-modal` event dispatching.
     * Return empty string when the wizard is not inside a modal.
     */
    public function wizardModalName(): string
    {
        return '';
    }

    public function showDebugBar(): bool
    {
        return config('volt-wizard.debug', false);
    }

    /**
     * Blade view prefix where step views live.
     *
     *   return 'pages.forms.whatsapp.steps';
     */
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

    /* ─── View data ─────────────────────────────────────────────────── */

    /**
     * Assemble the data array passed to the wizard Blade view.
     */
    protected function wizardViewData(): array
    {
        $step = $this->currentStep();

        return [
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
        ];
    }

    /* ─── Render ─────────────────────────────────────────────────────── */

    public function render(): View
    {
        return view('volt-wizard::wizard', $this->wizardViewData());
    }
}
