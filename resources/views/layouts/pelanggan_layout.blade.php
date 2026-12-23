<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('rental.nama'))</title>
    @include('pelanggan.partials.favicon')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="tema-kaca bg-white font-sans text-ink antialiased">
    @include('pelanggan.partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('pelanggan.partials.footer')

    {{-- Ikon Lucide dirender oleh resources/js/app.js (tanpa CDN) --}}

    {{-- Dropdown profil & menu mobile (satu-satunya tempat skrip ini) --}}
    <script>
        (function () {
            // Dropdown profil
            const userBtn  = document.getElementById('userMenuBtn');
            const userMenu = document.getElementById('userMenu');
            const userWrap = document.getElementById('userMenuWrap');

            function aturProfil(buka) {
                userMenu.classList.toggle('hidden', !buka);
                userBtn.setAttribute('aria-expanded', String(buka));
            }

            if (userBtn && userMenu && userWrap) {
                userBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    aturProfil(userMenu.classList.contains('hidden'));
                });
                document.addEventListener('click', function (e) {
                    if (!userWrap.contains(e.target)) aturProfil(false);
                });
                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape') aturProfil(false);
                });
            }

            // Menu mobile
            const burger    = document.getElementById('burgerBtn');
            const mobileNav = document.getElementById('mobileNav');

            if (burger && mobileNav) {
                burger.addEventListener('click', function () {
                    const buka = mobileNav.classList.toggle('hidden') === false;
                    burger.setAttribute('aria-expanded', String(buka));
                });
                window.addEventListener('resize', function () {
                    if (window.innerWidth >= 1024) {
                        mobileNav.classList.add('hidden');
                        burger.setAttribute('aria-expanded', 'false');
                    }
                });
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>