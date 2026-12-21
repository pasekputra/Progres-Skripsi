@props(['label', 'value', 'hint' => null])

<div class="min-w-0 rounded-xl border border-orange-100 bg-white p-4 shadow-sm sm:p-5">
    <p class="text-sm text-gray-500">{{ $label }}</p>
    <p class="mt-2 break-words text-xl font-bold text-orange-600 sm:text-2xl">{{ $value }}</p>
    @if ($hint)
        <p class="mt-1 text-xs text-gray-400">{{ $hint }}</p>
    @endif
</div>