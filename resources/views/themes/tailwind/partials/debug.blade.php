<div class="px-8 py-3 bg-gray-50 dark:bg-gray-900 border-t border-gray-200 dark:border-gray-700 text-xs text-gray-400 flex items-center justify-center gap-4">
    <span>Step: <strong class="text-gray-600 dark:text-gray-300">{{ $wizard->currentStepSlug }}</strong></span>
    <span class="opacity-30">|</span>
    <span>Path: <strong class="text-gray-600 dark:text-gray-300">{{ $state['type'] ?? '—' }}</strong></span>
    <span class="opacity-30">|</span>
    <span>Progress: <strong class="text-gray-600 dark:text-gray-300">{{ $currentIndex }}/{{ $totalSteps }}</strong> ({{ $progressPercent }}%)</span>
    <span class="opacity-30">|</span>
    <span>Can proceed: <strong class="text-gray-600 dark:text-gray-300">{{ $canProceed ? 'yes' : 'no' }}</strong></span>
</div>
