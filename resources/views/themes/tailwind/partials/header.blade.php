<div class="px-8 py-6 shrink-0 flex items-start justify-between bg-gray-100 dark:bg-gray-800">
    <div class="flex items-start gap-4">
        <div class="w-12 h-12 rounded-2xl bg-white dark:bg-gray-700 flex items-center justify-center border border-gray-200 dark:border-gray-600 shadow-sm">
            @if ($wizard->wizardIcon() === 'default')
                <svg class="w-7 h-7 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 2L2 7l10 5 10-5-10-5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 17l10 5 10-5"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 12l10 5 10-5"/>
                </svg>
            @else
                {!! $wizard->wizardIcon() !!}
            @endif
        </div>
        <div class="min-w-0">
            <h2 class="text-xl font-extrabold text-gray-900 dark:text-gray-100 tracking-tight">
                {{ $wizard->wizardTitle() }}
            </h2>
            @if ($wizard->wizardSubtitle())
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                    {{ $wizard->wizardSubtitle() }}
                </p>
            @endif
        </div>
    </div>

    <button
        wire:click="cancelWizard"
        x-on:click="$dispatch('close-modal', '{{ $wizard->wizardModalName() }}')"
        class="p-2.5 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 hover:bg-white dark:hover:bg-gray-700 rounded-xl transition-all border border-transparent hover:border-gray-200 dark:hover:border-gray-600"
    >
        <span class="sr-only">Fechar</span>
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>
</div>
