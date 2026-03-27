<div class="vw-header">
    <div class="vw-header__left">
        <div class="vw-header__icon">
            @if ($wizard->wizardIcon() === 'default')
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" style="color: var(--vw-accent)">
                    <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                    <path d="M2 17l10 5 10-5"/>
                    <path d="M2 12l10 5 10-5"/>
                </svg>
            @else
                {!! $wizard->wizardIcon() !!}
            @endif
        </div>
        <div>
            <h2 class="vw-header__title">{{ $wizard->wizardTitle() }}</h2>
            @if ($wizard->wizardSubtitle())
                <p class="vw-header__desc">{{ $wizard->wizardSubtitle() }}</p>
            @endif
        </div>
    </div>
    <button
        class="vw-header__close"
        wire:click="cancelWizard"
        title="{{ $wizard->closeLabel() }}"
    >
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
        </svg>
    </button>
</div>
