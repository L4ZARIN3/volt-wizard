{{--
    Tailwind Field — use in step views:

    <x-volt-wizard::themes.tailwind.components.field
        label="Nome da Instância"
        field="instance_name"
        hint="Dê um nome para identificar"
    >
        <input
            class="vw-tw-input"
            wire:model.live="wizardState.instance_name"
            placeholder="Ex: WhatsApp Vendas"
        />
    </x-volt-wizard::themes.tailwind.components.field>
--}}

@props([
    'label' => '',
    'field' => '',
    'hint'  => '',
    'badge' => null,
])

<div class="mb-5">
    @if ($label)
        <label class="flex items-center gap-2 text-sm font-semibold text-gray-800 dark:text-gray-100 mb-2">
            {{ $label }}
            @if ($badge)
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 text-[11px] font-semibold rounded-full bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400 border border-green-200 dark:border-green-800">
                    {{ $badge }}
                </span>
            @endif
        </label>
    @endif

    {{ $slot }}

    @if ($hint)
        <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400 leading-relaxed">{{ $hint }}</p>
    @endif

    @error("wizardState.{$field}")
        <p class="mt-1.5 text-xs text-red-600 dark:text-red-400 flex items-center gap-1">
            <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>
            </svg>
            {{ $message }}
        </p>
    @enderror
</div>
