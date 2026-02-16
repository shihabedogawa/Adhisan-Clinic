@props([
    'title',
    'value',
    'color' => 'gray',
    'hint' => null,
])

<div class="bg-white border rounded-lg p-5">
    <p class="text-sm text-gray-500">{{ $title }}</p>

    <p class="mt-2 text-3xl font-semibold text-{{ $color }}-600">
        {{ $value }}
    </p>

    @if($hint)
        <p class="text-xs text-gray-400 mt-1">{{ $hint }}</p>
    @endif
</div>



