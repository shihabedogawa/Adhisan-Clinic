@props([
    'title',
    'value',
    'color' => 'gray',
])

<div class="bg-white border border-gray-200 rounded-lg px-5 py-4">
    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">
        {{ $title }}
    </p>

    <div class="mt-2 flex items-end gap-2">
        <span class="text-3xl font-semibold text-{{ $color }}-600 leading-none">
            {{ $value }}
        </span>
    </div>
</div>
