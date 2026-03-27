<div class="shrink-0 flex items-center justify-between gap-4 p-4 bg-gray-100 dark:bg-gray-700/20 rounded-2xl border border-gray-200 dark:border-gray-700">
    <div class="flex items-center gap-3 min-w-0">
        <div class="w-10 h-10 rounded-xl bg-white dark:bg-gray-800 flex items-center justify-center shadow-sm border border-gray-200 dark:border-gray-600">
            <span class="text-sm font-extrabold text-blue-600 dark:text-blue-400">
                {{ $currentIndex }}
            </span>
        </div>
        <div class="min-w-0">
            <p class="text-sm font-extrabold text-gray-900 dark:text-gray-100 truncate">
                {{ $step->getTitle() }}
            </p>
            @if ($step->getDescription())
                <p class="text-xs text-gray-500 dark:text-gray-400 truncate">
                    {{ $step->getDescription() }}
                </p>
            @endif
        </div>
    </div>

    @if ($totalSteps > 1)
        <div class="flex items-center gap-2">
            @for ($i = 0; $i < $totalSteps; $i++)
                <div @class([
                    'w-2.5 h-2.5 rounded-full transition-colors duration-300',
                    'bg-blue-600' => $i < $currentIndex,
                    'bg-gray-300 dark:bg-gray-600' => $i >= $currentIndex,
                ])></div>
            @endfor
        </div>
    @endif
</div>
