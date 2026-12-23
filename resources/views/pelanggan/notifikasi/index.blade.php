@extends('layouts.pelanggan_layout')

@section('title', 'Notifikasi | ' . config('rental.nama'))

@section('content')
@php
    $gaya = [
        'pembayaran_berhasil'    => 'bg-green-100 text-green-700',
        'pembayaran_kedaluwarsa' => 'bg-gray-100 text-gray-600',
        'sewa_h1'                => 'bg-yellow-100 text-yellow-700',
        'sewa_hari_ini'          => 'bg-orange-100 text-orange-700',
        'sewa_terlambat'         => 'bg-red-100 text-red-700',
    ];
    $label = [
        'pembayaran_berhasil'    => 'Pembayaran berhasil',
        'pembayaran_kedaluwarsa' => 'Pembayaran habis waktu',
        'sewa_h1'                => 'Berakhir besok',
        'sewa_hari_ini'          => 'Berakhir hari ini',
        'sewa_terlambat'         => 'Terlambat',
    ];

    // Aman dari null: memakai $pelanggan dari controller bila ada, kalau tidak ambil dari guard web.
    $pengguna    = $pelanggan ?? auth('web')->user();
    $belumDibaca = $pengguna ? $pengguna->unreadNotifications()->count() : 0;
@endphp

<div class="relative overflow-hidden bg-cream">
    <span class="pointer-events-none absolute -top-[70px] left-[8%] z-0 size-[130px] rounded-full border-[25px] border-peach"></span>

    <section class="relative z-[1] py-10 sm:py-16">
        <x-pelanggan.container>
            <div class="mx-auto max-w-3xl">

                {{-- Header: tumpuk di HP, sejajar mulai layar sm --}}
                <div class="mb-6 flex flex-col gap-4 sm:mb-8 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="mb-2 text-[11px] font-bold uppercase tracking-[.16em] text-brand-dark">Akun</p>
                        <h1 class="mb-1 text-[clamp(26px,3.5vw,36px)] font-normal leading-[1.2] tracking-[-.02em]">Notifikasi</h1>
                        <p class="text-sm text-muted">Status pembayaran dan pengingat batas masa sewa.</p>
                    </div>

                    @if ($belumDibaca > 0)
                        <form method="POST" action="{{ route('pelanggan.notifikasi.baca-semua') }}" class="sm:shrink-0">
                            @csrf
                            <button type="submit"
                                    class="inline-flex w-full items-center justify-center gap-2 rounded-full border border-[#F9DCC0] bg-white px-5 py-2.5 text-sm font-medium text-brand-dark shadow-sm transition hover:bg-peach-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-brand sm:w-auto">
                                Tandai semua dibaca
                                <span class="rounded-full bg-brand px-2 py-0.5 text-xs font-semibold text-ink">{{ $belumDibaca }}</span>
                            </button>
                        </form>
                    @endif
                </div>

                @if (session('sukses'))
                    <div class="mb-5 rounded-xl border border-leaf-tint bg-leaf-tint px-4 py-3 text-sm text-leaf">{{ session('sukses') }}</div>
                @endif

                @if ($notifikasi->isEmpty())
                    {{-- Kosong --}}
                    <div class="rounded-[20px] border border-dashed border-[#F9DCC0] bg-white px-5 py-12 text-center sm:rounded-[24px] sm:px-6 sm:py-16">
                        <span class="mx-auto mb-4 flex size-14 items-center justify-center rounded-full bg-peach text-brand-dark">
                            <i data-lucide="bell" class="size-6"></i>
                        </span>
                        <h2 class="mb-1 text-lg font-medium">Belum ada notifikasi</h2>
                        <p class="text-sm text-muted">Pengingat muncul otomatis saat ada sewa yang mendekati atau melewati batas.</p>
                    </div>
                @else
                    {{-- Daftar --}}
                    <div class="space-y-3">
                        @foreach ($notifikasi as $n)
                            @php $d = $n->data ?? []; @endphp

                            {{-- HP & sm: badge, isi, lalu tombol bertumpuk. Mulai md: tiga kolom sejajar --}}
                            <article class="relative flex flex-col gap-3 overflow-hidden rounded-[18px] border bg-white p-4 shadow-card transition hover:shadow-[0_14px_32px_rgba(194,87,12,.14)] sm:p-5 md:flex-row md:items-start md:gap-4
                                            {{ $n->unread() ? 'border-brand' : 'border-line' }}">

                                {{-- Garis penanda notifikasi baru --}}
                                @if ($n->unread())
                                    <span class="absolute inset-y-0 left-0 w-1 bg-brand"></span>
                                @endif

                                <span class="inline-flex shrink-0 self-start whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold {{ $gaya[$n->tipe] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ $label[$n->tipe] ?? 'Info' }}
                                </span>

                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                                        <p class="break-words font-semibold">{{ $d['judul'] ?? 'Notifikasi' }}</p>
                                        @if ($n->unread())
                                            <span class="rounded-full bg-brand px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-ink">Baru</span>
                                        @endif
                                    </div>
                                    <p class="mt-1 break-words text-sm leading-relaxed text-muted">{{ $d['pesan'] ?? '' }}</p>
                                    <p class="mt-2 text-xs text-muted/80">{{ $n->created_at->locale('id')->diffForHumans() }}</p>
                                </div>

                                @if (! empty($d['payment_id']) || $n->unread())
                                    <div class="flex flex-wrap items-center gap-2 md:shrink-0">
                                        @if (! empty($d['payment_id']))
                                            <a href="{{ route('sewa.riwayat') }}"
                                               class="rounded-full border border-[#F9DCC0] px-4 py-2 text-xs font-medium text-brand-dark transition hover:bg-peach-soft">
                                                Lihat riwayat
                                            </a>
                                        @endif

                                        @if ($n->unread())
                                            <form method="POST" action="{{ route('pelanggan.notifikasi.baca', $n->id) }}">
                                                @csrf
                                                <button type="submit"
                                                        class="rounded-full px-4 py-2 text-xs font-medium text-muted transition hover:bg-cream hover:text-ink">
                                                    Tandai dibaca
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @endif
                            </article>
                        @endforeach
                    </div>

                    <div class="mt-8 sm:mt-10">{{ $notifikasi->links('pelanggan.pagination.pelanggan') }}</div>
                @endif

            </div>
        </x-pelanggan.container>
    </section>
</div>
@endsection