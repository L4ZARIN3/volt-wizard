{{--
    Tailwind Option Card — use in step views:

    <x-volt-wizard::themes.tailwind.components.option-card
        wire:click="setState('type', 'emulator')"
        :selected="($state['type'] ?? '') === 'emulator'"
        title="Emulator API"
        description="Conecte via QR ou código com seu celular"
    >
        <x-slot:icon>
            <svg class="w-5 h-5" ...>...</svg>
        </x-slot:icon>
    </x-volt-wizard::themes.tailwind.components.option-card>

    Or short alias if you register it (see README).
--}}

@props([
    'selected'    => false,
    'title'       => '',
    'description' => '',
])

<button
    type="button"
    {{ $attributes->except(['title', 'description', 'selected']) }}
    @class([
        'group w-full flex items-center gap-4 p-4 rounded-2xl border-2 text-left transition-all duration-200 cursor-pointer outline-none',
        'focus-visible:ring-2 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-gray-900',
        'border-blue-500 dark:border-blue-400 bg-blue-50/60 dark:bg-blue-900/20 ring-1 ring-blue-200 dark:ring-blue-800 focus-visible:ring-blue-400' => $selected,
        'border-gray-200 dark:border-gray-700 bg-gray-100/60 dark:bg-gray-800/60 hover:border-gray-300 dark:hover:border-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800 focus-visible:ring-gray-400' => !$selected,
    ])
>
    {{-- Icon --}}
    <div @class([
        'w-10 h-10 min-w-10 min-h-10 rounded-full flex items-center justify-center flex-none transition-colors duration-200',
        'bg-blue-100 text-blue-600 ring-1 ring-inset ring-blue-200 dark:bg-blue-900/40 dark:text-blue-400 dark:ring-blue-700' => $selected,
        'bg-gray-200 text-gray-600 ring-1 ring-inset ring-gray-300 dark:bg-gray-700 dark:text-gray-400 dark:ring-gray-600 group-hover:bg-gray-200 dark:group-hover:bg-gray-600' => !$selected,
    ])>
        @if (isset($icon))
            {{ $icon }}
        @else
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
        @endif
    </div>

    {{-- Text --}}
    <div class="min-w-0 flex-1">
        <p @class([
            'font-semibold text-sm leading-snug transition-colors duration-200',
            'text-blue-700 dark:text-blue-300' => $selected,
            'text-gray-800 dark:text-gray-100' => !$selected,
        ])>
            {{ $title }}
        </p>
        @if ($description)
            <p @class([
                'text-xs mt-0.5 leading-relaxed transition-colors duration-200',
                'text-blue-500 dark:text-blue-400' => $selected,
                'text-gray-500 dark:text-gray-400' => !$selected,
            ])>
                {{ $description }}
            </p>
        @endif
    </div>

    {{-- Radio indicator --}}
    <div @class([
        'w-5 h-5 rounded-full border-2 flex items-center justify-center shrink-0 transition-all duration-200',
        'border-blue-500 bg-blue-500 dark:border-blue-400 dark:bg-blue-400' => $selected,
        'border-gray-300 dark:border-gray-600 bg-transparent group-hover:border-gray-400 dark:group-hover:border-gray-400' => !$selected,
    ])>
        @if ($selected)
            <div class="w-2 h-2 rounded-full bg-white"></div>
        @endif
    </div>
</button>
