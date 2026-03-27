{{--
    Wizard Modal — clean, standalone, no conflicts.

    Usage:

    <x-volt-wizard::themes.tailwind.components.modal
        name="create-instance"
        maxWidth="2xl"
    >
        <livewire:wizards::ui.whatsapp.create-instance />
    </x-volt-wizard::themes.tailwind.components.modal>

    Open from anywhere:
        $dispatch('open-modal', 'create-instance')
        or Livewire: $this->dispatch('open-modal', 'create-instance')

    Close from inside:
        $dispatch('close-modal', 'create-instance')
        or Livewire: $this->dispatch('close-modal', 'create-instance')
--}}

@props(['name', 'maxWidth' => '2xl'])

@php
    $maxWidthClass = match ($maxWidth) {
        'sm' => 'sm:max-w-sm',
        'md' => 'sm:max-w-md',
        'lg' => 'sm:max-w-lg',
        'xl' => 'sm:max-w-xl',
        '2xl' => 'sm:max-w-2xl',
        '3xl' => 'sm:max-w-3xl',
        default => 'sm:max-w-2xl',
    };
@endphp

<div x-data="{ open: false }"
    x-on:open-modal.window="if ($event.detail === '{{ $name }}') { open = true; document.body.classList.add('overflow-hidden') }"
    x-on:close-modal.window="if ($event.detail === '{{ $name }}') { open = false; document.body.classList.remove('overflow-hidden') }"
    x-on:keydown.escape.window="if (open) { open = false; document.body.classList.remove('overflow-hidden') }" x-cloak>
    {{-- Overlay --}}
    <template x-teleport="body">
        <div x-show="open" class="fixed inset-0 z-50 overflow-y-auto">
            {{-- Backdrop --}}
            <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                x-on:click="open = false; document.body.classList.remove('overflow-hidden')"
                class="fixed inset-0 bg-gray-900/50 backdrop-blur-sm transition-opacity"></div>

            {{-- Panel --}}
            <div class="fixed inset-0 z-10">
                <div class="flex min-h-full items-center justify-center p-4">
                    <div x-show="open" x-transition:enter="ease-out duration-300"
                        x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                        x-transition:leave="ease-in duration-200"
                        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                        x-transition:leave-end="opacity-0 scale-95 translate-y-4"
                        x-on:click.outside="open = false; document.body.classList.remove('overflow-hidden')"
                        class="w-full {{ $maxWidthClass }}">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>
