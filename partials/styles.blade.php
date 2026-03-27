<style>
    /* ═══════════════════════════════════════════════════════════════════════
   Volt Wizard — Styles
   ═══════════════════════════════════════════════════════════════════════ */

    @keyframes vw-spin {
        to {
            transform: rotate(360deg)
        }
    }

    /* ── Dark theme (default) ───────────────────────────────────────────── */
    .vw-theme-dark {
        --vw-bg: #0f1729;
        --vw-bg-card: #162032;
        --vw-bg-card-hover: #1c2a42;
        --vw-bg-input: #1a2540;
        --vw-border: #243352;
        --vw-border-focus: #3b82f6;
        --vw-text: #e2e8f0;
        --vw-text-muted: #94a3b8;
        --vw-text-heading: #f1f5f9;
        --vw-primary: #3b82f6;
        --vw-primary-hover: #2563eb;
        --vw-primary-glow: rgba(59, 130, 246, .25);
        --vw-accent: #22c55e;
        --vw-accent-bg: rgba(34, 197, 94, .12);
        --vw-accent-border: rgba(34, 197, 94, .3);
        --vw-danger: #ef4444;
        --vw-danger-bg: rgba(239, 68, 68, .12);
        --vw-wrap-bg: #070d1a;
    }

    /* ── Light theme ────────────────────────────────────────────────────── */
    .vw-theme-light {
        --vw-bg: #ffffff;
        --vw-bg-card: #f8fafc;
        --vw-bg-card-hover: #f1f5f9;
        --vw-bg-input: #f8fafc;
        --vw-border: #e2e8f0;
        --vw-border-focus: #3b82f6;
        --vw-text: #334155;
        --vw-text-muted: #64748b;
        --vw-text-heading: #0f172a;
        --vw-primary: #3b82f6;
        --vw-primary-hover: #2563eb;
        --vw-primary-glow: rgba(59, 130, 246, .2);
        --vw-accent: #16a34a;
        --vw-accent-bg: rgba(22, 163, 74, .08);
        --vw-accent-border: rgba(22, 163, 74, .2);
        --vw-danger: #dc2626;
        --vw-danger-bg: rgba(220, 38, 38, .08);
        --vw-wrap-bg: #f1f5f9;
    }

    /* ── Wrapper ────────────────────────────────────────────────────────── */
    .vw-demo-wrap {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        background: var(--vw-wrap-bg);
        font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
        -webkit-font-smoothing: antialiased;
    }

    /* ── Wizard shell ───────────────────────────────────────────────────── */
    .volt-wizard {
        background: var(--vw-bg);
        color: var(--vw-text);
        border-radius: 14px;
        max-width: 520px;
        width: 100%;
        box-shadow: 0 25px 60px -12px rgba(0, 0, 0, .55), 0 0 0 1px var(--vw-border);
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .vw-theme-light .volt-wizard {
        box-shadow: 0 25px 60px -12px rgba(0, 0, 0, .1), 0 0 0 1px var(--vw-border);
    }

    /* ── Header ─────────────────────────────────────────────────────────── */
    .vw-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        padding: 24px 24px 14px;
        gap: 12px;
    }

    .vw-header__left {
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }

    .vw-header__icon {
        flex-shrink: 0;
        width: 46px;
        height: 46px;
        border-radius: 10px;
        background: var(--vw-accent-bg);
        border: 1px solid var(--vw-accent-border);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .vw-header__title {
        font-size: 18px;
        font-weight: 700;
        color: var(--vw-text-heading);
        margin: 0;
        line-height: 1.3;
    }

    .vw-header__desc {
        font-size: 13px;
        color: var(--vw-text-muted);
        margin: 2px 0 0;
        line-height: 1.4;
    }

    .vw-header__close {
        background: none;
        border: none;
        color: var(--vw-text-muted);
        cursor: pointer;
        padding: 5px;
        border-radius: 6px;
        transition: all .2s;
    }

    .vw-header__close:hover {
        color: var(--vw-text);
        background: var(--vw-bg-card);
    }

    /* ── Progress ───────────────────────────────────────────────────────── */
    .vw-progress {
        padding: 0 24px 18px;
    }

    .vw-progress__track {
        height: 5px;
        background: var(--vw-border);
        border-radius: 99px;
        overflow: hidden;
    }

    .vw-progress__fill {
        height: 100%;
        background: linear-gradient(90deg, var(--vw-primary), #60a5fa);
        border-radius: 99px;
        transition: width .5s cubic-bezier(.4, 0, .2, 1);
        box-shadow: 0 0 14px var(--vw-primary-glow);
    }

    /* ── Content ────────────────────────────────────────────────────────── */
    .vw-content {
        padding: 0 24px;
        min-height: 140px;
        transition: opacity .25s ease, transform .25s ease;
    }

    .vw-content--enter-forward {
        opacity: 0;
        transform: translateX(14px);
    }

    .vw-content--enter-backward {
        opacity: 0;
        transform: translateX(-14px);
    }

    /* ── Step header ────────────────────────────────────────────────────── */
    .vw-step-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: var(--vw-bg-card);
        border: 1px solid var(--vw-border);
        border-radius: 10px;
        padding: 14px 18px;
        margin-bottom: 18px;
    }

    .vw-step-header__left {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .vw-step-num {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        background: var(--vw-accent-bg);
        color: var(--vw-accent);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .vw-step-title {
        font-size: 15px;
        font-weight: 600;
        color: var(--vw-text-heading);
        margin: 0;
        line-height: 1.3;
    }

    .vw-step-desc {
        font-size: 12px;
        color: var(--vw-text-muted);
        margin: 1px 0 0;
        line-height: 1.3;
    }

    .vw-step-dots {
        display: flex;
        gap: 6px;
    }

    .vw-step-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--vw-border);
        transition: background .3s;
    }

    .vw-step-dot.active {
        background: var(--vw-primary);
    }

    .vw-step-body {
        padding-bottom: 4px;
    }

    /* ── Footer ─────────────────────────────────────────────────────────── */
    .vw-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 24px 24px;
        gap: 12px;
    }

    .vw-footer__left,
    .vw-footer__right {
        display: flex;
        gap: 10px;
    }

    /* ── Buttons ────────────────────────────────────────────────────────── */
    .vw-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 22px;
        font-size: 14px;
        font-weight: 600;
        border-radius: 8px;
        border: 1px solid transparent;
        cursor: pointer;
        transition: all .2s;
        line-height: 1;
        white-space: nowrap;
        font-family: inherit;
    }

    .vw-btn:disabled {
        opacity: .4;
        cursor: not-allowed;
    }

    .vw-btn--ghost {
        background: transparent;
        color: var(--vw-text-muted);
        border-color: var(--vw-border);
    }

    .vw-btn--ghost:hover:not(:disabled) {
        background: var(--vw-bg-card);
        color: var(--vw-text);
    }

    .vw-btn--outline {
        background: transparent;
        color: var(--vw-text);
        border-color: var(--vw-border);
    }

    .vw-btn--outline:hover:not(:disabled) {
        background: var(--vw-bg-card);
        border-color: var(--vw-text-muted);
    }

    .vw-btn--primary {
        background: var(--vw-primary);
        color: #fff;
        border-color: var(--vw-primary);
        box-shadow: 0 2px 10px var(--vw-primary-glow);
    }

    .vw-btn--primary:hover:not(:disabled) {
        background: var(--vw-primary-hover);
        box-shadow: 0 4px 18px var(--vw-primary-glow);
        transform: translateY(-1px);
    }

    .vw-btn--primary:active:not(:disabled) {
        transform: translateY(0);
    }

    .vw-btn--loading {
        pointer-events: none;
    }

    /* ── Form elements ──────────────────────────────────────────────────── */
    .vw-field {
        margin-bottom: 18px;
    }

    .vw-label {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 14px;
        font-weight: 600;
        color: var(--vw-text-heading);
        margin-bottom: 8px;
    }

    .vw-input {
        width: 100%;
        padding: 11px 15px;
        font-size: 14px;
        background: var(--vw-bg-input);
        border: 1px solid var(--vw-border);
        border-radius: 8px;
        color: var(--vw-text);
        outline: none;
        transition: border-color .2s, box-shadow .2s;
        font-family: inherit;
        box-sizing: border-box;
    }

    .vw-input::placeholder {
        color: var(--vw-text-muted);
    }

    .vw-input:focus {
        border-color: var(--vw-border-focus);
        box-shadow: 0 0 0 3px var(--vw-primary-glow);
    }

    .vw-select {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%2394a3b8' viewBox='0 0 24 24'%3E%3Cpath d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
        padding-right: 40px;
        cursor: pointer;
    }

    .vw-textarea {
        width: 100%;
        padding: 11px 15px;
        font-size: 14px;
        background: var(--vw-bg-input);
        border: 1px solid var(--vw-border);
        border-radius: 8px;
        color: var(--vw-text);
        outline: none;
        transition: border-color .2s, box-shadow .2s;
        font-family: inherit;
        box-sizing: border-box;
        resize: vertical;
        min-height: 80px;
    }

    .vw-textarea:focus {
        border-color: var(--vw-border-focus);
        box-shadow: 0 0 0 3px var(--vw-primary-glow);
    }

    .vw-hint {
        font-size: 12px;
        color: var(--vw-text-muted);
        margin: 6px 0 0;
    }

    .vw-error {
        font-size: 12px;
        color: var(--vw-danger);
        margin: 6px 0 0;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .vw-input.vw-input--error {
        border-color: var(--vw-danger);
    }

    /* ── Option cards ───────────────────────────────────────────────────── */
    .vw-option-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: var(--vw-bg-card);
        border: 1px solid var(--vw-border);
        border-radius: 10px;
        padding: 16px 18px;
        margin-bottom: 10px;
        cursor: pointer;
        transition: all .2s;
        user-select: none;
    }

    .vw-option-card:hover {
        background: var(--vw-bg-card-hover);
        border-color: var(--vw-text-muted);
    }

    .vw-option-card--selected {
        border-color: var(--vw-primary) !important;
        background: rgba(59, 130, 246, .06) !important;
    }

    .vw-option-card__left {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .vw-option-card__icon {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        background: var(--vw-bg-input);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--vw-text-muted);
    }

    .vw-option-card__text h4 {
        font-size: 14px;
        font-weight: 600;
        color: var(--vw-text-heading);
        margin: 0 0 2px;
    }

    .vw-option-card__text p {
        font-size: 12px;
        color: var(--vw-text-muted);
        margin: 0;
    }

    .vw-option-card__radio {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: 2px solid var(--vw-border);
        transition: all .2s;
        position: relative;
        flex-shrink: 0;
    }

    .vw-option-card--selected .vw-option-card__radio {
        border-color: var(--vw-primary);
        background: var(--vw-primary);
    }

    .vw-option-card--selected .vw-option-card__radio::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #fff;
        transform: translate(-50%, -50%);
    }

    /* ── Badge ───────────────────────────────────────────────────────────── */
    .vw-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 2px 9px;
        font-size: 11px;
        font-weight: 600;
        border-radius: 99px;
        background: var(--vw-accent-bg);
        color: var(--vw-accent);
        border: 1px solid var(--vw-accent-border);
    }

    .vw-badge--blue {
        background: rgba(59, 130, 246, .1);
        color: #3b82f6;
        border-color: rgba(59, 130, 246, .3);
    }

    .vw-badge--red {
        background: var(--vw-danger-bg);
        color: var(--vw-danger);
        border-color: rgba(239, 68, 68, .3);
    }

    /* ── Review table ───────────────────────────────────────────────────── */
    .vw-review {
        background: var(--vw-bg-card);
        border: 1px solid var(--vw-border);
        border-radius: 8px;
        padding: 14px 18px;
        margin-bottom: 14px;
    }

    .vw-review__row {
        display: flex;
        justify-content: space-between;
        padding: 9px 0;
    }

    .vw-review__row+.vw-review__row {
        border-top: 1px solid var(--vw-border);
    }

    .vw-review__label {
        color: var(--vw-text-muted);
        font-size: 13px;
    }

    .vw-review__value {
        font-size: 14px;
        font-weight: 500;
        word-break: break-all;
        text-align: right;
        max-width: 60%;
    }

    /* ── Meta bar (debug only) ──────────────────────────────────────────── */
    .vw-meta {
        margin-top: 18px;
        padding: 10px 18px;
        background: rgba(255, 255, 255, .04);
        border-radius: 8px;
        font-size: 12px;
        color: var(--vw-text-muted);
        max-width: 520px;
        width: 100%;
        text-align: center;
    }

    .vw-meta strong {
        color: var(--vw-text);
        font-weight: 600;
    }

    /* ── Responsive ─────────────────────────────────────────────────────── */
    @media (max-width: 560px) {
        .vw-demo-wrap {
            padding: 12px;
        }

        .volt-wizard {
            border-radius: 10px;
        }

        .vw-header {
            padding: 18px 18px 12px;
        }

        .vw-progress {
            padding: 0 18px 14px;
        }

        .vw-content {
            padding: 0 18px;
        }

        .vw-footer {
            padding: 12px 18px 18px;
        }

        .vw-btn {
            padding: 9px 16px;
            font-size: 13px;
        }
    }
</style>
