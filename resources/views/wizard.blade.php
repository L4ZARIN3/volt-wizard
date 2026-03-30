@php
    /** @var \VoltWizard\Wizard|\VoltWizard\Concerns\HasWizard $wizard */
    /** @var \VoltWizard\Step|null $step */
@endphp

<div class="vw-demo-wrap">
    @include('volt-wizard::partials.styles')

    @if ($completed)
        @include('volt-wizard::partials.completed')
    @else
        <div class="volt-wizard"
             wire:key="wizard-shell"
             x-data="{
                 extractDetail(event) {
                     const detail = event.detail;
                     return Array.isArray(detail) ? detail[0] : detail;
                 }
             }"
             @wizard-child-state-changed.window="
                 const detail = extractDetail($event);
                 if (detail && detail.wizardId === $wire.id) {
                     $wire.call('onStepStateMerged', detail.state || {});
                 }
             "
             @wizard-child-step-completed.window="
                 const detail = extractDetail($event);
                 if (detail && detail.wizardId === $wire.id) {
                     $wire.call('onStepCompleted');
                 }
             "
             @wizard-child-can-proceed.window="
                 const detail = extractDetail($event);
                 if (detail && detail.wizardId === $wire.id) {
                     $wire.call('onStepCanProceed', detail.canProceed ?? true);
                 }
             "
             @wizard-child-go-to-step.window="
                 const detail = extractDetail($event);
                 if (detail && detail.wizardId === $wire.id) {
                     $wire.call('onChildGoToStep', detail.slug);
                 }
             ">

            {{-- Header --}}
            @include('volt-wizard::partials.header')

            {{-- Progress bar --}}
            @include('volt-wizard::partials.progress')

            {{-- Content --}}
            <div class="vw-content" wire:key="step-{{ $step?->getSlug() }}" x-data="{ show: false, dir: '{{ $animDirection }}' }" x-init="$nextTick(() => show = true)"
                x-bind:class="{
                    'vw-content--enter-forward': !show && dir === 'forward',
                    'vw-content--enter-backward': !show && dir === 'backward',
                }">
                @if ($step)
                    {{-- Step header --}}
                    @include('volt-wizard::partials.step-header')

                    {{-- Step body --}}
                    <div class="vw-step-body">
                        @if ($step->isComponent())
                            {{-- Render as independent Livewire/Volt component --}}
                            @livewire(
                                $step->getComponent(),
                                [
                                    'wizardState' => $state,
                                    'wizardId' => $wizard->getId(),
                                ],
                                key('step-component-' . $step->getSlug())
                            )
                        @else
                            {{-- Render as Blade partial (@include) --}}
                            @php
                                $stepView = $step->getView();
                                $prefix = $wizard->stepsViewPrefix();
                                $fullView = $stepView ? ($prefix ? "{$prefix}.{$stepView}" : $stepView) : null;
                            @endphp

                            @if ($fullView && view()->exists($fullView))
                                @include($fullView, [
                                    'state' => $state,
                                    'wizard' => $wizard,
                                    'step' => $step,
                                ])
                            @elseif ($stepView && view()->exists($stepView))
                                @include($stepView, [
                                    'state' => $state,
                                    'wizard' => $wizard,
                                    'step' => $step,
                                ])
                            @else
                                <div class="vw-hint" style="text-align: center; padding: 24px 0;">
                                    Step view not found:
                                    <strong>{{ $fullView ?: $stepView ?: $step->getSlug() }}</strong>
                                </div>
                            @endif
                        @endif
                    </div>
                @endif
            </div>

            {{-- Footer --}}
            @include('volt-wizard::partials.footer')
        </div>

        {{-- Debug bar --}}
        @if ($wizard->showDebugBar())
            @include('volt-wizard::partials.debug')
        @endif
    @endif
</div>
