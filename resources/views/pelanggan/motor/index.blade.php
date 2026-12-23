@extends('layouts.pelanggan_layout')

@section('title', 'Daftar Motor | ' . config('rental.nama'))

@section('content')

@php
    $opsiUrut = [
        'terbaru'  => 'Terbaru',
        'termurah' => 'Harga Termurah',
        'termahal' => 'Harga Termahal',
    ];

    // Link kategori: pertahankan pencarian & urutan yang sedang dipakai
    $linkKategori = fn ($id = null) => route('pelanggan.motor', array_filter([
        'search'   => $search !== '' ? $search : null,
        'sort'     => $sort !== 'terbaru' ? $sort : null,
        'kategori' => $id,
    ]));

    $adaFilter  = $search !== '' || $kategoriId;

    // text-base di HP (16px) agar iOS tidak zoom saat fokus, text-sm mulai layar sm
    $inputKelas = 'w-full rounded-xl border border-line bg-white px-4 py-3 text-base outline-none transition placeholder:text-muted/70 focus:border-brand focus:ring-2 focus:ring-brand/30 sm:text-sm';

    // Chip kategori (hanya tampil mulai layar sm)
    $chip = 'whitespace-nowrap rounded-full border px-4 py-2 text-[13px] font-medium transition';
@endphp

<div class="relative overflow-hidden bg-cream">

    {{-- Hiasan lingkaran --}}
    <span class="pointer-events-none absolute -top-[70px] left-[8%] z-0 size-[130px] rounded-full border-[25px] border-peach"></span>

    {{-- ===================== HEADER ===================== --}}
    <section class="relative z-[1] border-b border-line bg-peach-soft px-4 py-10 text-center sm:px-6 sm:py-16">
        <h1 class="mb-3 text-[clamp(28px,4vw,44px)] font-normal leading-[1.2] tracking-[-.02em]">Pilih motor untuk perjalananmu</h1>
        <p class="mx-auto max-w-[560px] text-sm text-muted">Cari berdasarkan nama atau merk, lalu urutkan sesuai kebutuhanmu.</p>
    </section>

    <section class="relative z-[1] pb-14 pt-8 sm:pb-24 sm:pt-10">
        <x-pelanggan.container>

            {{-- ===================== PENCARIAN & FILTER ===================== --}}
            <form method="GET" action="{{ route('pelanggan.motor') }}"
                  class="grid gap-3 rounded-[18px] border border-line bg-white p-3 shadow-card sm:rounded-[20px] sm:p-4 sm:grid-cols-[1fr_auto] lg:grid-cols-[1fr_210px_auto]">
                @if ($kategoriId)
                    <input type="hidden" name="kategori" value="{{ $kategoriId }}">
                @endif

                <div class="relative sm:col-span-2 lg:col-span-1">
                    <i data-lucide="search" class="pointer-events-none absolute left-4 top-1/2 size-[18px] -translate-y-1/2 text-muted"></i>
                    <input type="search" name="search" value="{{ $search }}" maxlength="60"
                           placeholder="Cari nama atau merk motor…" class="{{ $inputKelas }} pl-11">
                </div>

                <select name="sort" onchange="this.form.submit()" aria-label="Urutkan" class="{{ $inputKelas }} cursor-pointer">
                    @foreach ($opsiUrut as $nilai => $label)
                        <option value="{{ $nilai }}" @selected($sort === $nilai)>{{ $label }}</option>
                    @endforeach
                </select>

                <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-brand px-6 py-3 text-sm font-semibold text-ink shadow-[0_6px_16px_rgba(245,130,32,.28)] transition hover:bg-brand-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2 sm:w-auto">
                    <i data-lucide="search" class="size-[18px]"></i> Cari
                </button>
            </form>

            {{-- Kategori: disembunyikan di HP (< sm) --}}
            @if ($daftarKategori->isNotEmpty())
                <div class="mt-5 hidden gap-2.5 sm:flex sm:flex-wrap">
                    <a href="{{ $linkKategori() }}"
                       class="{{ $chip }} {{ $kategoriId ? 'border-line bg-white hover:border-brand' : 'border-brand bg-brand text-ink' }}">
                        Semua
                    </a>
                    @foreach ($daftarKategori as $k)
                        <a href="{{ $linkKategori($k->id) }}"
                           class="{{ $chip }} {{ (string) $kategoriId === (string) $k->id ? 'border-brand bg-brand text-ink' : 'border-line bg-white hover:border-brand' }}">
                            {{ $k->nama }}
                        </a>
                    @endforeach
                    <p class="text-xs text-gray-500">
</p>
                </div>
            @endif

            {{-- Bagian ini yang diganti saat pindah halaman --}}
            <div id="hasil-motor">

                {{-- Ringkasan hasil --}}
                <div id="daftar-motor" class="scroll-mt-24 mb-5 mt-6 flex flex-wrap items-center justify-between gap-x-3 gap-y-2 text-sm text-muted sm:mb-6 sm:mt-8">
                    @if ($motors->total() > 0)
                        <p>Menampilkan <strong class="text-ink">{{ $motors->firstItem() }}–{{ $motors->lastItem() }}</strong>
                           dari <strong class="text-ink">{{ $motors->total() }}</strong> motor</p>
                    @else
                        <p>Tidak ada motor ditemukan</p>
                    @endif

                    @if ($adaFilter)
                        <a href="{{ route('pelanggan.motor') }}" class="inline-flex items-center gap-1.5 py-1 font-semibold text-brand-dark hover:text-brand">
                            <i data-lucide="x" class="size-4"></i> Reset filter
                        </a>
                    @endif
                </div>

                {{-- ===================== DAFTAR MOTOR ===================== --}}
                @if ($motors->isNotEmpty())
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3">
                        @foreach ($motors as $motor)
                            <x-pelanggan.motor-card :motor="$motor" />
                        @endforeach
                    </div>

                    <div class="mt-10 sm:mt-12">
                        {{ $motors->links('pelanggan.pagination.pelanggan') }}
                    </div>
                @else
                    <div class="rounded-[20px] border border-dashed border-[#F9DCC0] bg-white px-5 py-12 text-center sm:rounded-[24px] sm:px-6 sm:py-16">
                        <span class="mx-auto mb-4 flex size-14 items-center justify-center rounded-full bg-peach text-brand-dark">
                            <i data-lucide="search-x" class="size-6"></i>
                        </span>
                        <h2 class="mb-1 text-lg font-medium">Motor tidak ditemukan</h2>
                        <p class="mb-6 text-sm text-muted">Coba kata kunci lain atau hapus filter yang sedang dipakai.</p>
                        <x-pelanggan.button :href="route('pelanggan.motor')" class="w-full sm:w-auto">Lihat Semua Motor</x-pelanggan.button>
                    </div>
                @endif
            </div>
        </x-pelanggan.container>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const hasil = document.getElementById('hasil-motor');

    hasil.addEventListener('click', async (e) => {
        const link = e.target.closest('nav[aria-label="Navigasi halaman"] a');
        if (!link || e.ctrlKey || e.metaKey || e.shiftKey) return;
        e.preventDefault();
        hasil.style.opacity = '0.5';

        try {
            const respon = await fetch(link.href);
            if (!respon.ok) throw new Error('Gagal memuat');

            const html = await respon.text();
            const baru = new DOMParser().parseFromString(html, 'text/html').getElementById('hasil-motor');

            hasil.innerHTML = baru.innerHTML;
            window.lucide?.createIcons(); // gambar ulang ikon
            history.pushState({}, '', link.href.split('#')[0]);
            hasil.style.opacity = '';
        } catch {
            window.location.href = link.href;
        }
    });

    window.addEventListener('popstate', () => location.reload());
});
</script>

@endsection