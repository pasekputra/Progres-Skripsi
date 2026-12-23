<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - Administrator Putri Ayu Rent Bike</title>
    @include('administrator.partials.favicon')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* iOS Safari memperbesar halaman otomatis saat fokus ke input ber-font < 16px.
           Di HP (< sm) semua kolom isian di area administrator dipaksa 16px; mulai sm kembali ke text-sm. */
        @media (max-width: 639.98px) {
            .administrator-area :is(input:not([type="checkbox"], [type="radio"], [type="file"], [type="range"], [type="color"]), select, textarea) {
                font-size: 16px;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="administrator-area bg-orange-50/40 text-gray-800 antialiased">
    <div class="min-h-dvh lg:flex">
        {{-- overlay untuk sidebar di HP --}}
        <div id="sidebar-overlay" class="fixed inset-0 z-30 hidden bg-black/40 lg:hidden" aria-hidden="true"></div>

        @include('administrator.partials.sidebar')

        <div class="flex min-w-0 flex-1 flex-col">
            @include('administrator.partials.topbar')

            <main class="flex-1 p-4 sm:p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
     
     (function () {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            const toggles = document.querySelectorAll('[data-sidebar-toggle]');

            function setSidebar(open) {
                sidebar.classList.toggle('-translate-x-full', !open);
                overlay.classList.toggle('hidden', !open);
                document.body.classList.toggle('overflow-hidden', open); // kunci scroll halaman saat menu terbuka di HP
                toggles.forEach(function (b) { b.setAttribute('aria-expanded', String(open)); });
            }

            toggles.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    setSidebar(sidebar.classList.contains('-translate-x-full'));
                });
            });
            overlay.addEventListener('click', function () { setSidebar(false); });

            // Pindah ke layar lebar: pastikan keadaan HP direset
            window.addEventListener('resize', function () {
                if (window.innerWidth >= 1024) setSidebar(false);
            });

            // Modal konfirmasi
            function bukaModal(modal) { modal.classList.remove('hidden'); modal.classList.add('flex'); }
            function tutupModal(modal) { modal.classList.add('hidden'); modal.classList.remove('flex'); }

                       // Pakai delegasi agar tombol hasil pindah halaman tetap berfungsi
            document.addEventListener('click', function (e) {
                const btn = e.target.closest('[data-modal-open]');
                if (!btn) return;
                const modal = document.getElementById(btn.dataset.modalOpen);
                if (!modal) return;
                const form = modal.querySelector('form');
                if (form && btn.dataset.action) form.action = btn.dataset.action;
                bukaModal(modal);
            });
            document.querySelectorAll('[data-modal-close]').forEach(function (btn) {
                btn.addEventListener('click', function () { tutupModal(btn.closest('[data-modal]')); });
            });
            // Klik latar gelap menutup modal
            document.querySelectorAll('[data-modal]').forEach(function (modal) {
                modal.addEventListener('click', function (e) { if (e.target === modal) tutupModal(modal); });
            });

            // Tombol Esc: tutup sidebar & modal
            document.addEventListener('keydown', function (e) {
                if (e.key !== 'Escape') return;
                setSidebar(false);
                document.querySelectorAll('[data-modal]:not(.hidden)').forEach(tutupModal);
            });
        })();
   

    (function () {
        const kunci = 'posisi-scroll:' + location.pathname;

        // Kembalikan posisi setelah pindah halaman
        const posisi = sessionStorage.getItem(kunci);
        if (posisi !== null) {
            sessionStorage.removeItem(kunci);
            window.addEventListener('load', function () {
                window.scrollTo(0, Number(posisi));
            });
        }

        // Simpan posisi saat link pagination diklik
        document.addEventListener('click', function (e) {
            if (!e.target.closest('nav[role="navigation"] a')) return;
            const y = window.scrollY;

            setTimeout(function () {
                // Lewati jika sudah ditangani AJAX (tanpa reload)
                if (!e.defaultPrevented) sessionStorage.setItem(kunci, y);
            });
        });
    })();
   </script>
    @stack('scripts')
</body>
</html>