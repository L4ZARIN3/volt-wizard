@props([
    'value'       => '',
    'field'       => '',
    'selected'    => false,
    'title'       => '',
    'description' => '',
    'icon'        => null,
])

@php
    $isSelected = $selected || (isset($wizardState) && ($wizardState[$field] ?? null) === $value);
@endphp

<div
    class="vw-option-card {{ $isSelected ? 'vw-option-card--selected' : '' }}"
    wire:click="setState('{{ $field }}', '{{ $value }}')"
>
    <div class="vw-option-card__left">
        @if ($icon)
            <div class="vw-option-card__icon">
                {!! $icon !!}
            </div>
        @endif
        <div class="vw-option-card__text">
            <h4>{{ $title }}</h4>
            @if ($description)
                <p>{{ $description }}</p>
            @endif
        </div>
    </div>
    <span class="vw-option-card__radio"></span>
</div>
