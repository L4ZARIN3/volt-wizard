@props([
    'label' => '',
    'value' => '',
    'masked' => false,
])

<div class="vw-review__row">
    <span class="vw-review__label">{{ $label }}</span>
    <span class="vw-review__value">
        @if ($masked && !empty($value))
            ••••••••
        @else
            {{ $value ?: '—' }}
        @endif
    </span>
</div>
