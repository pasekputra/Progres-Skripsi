{{--
    Kolom isian berlabel + pesan error validasi.
    Pemakaian:
      <x-pelanggan.input label="Email" name="email" type="email" placeholder="nama@email.com" autocomplete="email" />
      <x-pelanggan.input label="Alamat" name="alamat" type="textarea" />
    Untuk type="password" otomatis ada ikon mata untuk menampilkan/menyembunyikan.

    Responsif: ukuran font 16px di HP (mencegah iOS Safari zoom otomatis saat fokus), 14px mulai layar sm.
--}}
@props([
    'label',
    'name',
    'type'         => 'text',
    'placeholder'  => '',
    'autocomplete' => null,
    'hint'         => null,
    'required'     => true,
])

@php
    $adaError = $errors->has($name);
    $kelas    = 'w-full min-w-0 rounded-xl border bg-white px-4 py-3 text-base outline-none transition placeholder:text-muted/70 focus:ring-2 sm:text-sm '
              . ($adaError
                    ? 'border-red-400 focus:border-red-500 focus:ring-red-200'
                    : 'border-line focus:border-brand focus:ring-brand/30');
@endphp

<div class="min-w-0">
    <label for="{{ $name }}" class="mb-1.5 block text-[13px] font-semibold">{{ $label }}</label>

    <div class="relative">
        @if ($type === 'textarea')
            <textarea id="{{ $name }}" name="{{ $name }}" rows="3" placeholder="{{ $placeholder }}"
                      @if ($required) required @endif
                      {{ $attributes->merge(['class' => $kelas . ' resize-y']) }}>{{ old($name) }}</textarea>
        @elseif ($type === 'password')
            <input id="{{ $name }}" name="{{ $name }}" type="password" placeholder="{{ $placeholder }}"
                   @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
                   @if ($required) required @endif
                   {{ $attributes->merge(['class' => $kelas . ' pr-12 [&::-ms-reveal]:hidden']) }}>

            <button type="button" data-toggle-password="{{ $name }}" aria-label="Tampilkan kata sandi" aria-pressed="false"
                    class="absolute inset-y-0 right-0 flex w-12 items-center justify-center rounded-r-xl text-muted transition hover:text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand">

                {{-- Mata terbuka: sandi tersembunyi, klik untuk menampilkan --}}
                <svg data-icon="show" class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>

                {{-- Mata dicoret: sandi terlihat, klik untuk menyembunyikan --}}
                <svg data-icon="hide" class="hidden size-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                </svg>
            </button>
        @else
            <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name) }}" placeholder="{{ $placeholder }}"
                   @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
                   @if ($required) required @endif
                   {{ $attributes->merge(['class' => $kelas]) }}>
        @endif
    </div>

    @error($name)
        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
    @elseif ($hint)
        <p class="mt-1.5 text-xs text-muted">{{ $hint }}</p>
    @enderror
</div>

@if ($type === 'password')
    @once
        <script>
            // Ikon mata: tampilkan / sembunyikan kata sandi (delegasi klik, berlaku untuk semua kolom password)
            document.addEventListener('click', function (e) {
                const tombol = e.target.closest('[data-toggle-password]');
                if (!tombol) return;

                const input = document.getElementById(tombol.dataset.togglePassword);
                if (!input) return;

                const tampil = input.type === 'password';
                input.type = tampil ? 'text' : 'password';

                tombol.querySelector('[data-icon="show"]').classList.toggle('hidden', tampil);
                tombol.querySelector('[data-icon="hide"]').classList.toggle('hidden', !tampil);
                tombol.setAttribute('aria-label', tampil ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
                tombol.setAttribute('aria-pressed', String(tampil));
            });
        </script>
    @endonce
@endif