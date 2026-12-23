{{--
    Pagination bertema Putri Ayu.
    Pemakaian: {{ $motors->links('pelanggan.pagination.pelanggan') }}

    Responsif:
      - HP (< sm)  : tombol sebelumnya, teks "Halaman X dari Y", tombol berikutnya (muat di layar 320px)
      - sm ke atas : tombol sebelumnya, deretan nomor halaman, tombol berikutnya
    Target sentuh 44px di HP, 40px mulai layar sm.
--}}
@if ($paginator->hasPages())
    @php
        $dasar    = 'inline-flex size-11 shrink-0 items-center justify-center rounded-xl border text-sm font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-brand sm:size-10';
        $biasa    = 'border-line bg-white text-ink hover:border-brand hover:text-brand-dark';
        $aktif    = 'border-brand bg-brand text-ink';
        $nonaktif = 'cursor-not-allowed border-line bg-white text-muted/50';

        // simplePaginate() tidak punya lastPage()
        $punyaTotal = method_exists($paginator, 'lastPage');
    @endphp

    <nav role="navigation" aria-label="Navigasi halaman" class="flex items-center justify-center gap-2">

        {{-- Sebelumnya --}}
        @if ($paginator->onFirstPage())
            <span class="{{ $dasar }} {{ $nonaktif }}" aria-disabled="true" aria-label="Halaman sebelumnya">
                <i data-lucide="chevron-left" class="size-[18px]"></i>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $dasar }} {{ $biasa }}" aria-label="Halaman sebelumnya">
                <i data-lucide="chevron-left" class="size-[18px]"></i>
            </a>
        @endif

        {{-- HP: ringkasan halaman --}}
        @if ($punyaTotal)
            <p class="min-w-[120px] px-2 text-center text-sm text-muted sm:hidden">
                Halaman <strong class="text-ink">{{ $paginator->currentPage() }}</strong>
                dari <strong class="text-ink">{{ $paginator->lastPage() }}</strong>
            </p>
        @endif

        {{-- sm ke atas: nomor halaman --}}
        <div class="hidden flex-wrap items-center justify-center gap-2 sm:flex">
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-1 text-muted">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="{{ $dasar }} {{ $aktif }}">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="{{ $dasar }} {{ $biasa }}" aria-label="Ke halaman {{ $page }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach
        </div>

        {{-- Berikutnya --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $dasar }} {{ $biasa }}" aria-label="Halaman berikutnya">
                <i data-lucide="chevron-right" class="size-[18px]"></i>
            </a>
        @else
            <span class="{{ $dasar }} {{ $nonaktif }}" aria-disabled="true" aria-label="Halaman berikutnya">
                <i data-lucide="chevron-right" class="size-[18px]"></i>
            </span>
        @endif
    </nav>
@endif