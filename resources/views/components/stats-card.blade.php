@props(['label', 'value', 'icon', 'color' => 'rose'])

<div {{ $attributes->merge(['class' => 'bg-white rounded-xl border border-gray-200 p-5 shadow-sm']) }}>
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-gray-500">{{ $label }}</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $value }}</p>
        </div>
        <div class="w-10 h-10 rounded-lg bg-{{ $color }}-50 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5 text-{{ $color }}-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}" />
            </svg>
        </div>
    </div>
</div>
