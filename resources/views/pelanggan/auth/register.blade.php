@extends('layouts.auth_pelanggan_layout')

@section('title', 'Registrasi | ' . config('rental.nama'))

{{-- Panel kiri (tampil di layar >= lg) --}}
@section('panel')
    @php
        $langkah = [
            'Isi data dirimu dengan lengkap dan benar.',
            'Pilih motor, tentukan tanggal sewa, lalu bayar online.',
            'Pantau status pembayaran dan masa sewamu dari sistem.',
        ];
    @endphp

    <p class="mb-3 text-[11px] font-bold uppercase tracking-[.16em] text-brand-dark">{{ config('rental.nama') }}</p>
    <h2 class="mb-8 text-[30px] font-normal leading-[1.2] tracking-[-.02em]">Satu akun, perjalanan lebih mudah</h2>

    <ol class="space-y-4">
        @foreach ($langkah as $i => $l)
            <li class="flex items-start gap-3 text-sm">
                <span class="mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-full bg-white text-[11px] font-bold text-brand-dark">{{ $i + 1 }}</span>
                <span>{{ $l }}</span>
            </li>
        @endforeach
    </ol>
@endsection

@section('panel_catatan')
    <p>Cukup daftar saat kamu siap memesan. Melihat motor tidak perlu akun.</p>beranda
@endsection

{{-- Form --}}
@section('content')
    <div class="mb-6 sm:mb-7">
        <p class="mb-2 text-[11px] font-bold uppercase tracking-[.16em] text-brand-dark">Daftar</p>
        <h1 class="mb-1 text-2xl font-normal leading-[1.2] tracking-[-.02em] sm:text-[28px]">Buat akun baru</h1>
        <p class="text-sm text-muted">Lengkapi data berikut untuk mulai memesan motor.</p>
    </div>

    <form method="POST" action="{{ route('pelanggan.auth.register.proses') }}" class="space-y-5">
       
        @csrf
        <x-pelanggan.input label="Nama lengkap" name="nama" placeholder="Nama sesuai identitas" autocomplete="name" oninput="this.value = this.value.replace(/[0-9]/g, '')" />
        <x-pelanggan.input label="Email" name="email" type="email" placeholder="nama@email.com" autocomplete="email" inputmode="email" />
        <x-pelanggan.input label="Nomor WhatsApp" name="whatsapp" type="tel" placeholder="08xxxxxxxxxx" autocomplete="tel" inputmode="tel"
                      hint="Dipakai untuk menghubungi kamu terkait pesanan." />
        <x-pelanggan.input label="Alamat" name="alamat" type="textarea" placeholder="Alamat tempat tinggal" autocomplete="street-address" />
        {{-- Satu kolom di HP, dua kolom mulai layar sm. Ikon mata ditangani komponen x-pelanggan.input --}}
        <div class="grid gap-5 sm:grid-cols-2">
            <x-pelanggan.input label="Kata sandi" name="password" type="password" placeholder="Minimal 8 karakter" autocomplete="new-password" />
            <x-pelanggan.input label="Ulangi kata sandi" name="password_confirmation" type="password" placeholder="Ketik ulang" autocomplete="new-password" />
        </div>

        <button type="submit"
                class="inline-flex w-full items-center cursor-pointer justify-center gap-2 rounded-xl bg-brand px-6 py-3.5 text-sm font-semibold text-ink shadow-[0_6px_16px_rgba(245,130,32,.28)] transition hover:bg-brand-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2">
            Registrasi</i>
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-muted sm:mt-7">
        Sudah punya akun?
        <a href="{{ route('pelanggan.auth.login') }}" class="font-semibold text-brand-dark hover:text-brand">Login</a>
    </p>
@endsection