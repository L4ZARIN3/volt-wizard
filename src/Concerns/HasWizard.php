<?php

declare(strict_types=1);

namespace VoltWizard\Concerns;

use Illuminate\Contracts\View\View;
use VoltWizard\Step;

/**
 * Use this trait if you prefer composing over inheritance.
 *
 * Works with both Livewire\Component and Livewire\Volt\Component:
 *
 *   new class extends \Livewire\Volt\Component {
 *       use \VoltWizard\Concerns\HasWizard;
 *
 *       public function steps(): array { return [...]; }
 *       public function onComplete(array $state): void { ... }
 *   };
 */
trait HasWizard
{
    use ManagesState;
    use ManagesSteps;
    use ManagesNavigation;

    public function mountHasWizard(): void
    {
        $this->wizardState = $this->initialState();
        $this->initializeStep();
    }

    public function hydrateHasWizard(): void
    {
        $this->animDirection = '';
    }

    /* ─── Defaults (override as needed) ─────────────────────────────── */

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

    /**
     * Render the wizard view. Call this from your component's render().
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
