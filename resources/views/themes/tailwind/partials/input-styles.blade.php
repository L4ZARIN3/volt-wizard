{{--
    Include this once in your layout or in the wizard view
    if you want ready-made input classes that match the theme.

    Usage: @include('volt-wizard::themes.tailwind.partials.input-styles')

    Then use: class="vw-tw-input", class="vw-tw-select", class="vw-tw-textarea"
--}}

<style>
    .vw-tw-input,
    .vw-tw-select,
    .vw-tw-textarea {
        width: 100%;
        padding: 0.625rem 0.9375rem;
        font-size: 0.875rem;
        line-height: 1.5;
        border-radius: 0.75rem;
        border: 1px solid;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
        font-family: inherit;
        box-sizing: border-box;
    }

    /* Light */
    .vw-tw-input,
    .vw-tw-select,
    .vw-tw-textarea {
        background: #f9fafb;
        border-color: #e5e7eb;
        color: #111827;
    }
    .vw-tw-input::placeholder,
    .vw-tw-textarea::placeholder {
        color: #9ca3af;
    }
    .vw-tw-input:focus,
    .vw-tw-select:focus,
    .vw-tw-textarea:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59,130,246,.15);
    }

    /* Dark */
    @media (prefers-color-scheme: dark) {
        .vw-tw-input,
        .vw-tw-select,
        .vw-tw-textarea {
            background: #1f2937;
            border-color: #374151;
            color: #f3f4f6;
        }
        .vw-tw-input::placeholder,
        .vw-tw-textarea::placeholder {
            color: #6b7280;
        }
        .vw-tw-input:focus,
        .vw-tw-select:focus,
        .vw-tw-textarea:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,.25);
        }
    }

    /* Also support .dark class (Tailwind dark mode) */
    .dark .vw-tw-input,
    .dark .vw-tw-select,
    .dark .vw-tw-textarea {
        background: #1f2937;
        border-color: #374151;
        color: #f3f4f6;
    }
    .dark .vw-tw-input::placeholder,
    .dark .vw-tw-textarea::placeholder {
        color: #6b7280;
    }
    .dark .vw-tw-input:focus,
    .dark .vw-tw-select:focus,
    .dark .vw-tw-textarea:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59,130,246,.25);
    }

    /* Error state */
    .vw-tw-input--error {
        border-color: #ef4444 !important;
    }
    .vw-tw-input--error:focus {
        box-shadow: 0 0 0 3px rgba(239,68,68,.15) !important;
    }

    /* Select chevron */
    .vw-tw-select {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%236b7280' viewBox='0 0 24 24'%3E%3Cpath d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.875rem center;
        padding-right: 2.5rem;
        cursor: pointer;
    }

    .vw-tw-textarea {
        resize: vertical;
        min-height: 5rem;
    }
</style>
