@props([
    'label'  => '',
    'value'  => '',
    'masked' => false,
])

<div class="flex items-center justify-between py-3 border-b border-gray-100 dark:border-gray-700/50 last:border-0">
    <span class="text-sm text-gray-500 dark:text-gray-400">{{ $label }}</span>
    <span class="text-sm font-medium text-gray-900 dark:text-gray-100 text-right max-w-[60%] break-all">
        @if ($masked && !empty($value))
            ••••••••
        @else
            {{ $value ?: '—' }}
        @endif
    </span>
</div>
