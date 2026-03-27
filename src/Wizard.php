<?php

declare(strict_types=1);

namespace VoltWizard;

use Illuminate\Contracts\View\View;
use Livewire\Component;

/**
 * Base wizard component.
 *
 * Extend this in your Livewire or Volt class-based component:
 *
 *   // Volt (class-based):
 *   new class extends \VoltWizard\Wizard {
 *       public function steps(): array { ... }
 *       public function onComplete(array $state): void { ... }
 *   };
 *
 *   // Regular Livewire:
 *   class CreateInstance extends \VoltWizard\Wizard {
 *       public function steps(): array { ... }
 *   }
 *
 * All mutable state lives in public properties that Livewire serializes
 * per-component, so this is fully Octane-safe — no static or global state.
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
     * Override this for custom mount logic.
     */
    protected function mountWizard(): void
    {
        //
    }

    public function hydrate(): void
    {
        // Clear animation direction after each Livewire request
        // so it only plays once per navigation action.
        $this->animDirection = '';
    }

    /* ─── Configuration ─────────────────────────────────────────────── */

    /**
     * Wizard title shown in the header.
     */
    public function wizardTitle(): string
    {
        return config('volt-wizard.defaults.title', 'Wizard');
    }

    /**
     * Wizard subtitle shown below the title.
     */
    public function wizardSubtitle(): string
    {
        return config('volt-wizard.defaults.subtitle', '');
    }

    /**
     * The icon component or HTML for the header.
     */
    public function wizardIcon(): string
    {
        return 'default';
    }

    /**
     * Theme to use: 'dark' or 'light' (or custom).
     */
    public function wizardTheme(): string
    {
        return config('volt-wizard.theme', 'dark');
    }

    /**
     * The modal name for close-modal event dispatching.
     * Return empty string if not using inside a modal.
     */
    public function wizardModalName(): string
    {
        return '';
    }

    /**
     * Whether to show the debug/meta bar.
     */
    public function showDebugBar(): bool
    {
        return config('volt-wizard.debug', false);
    }

    /**
     * The Blade view prefix where step views live.
     * Override this to co-locate steps with your wizard.
     *
     *   return 'pages.forms.whatsapp.steps';
     */
    public function stepsViewPrefix(): string
    {
        return config('volt-wizard.views_prefix', 'wizard.steps');
    }

    /**
     * Label for the next button.
     */
    public function nextLabel(): string
    {
        if ($this->isLastStep()) {
            return $this->finishLabel();
        }

        return config('volt-wizard.labels.next', 'Próximo');
    }

    /**
     * Label for the back button.
     */
    public function backLabel(): string
    {
        return config('volt-wizard.labels.back', 'Voltar');
    }

    /**
     * Label for the cancel button.
     */
    public function cancelLabel(): string
    {
        return config('volt-wizard.labels.cancel', 'Cancelar');
    }

    /**
     * Label for the close button.
     */
    public function closeLabel(): string
    {
        return config('volt-wizard.labels.close', 'Fechar');
    }

    /**
     * Label for the finish/submit button on the last step.
     */
    public function finishLabel(): string
    {
        return config('volt-wizard.labels.finish', 'Finalizar');
    }

    /**
     * Completion screen title.
     */
    public function completedTitle(): string
    {
        return config('volt-wizard.completed.title', 'Concluído!');
    }

    /**
     * Completion screen message.
     */
    public function completedMessage(): string
    {
        return config('volt-wizard.completed.message', 'O processo foi finalizado com sucesso.');
    }

    /**
     * Whether to show a "start over" button on the completed screen.
     */
    public function showRestartButton(): bool
    {
        return config('volt-wizard.completed.show_restart', true);
    }

    /**
     * Label for the restart button.
     */
    public function restartLabel(): string
    {
        return config('volt-wizard.completed.restart_label', 'Criar outro');
    }

    /* ─── Computed / View data ──────────────────────────────────────── */

    /**
     * Data passed to the wizard view.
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
