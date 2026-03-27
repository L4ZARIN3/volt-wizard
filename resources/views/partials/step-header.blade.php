<div class="vw-step-header">
    <div class="vw-step-header__left">
        <div class="vw-step-num">{{ $currentIndex }}</div>
        <div>
            <h3 class="vw-step-title">{{ $step->getTitle() }}</h3>
            @if ($step->getDescription())
                <p class="vw-step-desc">{{ $step->getDescription() }}</p>
            @endif
        </div>
    </div>
    @if ($totalSteps > 1)
        <div class="vw-step-dots">
            @for ($i = 0; $i < $totalSteps; $i++)
                <span class="vw-step-dot {{ $i < $currentIndex ? 'active' : '' }}"></span>
            @endfor
        </div>
    @endif
</div>
