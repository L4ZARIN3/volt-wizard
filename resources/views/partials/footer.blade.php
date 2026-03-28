@php
    $actions = $step?->getActions() ?? [];
@endphp

<div class="vw-footer">
    <div class="vw-footer__left">
        @if ($actions['cancel'] ?? false)
            <button
                class="vw-btn vw-btn--ghost"
                wire:click="cancelWizard"
            >
                {{ $wizard->cancelLabel() }}
            </button>
        @endif
    </div>

    <div class="vw-footer__right">
        @if (($actions['back'] ?? false) && !$isFirst)
            <button
                class="vw-btn vw-btn--outline"
                wire:click="previousStep"
                wire:loading.attr="disabled"
            >
                {{ $wizard->backLabel() }}
            </button>
        @endif

        @if ($actions['next'] ?? false)
            <button
                class="vw-btn vw-btn--primary"
                wire:click="nextStep"
                wire:loading.attr="disabled"
                wire:loading.class="vw-btn--loading"
                {{ ($processing || !$canProceed) ? 'disabled' : '' }}
            >
                <span wire:loading.remove wire:target="nextStep">
                    {{ $wizard->nextLabel() }}
                </span>
                <span wire:loading wire:target="nextStep">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" style="animation: vw-spin .7s linear infinite">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" stroke-dasharray="31.4 31.4" stroke-linecap="round"/>
                    </svg>
                </span>
            </button>
        @endif

        @if ($actions['close'] ?? false)
            <button
                class="vw-btn vw-btn--outline"
                wire:click="cancelWizard"
            >
                {{ $wizard->closeLabel() }}
            </button>
        @endif
    </div>
</div>
