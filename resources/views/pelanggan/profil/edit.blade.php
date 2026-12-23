@extends('layouts.pelanggan_layout')

@section('title', 'Edit Profil | ' . config('rental.nama'))

@section('content')
@php
    $input = 'w-full rounded-xl border border-line bg-white px-4 py-3 text-sm outline-none transition placeholder:text-muted/70 focus:border-brand focus:ring-2 focus:ring-brand/30';
    $label = 'mb-1.5 block text-[13px] font-semibold';
@endphp

<div class="relative overflow-hidden bg-cream">
    <span class="pointer-events-none absolute -top-[70px] left-[8%] z-0 size-[130px] rounded-full border-[25px] border-peach"></span>

    <section class="relative z-[1] py-12 sm:py-16">
        <x-pelanggan.container>
            <div class="mx-auto max-w-xl space-y-6">

                <div>
                    <p class="mb-2 text-[11px] font-bold uppercase tracking-[.16em] text-brand-dark">Akun</p>
                    <h1 class="text-[clamp(26px,3.5vw,36px)] font-normal leading-[1.2] tracking-[-.02em]">Edit profil</h1>
                </div>

                @if (session('sukses'))
                    <div class="rounded-xl border border-leaf-tint bg-leaf-tint px-4 py-3 text-sm text-leaf">{{ session('sukses') }}</div>
                @endif

                {{-- Data diri --}}
                <form method="POST" action="{{ route('pelanggan.profil.update') }}"
                      class="space-y-5 rounded-[20px] border border-line bg-white p-6 shadow-card">
                    @csrf
                    @method('PUT')
                    <h2 class="text-lg font-medium">Data diri</h2>

                    <div>
                        <label for="email" class="{{ $label }}">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $pelanggan->email) }}" required
                               class="{{ $input }} @error('email') border-red-500 @enderror">
                        @error('email') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password_sekarang" class="{{ $label }}">Kata sandi saat ini</label>
                        <input id="password_sekarang" name="password_sekarang" type="password" autocomplete="current-password"
                               class="{{ $input }} @error('password_sekarang') border-red-500 @enderror">
                        <p class="mt-1 text-xs text-muted">Wajib diisi hanya jika mengganti email.</p>
                        @error('password_sekarang') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="nama" class="{{ $label }}">Nama lengkap</label>
                        <input id="nama" name="nama" type="text" value="{{ old('nama', $pelanggan->nama) }}" required
                               class="{{ $input }} @error('nama') border-red-500 @enderror">
                        @error('nama') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="whatsapp" class="{{ $label }}">Nomor WhatsApp</label>
                        <input id="whatsapp" name="whatsapp" type="tel" value="{{ old('whatsapp', $pelanggan->whatsapp) }}" required
                               class="{{ $input }} @error('whatsapp') border-red-500 @enderror">
                        @error('whatsapp') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="alamat" class="{{ $label }}">Alamat</label>
                        <textarea id="alamat" name="alamat" rows="3" required
                                  class="{{ $input }} @error('alamat') border-red-500 @enderror">{{ old('alamat', $pelanggan->alamat) }}</textarea>
                        @error('alamat') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit"
                            class="cursor-pointer rounded-xl bg-brand px-6 py-3 text-sm font-semibold text-ink shadow-[0_6px_16px_rgba(245,130,32,.28)] transition hover:bg-brand-hover">
                        Simpan perubahan
                    </button>
                </form>

                {{-- Ubah kata sandi --}}
                <form id="ubah-password" method="POST" action="{{ route('pelanggan.profil.password') }}"
                      class="scroll-mt-28 space-y-5 rounded-[20px] border border-line bg-white p-6 shadow-card">
                    @csrf
                    @method('PUT')
                    <h2 class="text-lg font-medium">Ubah kata sandi</h2>

                    <div>
                        <label for="password_lama" class="{{ $label }}">Kata sandi lama</label>
                        <input id="password_lama" name="password_lama" type="password" autocomplete="current-password" required
                               class="{{ $input }} @error('password_lama') border-red-500 @enderror">
                        @error('password_lama') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="password" class="{{ $label }}">Kata sandi baru</label>
                            <input id="password" name="password" type="password" autocomplete="new-password" required
                                   placeholder="Minimal 8 karakter"
                                   class="{{ $input }} @error('password') border-red-500 @enderror">
                            @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="password_confirmation" class="{{ $label }}">Ulangi kata sandi baru</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required
                                   class="{{ $input }}">
                        </div>
                    </div>

                    <button type="submit"
                            class="cursor-pointer rounded-xl bg-brand px-6 py-3 text-sm font-semibold text-ink shadow-[0_6px_16px_rgba(245,130,32,.28)] transition hover:bg-brand-hover">
                        Ubah kata sandi
                    </button>
                </form>
            </div>
        </x-pelanggan.container>
    </section>
</div>



@endsection
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('input[type="password"]').forEach((input) => {
        // Bungkus input supaya tombol bisa diletakkan di dalamnya
        const bungkus = document.createElement('div');
        bungkus.className = 'relative';
        input.parentNode.insertBefore(bungkus, input);
        bungkus.appendChild(input);
        input.classList.add('pr-12');

        const tombol = document.createElement('button');
        tombol.type = 'button'; // agar tidak ikut men-submit form
        tombol.className = 'absolute right-2 top-1/2 flex size-9 -translate-y-1/2 cursor-pointer items-center justify-center text-muted hover:text-brand-dark';

        const pasangIkon = () => {
            const terlihat = input.type === 'text';
            tombol.innerHTML = `<i data-lucide="${terlihat ? 'eye-off' : 'eye'}" class="size-[18px]"></i>`;
            tombol.setAttribute('aria-label', terlihat ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            window.lucide?.createIcons();
        };

        tombol.addEventListener('click', () => {
            input.type = input.type === 'password' ? 'text' : 'password';
            pasangIkon();
        });

        bungkus.appendChild(tombol);
        pasangIkon();
    });
});
</script>