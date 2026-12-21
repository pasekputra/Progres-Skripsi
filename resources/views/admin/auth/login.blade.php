@extends('layouts.auth_admin_layout')

@section('title', 'Masuk Admin')

@section('content')
    <div class="rounded-2xl border border-orange-100 bg-white p-5 shadow-xl sm:p-8">
        <!-- Logo / Brand Header -->
        <div class="mb-6 text-center sm:mb-8">
            <div class="mb-4 inline-flex h-14 w-14 items-center justify-center rounded-full bg-orange-100 text-orange-600 shadow-inner">
                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
            </div>
            <h1 class="text-xl font-bold tracking-tight text-gray-900 sm:text-2xl">Admin Putri Ayu Rent</h1>
            <p class="mt-1 text-sm text-gray-500">Silakan masuk untuk mengelola sistem rental</p>
        </div>

        <!-- Session Status -->
        @if (session('status'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 p-3 text-sm font-medium text-green-600">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="" class="space-y-5">
            @csrf

            <!-- Input Username -->
            <div>
                <label for="username" class="mb-1 block text-sm font-medium text-gray-700">Username</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus autocomplete="username"
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm transition focus:border-orange-500 focus:ring-2 focus:ring-orange-500 sm:py-2.5 @error('username') border-red-500 @enderror"
                    placeholder="Username">

                @error('username')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Input Password -->
            <div>
                <div class="mb-1 flex items-center justify-between gap-3">
                    <label for="password" class="block text-sm font-medium text-gray-700">Kata Sandi</label>

                    @if (Route::has('admin.password.request'))
                        <a href="{{ route('admin.password.request') }}" class="py-1 text-xs text-orange-600 hover:underline">
                            Lupa sandi?
                        </a>
                    @endif
                </div>

                <!-- Password Input + Toggle Eye -->
                <div class="relative">
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3 pr-12 text-sm transition focus:border-orange-500 focus:ring-2 focus:ring-orange-500 sm:py-2.5 @error('password') border-red-500 @enderror"
                        placeholder="••••••••">

                    <button type="button" id="togglePassword"
                        class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-gray-400 transition hover:text-orange-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-500"
                        aria-label="Tampilkan password">

                        <!-- Icon Eye -->
                        <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>

                        <!-- Icon Eye Off -->
                        <svg id="eyeOffIcon" xmlns="http://www.w3.org/2000/svg"
                            class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 3l18 18M10.584 10.587a2 2 0 002.828 2.828" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9.88 5.09A10.8 10.8 0 0112 4.875c4.478 0 8.268 2.943 9.542 7a10.8 10.8 0 01-4.132 5.527M6.228 6.228A10.96 10.96 0 002.458 12c1.274 4.057 5.064 7 9.542 7 1.57 0 3.06-.378 4.37-1.047" />
                        </svg>
                    </button>
                </div>

                @error('password')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between">
                <label class="flex min-h-[44px] cursor-pointer items-center">
                    <input type="checkbox" name="remember"
                        class="size-[18px] rounded border-gray-300 text-orange-600 focus:ring-orange-500">
                    <span class="ml-2 text-sm text-gray-600">Ingat Saya</span>
                </label>
            </div>

            <!-- Submit Button -->
            <button type="submit"
                class="w-full rounded-lg bg-orange-600 px-4 py-3 cursor-pointer text-sm font-medium text-white shadow-md transition duration-200 hover:bg-orange-700 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2">
                Login
            </button>
        </form>
    </div>

    <!-- JavaScript Toggle Password -->
    <script>
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');
        const eyeIcon = document.getElementById('eyeIcon');
        const eyeOffIcon = document.getElementById('eyeOffIcon');

        togglePassword.addEventListener('click', function () {
            const isPassword = passwordInput.type === 'password';

            // Ubah tipe input password
            passwordInput.type = isPassword ? 'text' : 'password';

            // Ganti ikon mata
            eyeIcon.classList.toggle('hidden', isPassword);
            eyeOffIcon.classList.toggle('hidden', !isPassword);

            // Perbarui label aksesibilitas
            this.setAttribute(
                'aria-label',
                isPassword ? 'Sembunyikan password' : 'Tampilkan password'
            );
        });
    </script>
@endsection