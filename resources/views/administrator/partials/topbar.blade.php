@php
    $administratorLogin       = auth('administrator')->user();
    $administratorNama        = $administratorLogin->nama ?? $administratorLogin->name ?? $administratorLogin->username ?? 'Administrator';
    $notifBelumDibaca = auth('administrator')->check() ? auth('administrator')->user()->unreadNotifications()->count() : 0;
@endphp

<header class="sticky top-0 z-20 flex h-16 items-center justify-between gap-3 border-b border-orange-100 bg-white/90 px-4 backdrop-blur sm:px-6">
    <div class="flex min-w-0 items-center gap-2">
        <button type="button" data-sidebar-toggle aria-controls="sidebar" aria-expanded="false" aria-label="Buka menu"
                class="-ml-1 rounded-lg p-2.5 text-gray-600 hover:bg-orange-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-500 lg:hidden">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
            </svg>
        </button>

        {{-- HP: nama panel; desktop: teks kecil --}}
        <p class="truncate text-sm font-semibold text-gray-900 lg:hidden">Putri Ayu Administrator</p>
        <p class="hidden text-sm text-gray-500 lg:block">Panel Administrator</p>
    </div>

    <div class="flex shrink-0 items-center gap-1 sm:gap-3">
        <a href="{{ route('administrator.notifikasi.index') }}" class="relative rounded-full p-2.5 text-gray-600 hover:bg-orange-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-500" aria-label="Notifikasi">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
            </svg>
            @if ($notifBelumDibaca > 0)
                <span class="absolute right-0 top-0 flex h-5 min-w-5 items-center justify-center rounded-full bg-orange-500 px-1 text-[10px] font-bold text-white">{{ $notifBelumDibaca }}</span>
            @endif
        </a>

        {{-- Profil: di HP berupa lingkaran inisial (sebelumnya kosong karena nama disembunyikan), di sm+ berupa nama --}}
        <a href="{{ route('administrator.profil.edit') }}" aria-label="Profil administrator"
           class="flex items-center rounded-full p-1 hover:bg-orange-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-500 sm:px-3 sm:py-2">
            <span class="flex size-9 items-center justify-center rounded-full bg-orange-500 text-sm font-bold text-white sm:hidden">{{ strtoupper(mb_substr($administratorNama, 0, 1)) }}</span>
            <span class="hidden max-w-[10rem] truncate text-sm font-medium text-gray-700 sm:block">{{ $administratorNama }}</span>
        </a>
    </div>
</header>