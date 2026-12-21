@props(['title', 'subtitle' => null])

{{-- HP: judul di atas, tombol/aksi di bawahnya (selebar layar). sm ke atas: sejajar. --}}
<div class="mb-5 flex flex-col gap-3 sm:mb-6 sm:flex-row sm:items-center sm:justify-between">
    <div class="min-w-0">
        <h1 class="text-xl font-bold text-gray-900 sm:text-2xl">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-0.5 text-sm text-gray-500">{{ $subtitle }}</p>
        @endif
    </div>
    @isset($actions)
        <div class="flex w-full flex-wrap items-center gap-2 sm:w-auto sm:justify-end">{{ $actions }}</div>
    @endisset
</div>