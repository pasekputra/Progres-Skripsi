<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Masuk Admin') - Putri Ayu Rent</title>
    @include('admin.partials.favicon')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Cegah zoom otomatis iOS Safari saat fokus ke input (font < 16px) */
        @media (max-width: 639.98px) {
            .admin-area :is(input:not([type="checkbox"], [type="radio"], [type="file"], [type="range"], [type="color"]), select, textarea) {
                font-size: 16px;
            }
        }
    </style>
</head>
<body class="admin-area flex min-h-dvh items-center justify-center bg-orange-50/50 text-gray-800 antialiased selection:bg-orange-500 selection:text-white">

    <div class="w-full max-w-md px-4 py-8 sm:px-6">
        @yield('content')
    </div>

    @stack('scripts')
</body>
</html>