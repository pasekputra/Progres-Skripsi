@php
    $kontak = config('rental.kontak');
    $link   = 'inline-block py-1.5 transition hover:text-brand-dark';
@endphp

<footer class="border-t border-line bg-white pb-7 pt-10 sm:pt-14">
    <x-pelanggan.container>
        {{-- HP: 2 kolom · tablet: 2 kolom lebar · laptop: 4 kolom --}}
        <div class="grid grid-cols-2 gap-x-6 gap-y-8 lg:grid-cols-[1.5fr_1fr_1fr_1.3fr] lg:gap-10">

            <div class="col-span-2 lg:col-span-1">
                @include('pelanggan.partials.brand')
                <p class="mt-3.5 max-w-[340px] text-[13px] leading-relaxed text-muted">
                    Teman perjalanan terpercaya untuk menjelajahi Bali dengan aman, nyaman, dan tanpa ribet.
                </p>
            </div>

            <div>
                <h4 class="mb-3 text-sm font-semibold">Jelajahi</h4>
                <ul class="text-[13px] text-muted">
                    <li><a href="{{ route('beranda') }}" class="{{ $link }}">Beranda</a></li>
                    <li><a href="{{ route('pelanggan.motor') }}" class="{{ $link }}">Daftar Motor</a></li>
                    <li><a href="{{ route('tentang') }}" class="{{ $link }}">Tentang Kami</a></li>
                    <li><a href="{{ route('kontak') }}" class="{{ $link }}">Kontak</a></li>
                </ul>
            </div>

            <div>
                <h4 class="mb-3 text-sm font-semibold">Bantuan</h4>
                <ul class="text-[13px] text-muted">
                    <li><a href="{{ route('syarat') }}" class="{{ $link }}">Syarat &amp; Ketentuan</a></li>
                </ul>
            </div>

            <div class="col-span-2 lg:col-span-1">
                <h4 class="mb-3 text-sm font-semibold">Hubungi Kami</h4>
                <ul class="grid gap-x-6 text-[13px] text-muted sm:grid-cols-3 lg:grid-cols-1">
                    <li class="flex min-w-0 items-start gap-2.5 py-1.5">
                        <i data-lucide="map-pin" class="mt-0.5 size-[18px] shrink-0 text-brand-dark"></i>
                        <a href="{{ $kontak['maps'] }}" target="_blank" rel="noopener" class="min-w-0 break-words hover:text-brand-dark">{{ $kontak['alamat'] }}</a>
                    </li>
                    <li class="flex min-w-0 items-start gap-2.5 py-1.5">
                        <i data-lucide="phone" class="mt-0.5 size-[18px] shrink-0 text-brand-dark"></i>
                        <a href="tel:{{ $kontak['telepon'] }}" class="hover:text-brand-dark">{{ $kontak['telepon'] }}</a>
                    </li>
                    <li class="flex min-w-0 items-start gap-2.5 py-1.5">
                        <i data-lucide="mail" class="mt-0.5 size-[18px] shrink-0 text-brand-dark"></i>
                        <a href="mailto:{{ $kontak['email'] }}" class="min-w-0 break-all hover:text-brand-dark">{{ $kontak['email'] }}</a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-8 border-t border-line pt-5 text-center text-xs leading-relaxed text-muted">
            &copy; {{ date('Y') }} {{ config('rental.nama') }}. Dibuat dengan hangat di Bali.
        </div>
    </x-pelanggan.container>
</footer>