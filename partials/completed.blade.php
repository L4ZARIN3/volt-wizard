<div class="volt-wizard">
    <div style="padding: 48px 24px; text-align: center;">
        <div style="
            width: 56px; height: 56px; border-radius: 50%;
            background: rgba(34,197,94,.12); border: 2px solid rgba(34,197,94,.3);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 18px;
        ">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"/>
            </svg>
        </div>

        <h3 style="font-size: 18px; font-weight: 700; color: var(--vw-text-heading); margin: 0 0 6px;">
            {{ $wizard->completedTitle() }}
        </h3>

        <p style="font-size: 13px; color: var(--vw-text-muted); margin: 0 0 28px;">
            {{ $wizard->completedMessage() }}
        </p>

        @if ($wizard->showRestartButton())
            <button
                class="vw-btn vw-btn--primary"
                wire:click="resetWizard"
            >
                {{ $wizard->restartLabel() }}
            </button>
        @endif
    </div>
</div>
