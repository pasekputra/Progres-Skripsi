@php
    // Nama ikon Lucide disimpan sebagai string agar menu mudah ditambah.
    $menu = [
        ['label' => 'Dashboard',  'route' => 'administrator.dashboard',        'match' => 'administrator.dashboard',    'icon' => 'house'],
        ['label' => 'Kategori',   'route' => 'administrator.kategori.index',   'match' => 'administrator.kategori.*',   'icon' => 'tag'],
        ['label' => 'Motor',      'route' => 'administrator.motor.index',      'match' => 'administrator.motor.*',      'icon' => 'bike'],
        ['label' => 'Transaksi',  'route' => 'administrator.transaksi.index',  'match' => 'administrator.transaksi.*',  'icon' => 'receipt'],
        ['label' => 'Pelanggan',  'route' => 'administrator.pelanggan.index',  'match' => 'administrator.pelanggan.*',  'icon' => 'users'],
        ['label' => 'Laporan',    'route' => 'administrator.laporan.index',    'match' => 'administrator.laporan.*',    'icon' => 'chart-column'],
        ['label' => 'Notifikasi', 'route' => 'administrator.notifikasi.index', 'match' => 'administrator.notifikasi.*', 'icon' => 'bell'],
        ['label' => 'Logout',     'route' => 'administrator.logout',           'match' => 'administrator.logout',       'icon' => 'log-out'],
    ];

    // Menu profil (di bawah), memakai gaya & ukuran ikon yang sama dengan menu lain.
    $profil = [
        'label' => 'Profil & Kata Sandi',
        'route' => 'administrator.profil.edit',
        'match' => 'administrator.profil.*',
        'icon'  => 'circle-user',
    ];
@endphp

{{-- HP: panel geser dari kiri (overlay ditangani administrator_layout). Desktop (lg): menempel di kiri & tetap terlihat saat halaman di-scroll. --}}
<aside id="sidebar"
       class="fixed inset-y-0 left-0 z-40 flex w-64 max-w-[85vw] -translate-x-full transform flex-col border-r border-orange-100 bg-white shadow-xl transition-transform duration-200 lg:sticky lg:top-0 lg:h-dvh lg:max-w-none lg:shrink-0 lg:translate-x-0 lg:shadow-none">

    <div class="flex h-16 shrink-0 items-center justify-between gap-2 border-b border-orange-100 px-5">
        <div class="leading-tight">
            <p class="text-sm font-bold text-gray-900">Putri Ayu</p>
            <p class="text-xs text-orange-600">Rent Bike Administrator</p>
        </div>

        {{-- Tombol tutup (hanya di HP) --}}
        <button type="button" data-sidebar-toggle aria-label="Tutup menu"
                class="-mr-2 rounded-lg p-2 text-gray-500 hover:bg-orange-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-500 lg:hidden">
            <i data-lucide="x" class="h-6 w-6"></i>
        </button>
    </div>

    <nav class="flex-1 space-y-1 overflow-y-auto p-3" aria-label="Menu administrator">
        @foreach ($menu as $item)
            @php
                $active   = request()->routeIs($item['match']);
                $isLogout = $item['label'] === 'Logout';
            @endphp

            <a href="{{ route($item['route']) }}"
               class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-semibold transition lg:py-2.5
                      {{ $isLogout
                            ? 'mt-3 bg-red-500 text-white shadow-sm hover:bg-red-600'
                            : ($active ? 'bg-orange-500 text-white shadow-sm' : 'text-gray-600 hover:bg-orange-50 hover:text-orange-600') }}">
                <i data-lucide="{{ $item['icon'] }}" class="h-5 w-5 shrink-0"></i>
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>

    <div class="shrink-0 border-t border-orange-100 p-3">
        @php $profilActive = request()->routeIs($profil['match']); @endphp
        <a href="{{ route($profil['route']) }}"
           class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-semibold transition lg:py-2.5
                  {{ $profilActive ? 'bg-orange-500 text-white shadow-sm' : 'text-gray-600 hover:bg-orange-50 hover:text-orange-600' }}">
            <i data-lucide="{{ $profil['icon'] }}" class="h-5 w-5 shrink-0"></i>
            {{ $profil['label'] }}
        </a>
    </div>
</aside>

