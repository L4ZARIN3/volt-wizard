@php
    $actions = $step?->getActions() ?? [];
@endphp

<div class="w-full px-8 py-6 bg-gray-100 dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 flex items-center gap-4 shrink-0">
    {{-- Left side --}}
    <div class="flex items-center gap-3">
        @if ($actions['cancel'] ?? false)
            <button
                type="button"
                wire:click="cancelWizard"
                x-on:click="$dispatch('close-modal', '{{ $wizard->wizardModalName() }}')"
                class="px-6 py-2.5 text-sm font-semibold rounded-2xl bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-100 hover:bg-gray-50 dark:hover:bg-gray-600 border border-gray-200 dark:border-gray-600 transition-all"
            >
                {{ $wizard->cancelLabel() }}
            </button>
        @endif
    </div>

    {{-- Right side --}}
    <div class="flex-1 flex items-center justify-end gap-3">
        {{-- Back --}}
        @if (($actions['back'] ?? false) && !$isFirst)
            <button
                type="button"
                wire:click="previousStep"
                wire:loading.attr="disabled"
                class="px-6 py-2.5 text-sm font-semibold rounded-2xl bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-100 hover:bg-gray-50 dark:hover:bg-gray-600 border border-gray-200 dark:border-gray-600 transition-all"
            >
                {{ $wizard->backLabel() }}
            </button>
        @endif

        {{-- Next / Finish --}}
        @if ($actions['next'] ?? false)
            <button
                type="button"
                wire:click="nextStep"
                @if ($processing || !$canProceed) disabled @endif
                x-data="{
                    get isDisabled() {
                        return {{ ($processing || !$canProceed) ? 'true' : 'false' }};
                    }
                }"
                class="relative px-8 py-3 text-sm font-extrabold rounded-2xl text-white transition-all flex items-center justify-center gap-2 overflow-hidden min-w-[120px]"
                :class="isDisabled
                    ? 'bg-gray-300 dark:bg-gray-600 cursor-not-allowed shadow-none'
                    : 'bg-blue-600 hover:bg-blue-700 shadow-lg shadow-blue-600/20 active:scale-95'"
            >
                {{-- Spinner --}}
                <svg
                    wire:loading
                    wire:target="nextStep"
                    class="animate-spin h-4 w-4 text-white"
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                >
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>

                <span wire:loading.remove wire:target="nextStep">
                    {{ $wizard->nextLabel() }}
                </span>
                <span wire:loading wire:target="nextStep">
                    Aguarde...
                </span>
            </button>
        @endif

        {{-- Close --}}
        @if ($actions['close'] ?? false)
            <button
                type="button"
                wire:click="cancelWizard"
                x-on:click="$dispatch('close-modal', '{{ $wizard->wizardModalName() }}')"
                class="px-6 py-2.5 text-sm font-semibold rounded-2xl bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-100 hover:bg-gray-50 dark:hover:bg-gray-600 border border-gray-200 dark:border-gray-600 transition-all"
            >
                {{ $wizard->closeLabel() }}
            </button>
        @endif
    </div>
</div>
