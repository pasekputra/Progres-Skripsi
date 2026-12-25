@extends('layouts.auth_pelanggan_layout')

@section('title', 'Masuk | ' . config('rental.nama'))

{{-- Panel kiri (tampil di layar >= lg) --}}
@section('panel')
    @php
        $manfaat = [
            'Pesan dan bayar motor online dalam satu alur.',
            'Lihat riwayat sewa dan status pembayaranmu.',
            'Dapat pengingat sebelum masa sewa berakhir.',
        ];
    @endphp

    <p class="mb-3 text-[11px] font-bold uppercase tracking-[.16em] text-brand-dark">{{ config('rental.nama') }}</p>
    <h2 class="mb-8 text-[30px] font-normal leading-[1.2] tracking-[-.02em]">Selamat datang kembali</h2>

    <ul class="space-y-4">
        @foreach ($manfaat as $m)
            <li class="flex items-start gap-3 text-sm">
                <span class="mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-full bg-white text-brand-dark">
                    <i data-lucide="check" class="size-3.5"></i>
                </span>
                <span>{{ $m }}</span>
            </li>
        @endforeach
    </ul>
@endsection

@section('panel_catatan')
    <p>Melihat daftar motor tidak perlu akun.</p>
@endsection

{{-- Form --}}
@section('content')
    <div class="mb-6 sm:mb-7">
        <p class="mb-2 text-[11px] font-bold uppercase tracking-[.16em] text-brand-dark">Masuk</p>
        <h1 class="mb-1 text-2xl font-normal leading-[1.2] tracking-[-.02em] sm:text-[28px]">Masuk ke akunmu</h1>
        <p class="text-sm text-muted">Masuk untuk memesan motor dan melihat riwayat sewamu.</p>
    </div>

    @if (session('status'))
        <div class="mb-5 rounded-xl border border-leaf-tint bg-leaf-tint px-4 py-3 text-sm text-leaf">{{ session('status') }}</div>
    @endif

    @if (session('sukses'))
        <div class="mb-5 rounded-xl border border-leaf-tint bg-leaf-tint px-4 py-3 text-sm text-leaf">{{ session('sukses') }}</div>
    @endif

    <form method="POST" action="{{ route('pelanggan.auth.login.proses') }}" class="space-y-5">
        @csrf

        <x-pelanggan.input label="Email" name="email" type="email" placeholder="nama@email.com" autocomplete="email" inputmode="email" />

        {{-- Ikon mata (tampil/sembunyikan sandi) sudah ditangani komponen x-pelanggan.input --}}
        <x-pelanggan.input label="Kata sandi" name="password" type="password" placeholder="Masukkan kata sandi" autocomplete="current-password" />

        <label class="flex min-h-[44px] cursor-pointer items-center gap-2.5 text-sm text-muted">
            <input type="checkbox" name="remember" class="size-[18px] rounded border-line accent-brand">
            Ingat saya di perangkat ini
        </label>

        <button type="submit"
                class="inline-flex w-full items-center cursor-pointer justify-center gap-2 rounded-xl bg-brand px-6 py-3.5 text-sm font-semibold text-ink shadow-[0_6px_16px_rgba(245,130,32,.28)] transition hover:bg-brand-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2">
            Login
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-muted sm:mt-7">
        Belum punya akun?
        <a href="{{ route('pelanggan.auth.register') }}" class="font-semibold text-brand-dark hover:text-brand">Registrasi sekarang</a>
    </p>
    <p class="mt-2 text-center text-sm text-muted">
        atau <a href="{{ route('pelanggan.motor') }}" class="font-semibold text-brand-dark hover:text-brand">lihat daftar motor dulu</a>
    </p>
@endsection