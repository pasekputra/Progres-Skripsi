@if ($paginator->hasPages())
    @php
        $anchor   = '#daftar-motor';
        $dasar    = 'inline-flex min-h-10 min-w-10 shrink-0 items-center justify-center rounded-lg border px-3 py-1.5 text-sm font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-400';
        $biasa    = 'border-gray-200 bg-white text-gray-700 hover:border-orange-300 hover:bg-orange-50 hover:text-orange-600';
        $aktif    = 'border-orange-500 bg-orange-500 text-white';
        $nonaktif = 'cursor-not-allowed border-gray-200 bg-gray-50 text-gray-300';
    @endphp

    <nav role="navigation" aria-label="Navigasi halaman data motor"
         class="flex flex-col items-center justify-between gap-3 sm:flex-row">
        <p class="text-sm text-gray-500">
            Menampilkan
            <strong class="font-semibold text-gray-800">{{ $paginator->firstItem() }}</strong>–<strong class="font-semibold text-gray-800">{{ $paginator->lastItem() }}</strong>
            dari
            <strong class="font-semibold text-gray-800">{{ $paginator->total() }}</strong>
            data
        </p>

        <div class="flex flex-wrap items-center justify-center gap-2">
            @if ($paginator->onFirstPage())
                <span class="{{ $dasar }} {{ $nonaktif }}" aria-disabled="true" aria-label="Halaman sebelumnya">&lsaquo; Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}{{ $anchor }}" rel="prev"
                   class="{{ $dasar }} {{ $biasa }}" aria-label="Halaman sebelumnya">&lsaquo; Sebelumnya</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-1 text-sm text-gray-400">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="{{ $dasar }} {{ $aktif }}">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}{{ $anchor }}" class="{{ $dasar }} {{ $biasa }}"
                               aria-label="Ke halaman {{ $page }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}{{ $anchor }}" rel="next"
                   class="{{ $dasar }} {{ $biasa }}" aria-label="Halaman berikutnya">Berikutnya &rsaquo;</a>
            @else
                <span class="{{ $dasar }} {{ $nonaktif }}" aria-disabled="true" aria-label="Halaman berikutnya">Berikutnya &rsaquo;</span>
            @endif
        </div>
    </nav>
@endif
