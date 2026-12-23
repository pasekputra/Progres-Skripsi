@extends('layouts.auth_administrator_layout')

@section('title', 'Masuk Administrator')

@section('content')
    @php
        $input = 'w-full rounded-xl border bg-gray-50 py-3 pl-11 text-sm outline-none transition focus:bg-white focus:ring-4 focus:ring-brand/20 focus:border-brand';
    @endphp

    {{-- Latar foto, sama dengan hero beranda --}}
    <div class="fixed inset-0 -z-10 bg-ink">
        <img src="{{ asset('images/hero-tabanan.jpg') }}" alt="" class="size-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-br from-black/80 via-black/50 to-brand-dark/60"></div>
    </div>

    <div class="overflow-hidden rounded-3xl bg-white/95 shadow-2xl backdrop-blur">
        <div class="h-1.5 bg-gradient-to-r from-brand via-brand-hover to-leaf"></div>

        <div class="p-6 sm:p-9">
            <div class="mb-8 text-center">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Putri Ayu Rent Bike"
                     class="mx-auto mb-4 size-20 rounded-full bg-brand object-cover ring-4 ring-peach">
                <h1 class="text-2xl font-bold tracking-tight text-ink">Panel Administrator</h1>
                <p class="mt-1 text-sm text-muted">Masuk untuk mengelola Putri Ayu Rent Bike</p>
            </div>

            @if (session('status'))
                <div class="mb-4 rounded-xl border border-green-200 bg-green-50 p-3 text-sm font-medium text-green-700">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="" class="space-y-5">
                @csrf

                <div>
                    <label for="username" class="mb-1.5 block text-sm font-semibold text-ink">Username</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-muted">
                            <i data-lucide="user" class="size-[18px]"></i>
                        </span>
                        <input id="username" name="username" type="text" value="{{ old('username') }}" required autofocus
                               autocomplete="username" placeholder="Masukkan username"
                               class="{{ $input }} pr-4 {{ $errors->has('username') ? 'border-red-500' : 'border-gray-200' }}">
                    </div>
                    @error('username')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="mb-1.5 flex items-center justify-between gap-3">
                        <label for="password" class="block text-sm font-semibold text-ink">Kata Sandi</label>
                        @if (Route::has('administrator.password.request'))
                            <a href="{{ route('administrator.password.request') }}" class="text-xs font-semibold text-brand-dark hover:underline">
                                Lupa sandi?
                            </a>
                        @endif
                    </div>
                    <div class="relative">
                        <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-muted">
                            <i data-lucide="lock" class="size-[18px]"></i>
                        </span>
                        <input id="password" name="password" type="password" required autocomplete="current-password"
                               placeholder="••••••••"
                               class="{{ $input }} pr-12 {{ $errors->has('password') ? 'border-red-500' : 'border-gray-200' }}">
                        <button type="button" id="togglePassword" aria-label="Tampilkan password"
                                class="absolute inset-y-0 right-0 flex w-12 cursor-pointer items-center justify-center rounded-r-xl text-muted hover:text-brand-dark focus:outline-none focus-visible:ring-2 focus-visible:ring-brand">
                            <span id="eyeIcon"><i data-lucide="eye" class="size-5"></i></span>
                            <span id="eyeOffIcon" class="hidden"><i data-lucide="eye-off" class="size-5"></i></span>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex min-h-[44px] cursor-pointer items-center gap-2 text-sm text-muted">
                    <input type="checkbox" name="remember" class="size-[18px] rounded accent-brand">
                    Ingat saya
                </label>

                <button type="submit"
                        class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-brand py-3.5 text-sm font-bold text-ink shadow-lg shadow-brand/30 transition hover:-translate-y-0.5 hover:bg-brand-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-brand focus-visible:ring-offset-2">
                    Masuk <i data-lucide="arrow-right" class="size-[18px]"></i>
                </button>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const input = document.getElementById('password');
            const tampil = input.type === 'password';

            input.type = tampil ? 'text' : 'password';
            document.getElementById('eyeIcon').classList.toggle('hidden', tampil);
            document.getElementById('eyeOffIcon').classList.toggle('hidden', !tampil);
            this.setAttribute('aria-label', tampil ? 'Sembunyikan password' : 'Tampilkan password');
        });
    </script>
@endsection