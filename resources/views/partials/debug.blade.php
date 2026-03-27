<div class="vw-meta">
    <span>Step: <strong>{{ $wizard->currentStepSlug }}</strong></span>
    <span style="margin: 0 8px; opacity: .3">|</span>
    <span>Path: <strong>{{ $state['type'] ?? '—' }}</strong></span>
    <span style="margin: 0 8px; opacity: .3">|</span>
    <span>Progress: <strong>{{ $currentIndex }}/{{ $totalSteps }}</strong> ({{ $progressPercent }}%)</span>
    <span style="margin: 0 8px; opacity: .3">|</span>
    <span>History: <strong>{{ implode(' → ', $wizard->stepHistory) }}</strong></span>
</div>
