@php
    /** @var \VoltWizard\Wizard|\VoltWizard\Concerns\HasWizard $wizard */
    /** @var \VoltWizard\Step|null $step */
@endphp

<div class="flex flex-col min-h-0"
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
    @if ($completed)
        @include('volt-wizard::themes.tailwind.partials.completed')
    @else
        {{-- Header --}}
        @include('volt-wizard::themes.tailwind.partials.header')

        {{-- Progress --}}
        @if ($totalSteps > 1)
            @include('volt-wizard::themes.tailwind.partials.progress')
        @endif

        {{-- Content --}}
        <div class="flex-1 flex flex-col p-8 gap-6 min-h-0 overflow-hidden">

            {{-- Step header --}}
            @if ($step)
                @include('volt-wizard::themes.tailwind.partials.step-header')
            @endif

            {{-- Step body --}}
            <div class="flex-1 overflow-y-auto" wire:key="step-{{ $step?->getSlug() }}">
                @if ($step)
                    @if ($step->isComponent())
                        @livewire($step->getComponent(), [
                            'wizardState' => $state,
                            'wizardId'    => $wizard->getId(),
                        ], key('step-component-' . $step->getSlug()))
                    @else
                        @php
                            $stepView = $step->getView();
                            $prefix   = $wizard->stepsViewPrefix();
                            $fullView = $stepView
                                ? ($prefix ? "{$prefix}.{$stepView}" : $stepView)
                                : null;
                        @endphp

                        @if ($fullView && view()->exists($fullView))
                            @include($fullView, ['state' => $state, 'wizard' => $wizard, 'step' => $step])
                        @elseif ($stepView && view()->exists($stepView))
                            @include($stepView, ['state' => $state, 'wizard' => $wizard, 'step' => $step])
                        @else
                            <div class="text-center py-8 text-sm text-gray-400">
                                Step view not found: <strong>{{ $fullView ?: $stepView ?: $step->getSlug() }}</strong>
                            </div>
                        @endif
                    @endif
                @endif
            </div>
        </div>

        {{-- Footer --}}
        @include('volt-wizard::themes.tailwind.partials.footer')

        {{-- Debug --}}
        @if ($wizard->showDebugBar())
            @include('volt-wizard::themes.tailwind.partials.debug')
        @endif
    @endif
</div>
