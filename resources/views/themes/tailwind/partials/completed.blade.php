<div class="px-8 py-16 text-center">
    <div class="w-16 h-16 rounded-full bg-green-100 dark:bg-green-900/30 flex items-center justify-center mx-auto mb-5 border-2 border-green-200 dark:border-green-700">
        <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20 6L9 17l-5-5"/>
        </svg>
    </div>

    <h3 class="text-xl font-extrabold text-gray-900 dark:text-gray-100 tracking-tight">
        {{ $wizard->completedTitle() }}
    </h3>

    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400 max-w-sm mx-auto leading-relaxed">
        {{ $wizard->completedMessage() }}
    </p>

    @if ($wizard->showRestartButton())
        <button
            wire:click="resetWizard"
            class="mt-8 px-8 py-3 text-sm font-extrabold rounded-2xl text-white bg-blue-600 hover:bg-blue-700 shadow-lg shadow-blue-600/20 active:scale-95 transition-all"
        >
            {{ $wizard->restartLabel() }}
        </button>
    @endif
</div>
