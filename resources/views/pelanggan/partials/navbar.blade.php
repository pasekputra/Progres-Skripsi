@php
    // Menu navbar. 'aktif' = pola nama route agar menu ikut menyala di halaman turunannya.
    $menu = [
        ['label' => 'Beranda', 'route' => 'beranda',    'aktif' => 'beranda'],
        ['label' => 'Motor',   'route' => 'pelanggan.motor', 'aktif' => 'pelanggan.motor*'],
        ['label' => 'Tentang', 'route' => 'tentang',    'aktif' => 'tentang'],
        ['label' => 'Kontak',  'route' => 'kontak',     'aktif' => 'kontak'],
    ];
@endphp

<header class="sticky top-0 z-50 border-b border-line bg-white">
    <x-pelanggan.container class="grid h-16 grid-cols-[auto_1fr] items-center sm:h-20 lg:grid-cols-[1fr_auto_1fr]">

        {{-- Logo --}}
        @include('pelanggan.partials.brand')

        {{-- Menu tengah (desktop) --}}
        <nav class="hidden gap-9 lg:flex" aria-label="Menu utama">
            @foreach ($menu as $item)
                @php $aktif = request()->routeIs($item['aktif']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="relative py-1.5 text-[15px] font-semibold transition hover:text-brand-dark {{ $aktif ? 'text-brand after:absolute after:inset-x-0 after:-bottom-1.5 after:h-0.5 after:rounded-sm after:bg-brand' : 'text-ink' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        {{-- Aksi kanan --}}
        <div class="flex items-center justify-end gap-3 sm:gap-3.5">
            @auth
                @php
                    $nama       = Auth::user()->nama;
                    $kata       = collect(explode(' ', trim($nama)))->filter();
                    $inisial    = $kata->take(2)->map(fn ($k) => mb_strtoupper(mb_substr($k, 0, 1)))->implode('');
                    $namaDepan  = $kata->take(2)->implode(' ');
                    $notifCount = Auth::user()->unreadNotifications()->count();
                @endphp

                {{-- Notifikasi --}}
                <a href="{{ route('pelanggan.notifikasi') }}" aria-label="Notifikasi"
                   class="relative inline-flex size-[42px] items-center justify-center rounded-full border border-line bg-white text-brand-dark transition hover:border-brand">
                    <i data-lucide="bell" class="size-[18px]"></i>
                    @if ($notifCount > 0)
                        <span class="absolute -right-[3px] -top-[3px] flex h-[18px] min-w-[18px] items-center justify-center rounded-full bg-brand px-1 text-[10px] font-bold text-ink">{{ $notifCount }}</span>
                    @endif
                </a>

                {{-- Profil (semua tautan akun ada di dropdown ini, juga di mobile) --}}
                <div class="relative" id="userMenuWrap">
                    <button type="button" id="userMenuBtn" aria-expanded="false" aria-haspopup="true"
                            class="flex items-center gap-2.5 rounded-full  text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-brand">
                        <span class="flex size-10 items-center justify-center rounded-full bg-peach text-[13px] font-bold text-brand-dark">{{ $inisial }}</span>
                        <span class="hidden flex-col text-left leading-tight lg:flex">
                            <small class="text-[11px] text-muted">Halo,</small>
                            <strong class="text-[13px] font-semibold">{{ $namaDepan }}</strong>
                        </span>
                        <i data-lucide="chevron-down" class="size-[18px] cursor-pointer"></i>
                    </button>

                    <div id="userMenu"
                         class="absolute right-0 top-[calc(100%+12px)] hidden w-[240px] max-w-[calc(100vw-2rem)] cursor-pointer rounded-[14px] border border-line bg-white p-2 shadow-card">

                        {{-- Identitas: di HP nama tidak tampil di header, jadi ditampilkan di sini --}}
                        <div class="mb-1.5 border-b border-line px-3 pb-3 pt-2 lg:hidden">
                            <p class="truncate text-sm font-semibold">{{ $nama }}</p>
                            <p class="truncate text-xs text-muted">{{ Auth::user()->email }}</p>
                        </div>

                        <a href="{{ route('sewa.riwayat') }}" class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-semibold hover:bg-cream">
                            <i data-lucide="receipt" class="size-4 text-brand-dark"></i> Riwayat Pembayaran
                        </a>
                        <a href="{{ route('pelanggan.profil.edit') }}" class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-semibold hover:bg-cream">
                            <i data-lucide="user" class="size-4 text-brand-dark"></i> Edit Profil
                        </a>
                        <a href="{{ route('pelanggan.profil.edit') }}#ubah-password" class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-semibold hover:bg-cream">
                            <i data-lucide="lock" class="size-4 text-brand-dark"></i> Ubah Password
                        </a>

                        <form method="POST" action="{{ route('pelanggan.auth.logout') }}" class="mt-1.5 border-t border-line pt-1.5">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-3 text-left text-sm font-semibold text-red-600 hover:bg-red-50">
                                <i data-lucide="log-out" class="size-4 cursor-pointer"></i> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            @else
                {{-- Tamu: tombol hanya tampil di desktop (>= lg), di mobile lewat menu burger.
                     Disembunyikan lewat div pembungkus, bukan lewat class di tombol, karena class
                     bawaan x-pelanggan.button (inline-flex) bisa menimpa "hidden". --}}
                <div class="hidden items-center gap-3.5 lg:flex">
                    <x-pelanggan.button :href="route('pelanggan.auth.login')" variant="outline" size="sm">Login</x-pelanggan.button>
                    <x-pelanggan.button :href="route('pelanggan.auth.register')" size="sm">Registrasi</x-pelanggan.button>
                </div>
            @endauth

            <button type="button" id="burgerBtn" aria-label="Buka menu" aria-expanded="false"
                    class="inline-flex size-[42px] items-center justify-center rounded-[10px] border border-line bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-brand lg:hidden">
                <i data-lucide="menu" class="size-[18px]"></i>
            </button>
        </div>
    </x-pelanggan.container>

    {{-- Menu mobile: hanya menu halaman. Login/Registrasi hanya untuk tamu. --}}
    {{-- absolute + top-full: panel menimpa halaman (tidak mendorong konten ke bawah) --}}
    <nav id="mobileNav" aria-label="Menu mobile"
         class="absolute inset-x-0 top-full hidden max-h-[calc(100dvh-4rem)] overflow-y-auto border-b border-t border-line bg-white px-4 pb-5 pt-2 shadow-[0_16px_32px_rgba(194,87,12,.12)] sm:px-6 lg:hidden">
        @foreach ($menu as $item)
            @php $aktif = request()->routeIs($item['aktif']); @endphp
            <a href="{{ route($item['route']) }}"
               class="block border-b border-line py-3 font-semibold {{ $aktif ? 'text-brand' : '' }}">
                {{ $item['label'] }}
            </a>
        @endforeach

        @guest
            <div class="mt-4 flex gap-2.5">
                <x-pelanggan.button :href="route('pelanggan.auth.login')" variant="outline" class="flex-1">Login</x-pelanggan.button>
                <x-pelanggan.button :href="route('pelanggan.auth.register')" class="flex-1">Registrasi</x-pelanggan.button>
            </div>
        @endguest
    </nav>
</header>