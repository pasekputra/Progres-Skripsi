@extends('layouts.administrator_layout')

@section('title', 'Profil Administrator')

@section('content')
    @php
        $label = 'mb-1 block text-sm font-medium text-gray-700';

        $namaTampil = $administrator->nama ?? $administrator->name ?? $administrator->username ?? 'Administrator';
        $inisial    = strtoupper(mb_substr($namaTampil, 0, 1));

        // Tiga kolom password: id, name, label, autocomplete, placeholder
        $kolomPassword = [
            ['id' => 'password_lama',         'name' => 'password_lama',         'label' => 'Password lama',        'auto' => 'current-password', 'ph' => null],
            ['id' => 'password',              'name' => 'password',              'label' => 'Password baru',        'auto' => 'new-password',     'ph' => 'Minimal 8 karakter'],
            ['id' => 'password_confirmation', 'name' => 'password_confirmation', 'label' => 'Ulangi password baru', 'auto' => 'new-password',     'ph' => null],
        ];
    @endphp

    <x-administrator.page-header title="Profil Administrator" subtitle="Informasi akun dan keamanan." />

    {{-- Hapus blok ini bila administrator_layout sudah menampilkan pesan sukses/gagal --}}
    @if (session('sukses'))
        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 p-3 text-sm font-medium text-green-700">{{ session('sukses') }}</div>
    @endif

    <div class="grid max-w-4xl gap-6 lg:grid-cols-2">

        {{-- Informasi akun --}}
        <div class="h-fit rounded-xl border border-orange-100 bg-white p-5 shadow-sm">
            <h2 class="mb-4 font-bold text-gray-900">Informasi akun</h2>

            <div class="mb-5 flex items-center gap-3">
                <span class="flex size-12 items-center justify-center rounded-full bg-orange-500 text-lg font-bold text-gray-900">{{ $inisial }}</span>
                <div class="min-w-0">
                    <p class="truncate font-medium text-gray-900">{{ $namaTampil }}</p>
                    <p class="text-xs text-gray-500">Administrator</p>
                </div>
            </div>

            <dl class="space-y-3 border-t border-orange-100 pt-4 text-sm">
                <div class="flex justify-between gap-4">
                    <dt class="text-gray-500">Username</dt>
                    <dd class="font-medium text-gray-900">{{ $administrator->username ?? '-' }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-gray-500">Akun dibuat</dt>
                    <dd>{{ $administrator->created_at ? $administrator->created_at->format('d/m/Y') : '-' }}</dd>
                </div>
            </dl>
        </div>

        {{-- Ubah password --}}
        <form id="ubah-password" method="POST" action="{{ route('administrator.profil.password') }}"
              class="space-y-5 rounded-xl border border-orange-100 bg-white p-5 shadow-sm">
            @csrf
            @method('PUT')

            <h2 class="font-bold text-gray-900">Ubah password</h2>

            @foreach ($kolomPassword as $k)
                <div>
                    <label for="{{ $k['id'] }}" class="{{ $label }}">{{ $k['label'] }}</label>

                    <div class="relative">
                        <input id="{{ $k['id'] }}" name="{{ $k['name'] }}" type="password"
                               autocomplete="{{ $k['auto'] }}" required
                               @if ($k['ph']) placeholder="{{ $k['ph'] }}" @endif
                               class="w-full rounded-lg border py-2.5 pl-4 pr-11 text-sm focus:border-orange-500 focus:ring-2 focus:ring-orange-500 [&::-ms-reveal]:hidden {{ $errors->has($k['name']) ? 'border-red-500' : 'border-gray-300' }}">

                        <button type="button" data-toggle-password="{{ $k['id'] }}"
                                aria-label="Tampilkan password" aria-pressed="false"
                                class="absolute inset-y-0 right-0 flex w-11 items-center justify-center rounded-r-lg text-gray-400 transition hover:text-gray-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-500">

                            {{-- Mata terbuka: password tersembunyi, klik untuk menampilkan --}}
                            <svg data-icon="show" class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>

                            {{-- Mata dicoret: password terlihat, klik untuk menyembunyikan --}}
                            <svg data-icon="hide" class="hidden size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>

                    @error($k['name'])
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach

            <button type="submit"
                    class="rounded-lg bg-orange-500 px-5 py-2.5 text-sm font-semibold text-gray-900 transition hover:bg-orange-400">
                Ubah password
            </button>
        </form>
    </div>

    <script>
        document.querySelectorAll('[data-toggle-password]').forEach(function (tombol) {
            tombol.addEventListener('click', function () {
                const input = document.getElementById(tombol.dataset.togglePassword);
                if (!input) return;

                const tampil = input.type === 'password';
                input.type = tampil ? 'text' : 'password';

                tombol.querySelector('[data-icon="show"]').classList.toggle('hidden', tampil);
                tombol.querySelector('[data-icon="hide"]').classList.toggle('hidden', !tampil);
                tombol.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
                tombol.setAttribute('aria-pressed', String(tampil));
            });
        });
    </script>
@endsection