@props([
    'label'   => '',
    'field'   => '',
    'hint'    => '',
    'badge'   => null,
])

<div class="vw-field">
    @if ($label)
        <label class="vw-label">
            {{ $label }}
            @if ($badge)
                <span class="vw-badge">{{ $badge }}</span>
            @endif
        </label>
    @endif

    {{ $slot }}

    @if ($hint)
        <p class="vw-hint">{{ $hint }}</p>
    @endif

    @error("wizardState.{$field}")
        <p class="vw-error">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>
            </svg>
            {{ $message }}
        </p>
    @enderror
</div>
