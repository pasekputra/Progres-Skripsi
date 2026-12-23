@extends('layouts.pelanggan_layout')

@section('title', 'Putri Ayu Rent Bike | Sewa Motor di Bali')

@section('content')

@php
    $kontak = config('rental.kontak');

    $langkah = [
        ['no' => '01', 'icon' => 'search',        'judul' => 'Pilih Motor',   'isi' => 'Temukan motor yang sesuai gaya perjalananmu.'],
        ['no' => '02', 'icon' => 'calendar-days', 'judul' => 'Pilih Tanggal', 'isi' => 'Tentukan tanggal mulai dan selesai sewa.'],
        ['no' => '03', 'icon' => 'log-in',        'judul' => 'Login',         'isi' => 'Buat akun atau login untuk memudahkan proses sewa.'],
        ['no' => '04', 'icon' => 'credit-card',   'judul' => 'Bayar Online',  'isi' => 'Bayar aman lewat Virtual Account atau QRIS.'],
        ['no' => '05', 'icon' => 'key',           'judul' => 'Ambil Motor',   'isi' => 'Ambil di lokasi atau hubungi kami untuk diantar.'],
    ];

    // Teks keunggulan ini dari desain. Pastikan sesuai layanan asli Anda.
    $keunggulan = [
        ['icon' => 'wrench',     'judul' => 'Garansi Servis',    'isi' => 'Unit selalu dicek dan diservis berkala.'],
        ['icon' => 'hard-hat',   'judul' => 'Gratis 2 Helm',     'isi' => 'Helm bersih dan aman untuk perjalananmu.'],
        ['icon' => 'package',    'judul' => 'Antar Jemput',      'isi' => 'Hubungi kami untuk layanan antar ke lokasimu.'],
        ['icon' => 'headphones', 'judul' => 'Layanan Setiap Hari', 'isi' => 'Tim kami siap membantu pukul ' . sprintf('%02d.00–%02d.00', $kontak['jam_buka'], $kontak['jam_tutup']) . ' WITA.'],
    ];

    $placeholder = asset('images/placeholder-motor.svg');
@endphp

{{-- ===================== HERO ===================== --}}
{{-- Hero dengan foto pemandangan Tabanan. Foto: public/images/hero-tabanan.jpg --}}
<section class="relative isolate -mt-16 overflow-hidden bg-ink pt-16 text-white sm:-mt-20 sm:pt-20">
    <img src="{{ asset('images/hero-tabanan.jpg') }}" alt="Sawah berundak di Tabanan, Bali"
         fetchpriority="high" class="absolute inset-0 -z-20 size-full object-cover">

    {{-- Lapisan gelap agar teks terbaca --}}
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-black/80 via-black/55 to-black/20"></div>

    <x-pelanggan.container class="grid min-h-[560px] items-center gap-10 py-16 lg:min-h-[680px] lg:grid-cols-[1.2fr_.8fr]">
        <div>
            <p class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-3.5 py-1.5 text-xs font-semibold backdrop-blur">
                <i data-lucide="map-pin" class="size-3.5 text-brand"></i> Rental motor di Tabanan, Bali
            </p>

            <h1 class="mb-6 text-[clamp(38px,5.6vw,72px)] font-bold leading-[1.08] tracking-[-.03em]">
                 Sewa Motor di Bali<br> Mudah dan Terpercaya
            </h1>

            <p class="mb-8 max-w-[500px] text-base text-white/80">
                Harga transparan, unit terawat, dan proses sewa tanpa ribet.
            </p>

            <div class="mb-8 flex flex-wrap gap-3">
                <x-pelanggan.button :href="route('pelanggan.motor')">
                    Lihat Motor </i>
                </x-pelanggan.button>
                <a href="#cara-menyewa"
                   class="inline-flex items-center justify-center rounded-xl border border-white/40 bg-white/10 px-6 py-3.5 text-sm font-semibold backdrop-blur transition hover:bg-white/20">
                    Cara Menyewa
                </a>
            </div>

            <dl class="flex gap-8 border-t border-white/20 pt-6">
                <div>
                    <dt class="text-2xl font-bold text-brand">{{ $totalMotor }}</dt>
                    <dd class="text-xs text-white/70">Unit Motor</dd>
                </div>
                <div>
                    <dt class="text-2xl font-bold text-brand">{{ $totalTersedia }}</dt>
                    <dd class="text-xs text-white/70">Siap Disewa</dd>
                </div>
                <div>
                    <dt class="text-2xl font-bold text-brand">{{ sprintf('%02d–%02d', $kontak['jam_buka'], $kontak['jam_tutup']) }}</dt>
                    <dd class="text-xs text-white/70">Jam Layanan (WITA)</dd>
                </div>
            </dl>
        </div>

        <img src="{{ asset('images/logo.png') }}" alt="Logo {{ config('rental.nama') }}"
             class="mx-auto hidden w-full max-w-[380px] rounded-full shadow-2xl lg:block">
    </x-pelanggan.container>
</section>

{{-- ===================== MOTOR PILIHAN ===================== --}}
<section class="bg-cream pb-16 pt-12 sm:pb-24 sm:pt-16">
    <x-pelanggan.container>
        <div class="mb-10 flex flex-col items-start gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-2 text-[11px] font-bold uppercase tracking-[.16em] text-brand-dark">Siap disewa</p>
                <h2 class="mb-2 text-[clamp(28px,3.4vw,38px)] font-normal leading-[1.2] tracking-[-.02em]">Motor Pilihan</h2>
                <p class="text-[15px] text-muted">Unit terbaru yang tersedia untuk menemani keliling Bali.</p>
            </div>
            <a href="{{ route('pelanggan.motor') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand-dark hover:text-brand">
                Lihat Semua <i data-lucide="arrow-right" class="size-[18px]"></i>
            </a>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($motors as $m)
                <x-pelanggan.motor-card :motor="$m" />
            @empty
                <p class="col-span-full py-10 text-center text-muted">Belum ada motor yang tersedia saat ini.</p>
            @endforelse
        </div>
    </x-pelanggan.container>
</section>

{{-- ===================== CARA MENYEWA ===================== --}}
<section id="cara-menyewa" class="scroll-mt-24 py-16 sm:py-24">
    <x-pelanggan.container>
        <div class="mb-10 text-center">
            <p class="mb-2 text-[11px] font-bold uppercase tracking-[.16em] text-brand-dark">Mudah &amp; cepat</p>
            <h2 class="mb-2 text-[clamp(28px,3.4vw,38px)] font-normal leading-[1.2] tracking-[-.02em]">Cara Menyewa</h2>
            <p class="text-[15px] text-muted">Hanya lima langkah sederhana, motormu siap menemani perjalanan.</p>
        </div>

        <ol class="isolate flex flex-wrap items-start justify-center gap-x-2 gap-y-7 sm:flex-nowrap">
            @foreach ($langkah as $s)
                <li class="basis-[calc(50%-8px)] text-center sm:max-w-[250px] sm:flex-1 sm:basis-0">
                    <div class="relative mx-auto mb-[18px] flex size-[68px] items-center justify-center rounded-[24px_26px_22px_28px] bg-peach text-brand-dark">
                        <span class="absolute -left-[22px] -top-3.5 -z-10 text-[26px] font-bold leading-none text-[#F8C9A0]">{{ $s['no'] }}</span>
                        <i data-lucide="{{ $s['icon'] }}" class="size-[26px]"></i>
                    </div>
                    <h3 class="mb-1 text-base font-medium">{{ $s['judul'] }}</h3>
                    <p class="text-[12.5px] text-muted">{{ $s['isi'] }}</p>
                </li>
                @if (! $loop->last)
                    <li class="hidden pt-[22px] text-[#E8B68C] sm:block" aria-hidden="true">
                        <i data-lucide="chevron-right" class="size-[18px]"></i>
                    </li>
                @endif
            @endforeach
        </ol>
    </x-pelanggan.container>
</section>

{{-- ===================== KENAPA KAMI ===================== --}}
<section class="bg-cream py-16 sm:py-24">
    <x-pelanggan.container class="grid items-center gap-9 lg:grid-cols-[.9fr_1.1fr] lg:gap-16">
        <div>
            <p class="mb-2 text-[11px] font-bold uppercase tracking-[.16em] text-brand-dark">Kenapa kami?</p>
            <h2 class="mb-3 text-[clamp(28px,3.4vw,38px)] font-normal leading-[1.2] tracking-[-.02em]">Jelajah Bali dengan tenang</h2>
            <p class="mb-7 max-w-[420px] text-[15px] text-muted">Kami memastikan setiap perjalananmu terasa aman dan menyenangkan, sejak pemesanan hingga motor kembali.</p>
            <x-pelanggan.button :href="route('tentang')">
                Kenali Kami <i data-lucide="arrow-right" class="size-[18px]"></i>
            </x-pelanggan.button>
        </div>

        <div class="grid gap-[18px] sm:grid-cols-2">
            @foreach ($keunggulan as $k)
                <div class="rounded-[18px] border border-[#F9DCC0] bg-peach-soft p-6">
                    <span class="mb-[18px] flex size-[42px] items-center justify-center rounded-xl bg-white text-brand-dark">
                        <i data-lucide="{{ $k['icon'] }}" class="size-[18px]"></i>
                    </span>
                    <h3 class="mb-1 text-base font-medium">{{ $k['judul'] }}</h3>
                    <p class="text-[12.5px] text-muted">{{ $k['isi'] }}</p>
                </div>
            @endforeach
        </div>
    </x-pelanggan.container>

    {{-- Banner ajakan --}}
    <x-pelanggan.container>
        <div class="relative mt-14 flex flex-col items-start justify-between gap-6 overflow-hidden rounded-[28px] border border-[#F9DCC0] bg-peach px-6 py-8 after:pointer-events-none after:absolute after:-right-[50px] after:-top-[60px] after:size-[220px] after:rounded-full after:bg-white/35 sm:mt-[88px] sm:flex-row sm:items-center sm:px-14 sm:py-12 *:relative *:z-10">
            <div>
                <p class="mb-2 text-[11px] font-bold uppercase tracking-[.16em] text-brand-dark">Waktunya berpetualang</p>
                <h2 class="mb-2 text-[clamp(28px,3.4vw,38px)] font-normal leading-[1.2] tracking-[-.02em]">Siap menjelajahi Bali?</h2>
                <p class="text-[15px] text-muted">Pilih motor favoritmu dan mulai perjalanan yang tak terlupakan.</p>
            </div>
            <x-pelanggan.button :href="route('pelanggan.motor')">
                Pilih Motor Sekarang <i data-lucide="arrow-right" class="size-[18px]"></i>
            </x-pelanggan.button>
        </div>
    </x-pelanggan.container>
</section>

@endsection