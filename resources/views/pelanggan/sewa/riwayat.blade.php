@extends('layouts.pelanggan_layout')

@section('title', 'Riwayat Pembayaran | ' . config('rental.nama'))

@section('content')
@php
    $placeholder = asset('images/placeholder-motor.svg');

    $status = [
        'pending' => ['Menunggu pembayaran', 'bg-yellow-100 text-yellow-700'],
        'success' => ['Dibayar',             'bg-leaf-tint text-leaf'],
        'selesai' => ['Selesai',             'bg-gray-100 text-gray-600'],
        'failed'  => ['Gagal',               'bg-red-100 text-red-700'],
        'expired' => ['Kedaluwarsa',         'bg-red-100 text-red-700'],
    ];

    $tab = [
        'semua'   => 'Semua',
        'disewa'  => 'Sedang disewa',
        'selesai' => 'Sudah dikembalikan',
        'belum'   => 'Belum dibayar',
    ];
@endphp

<div class="relative overflow-hidden bg-cream">
    <span class="pointer-events-none absolute -top-[70px] left-[8%] z-0 size-[130px] rounded-full border-[25px] border-peach"></span>

    <section class="relative z-[1] py-12 sm:py-16">
        <x-pelanggan.container>
            <div class="mx-auto max-w-4xl">

                <div class="mb-6">
                    <p class="mb-2 text-[11px] font-bold uppercase tracking-[.16em] text-brand-dark">Akun</p>
                    <h1 class="mb-1 text-[clamp(26px,3.5vw,36px)] font-normal leading-[1.2] tracking-[-.02em]">Riwayat pembayaran</h1>
                    <p class="text-sm text-muted">Pantau status pembayaran, masa sewa, dan pengembalian motormu.</p>
                </div>

                {{-- Filter --}}
                <div class="mb-6 flex flex-wrap gap-2.5">
                    @foreach ($tab as $kunci => $nama)
                        <a href="{{ route('sewa.riwayat', $kunci === 'semua' ? [] : ['tampil' => $kunci]) }}"
                           class="rounded-full border px-4 py-2 text-[13px] font-medium transition {{ $tampil === $kunci ? 'border-brand bg-brand text-ink' : 'border-line bg-white hover:border-brand' }}">
                            {{ $nama }}
                        </a>
                    @endforeach
                </div>

                @if (session('sukses'))
                    <div class="mb-5 rounded-xl border border-leaf-tint bg-leaf-tint px-4 py-3 text-sm text-leaf">{{ session('sukses') }}</div>
                @endif
                @if (session('gagal'))
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('gagal') }}</div>
                @endif

                @if ($payments->isEmpty())
                    <div class="rounded-[24px] border border-dashed border-[#F9DCC0] bg-white px-6 py-16 text-center">
                        <span class="mx-auto mb-4 flex size-14 items-center justify-center rounded-full bg-peach text-brand-dark">
                            <i data-lucide="receipt" class="size-6"></i>
                        </span>
                        <h2 class="mb-1 text-lg font-medium">{{ $tampil === 'semua' ? 'Belum ada transaksi' : 'Tidak ada data pada filter ini' }}</h2>
                        <p class="mb-6 text-sm text-muted">{{ $tampil === 'semua' ? 'Pilih motor dan mulai sewa pertamamu.' : 'Coba pilih filter lain.' }}</p>
                        @if ($tampil === 'semua')
                            <x-pelanggan.button :href="route('pelanggan.motor')">Lihat Motor</x-pelanggan.button>
                        @else
                            <x-pelanggan.button :href="route('sewa.riwayat')">Lihat Semua</x-pelanggan.button>
                        @endif
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach ($payments as $p)
                            @php
                                [$labelStatus, $warna] = $status[$p->status] ?? [ucfirst($p->status), 'bg-gray-100 text-gray-600'];
                                $bisaBayar = $p->status === 'pending'
                                    && $p->invoice_url
                                    && $p->created_at->gt(now()->subHour());
                                $gambar = $p->motor && $p->motor->gambar ? asset('storage/' . $p->motor->gambar) : $placeholder;

                                // Status sewa & pengembalian
                                $infoSewa = null; // [teks, kelas warna]
                                if ($p->status === 'success') {
                                    $sisa = (int) today()->diffInDays($p->tanggal_selesai->copy()->startOfDay(), false);
                                    if ($sisa < 0) {
                                        $infoSewa = ['Terlambat ' . abs($sisa) . ' hari dari batas sewa. Segera kembalikan motor atau hubungi kami.', 'bg-red-50 text-red-700 border-red-200'];
                                    } elseif ($sisa === 0) {
                                        $infoSewa = ['Masa sewa berakhir hari ini. Mohon kembalikan motor hari ini.', 'bg-yellow-50 text-yellow-700 border-yellow-200'];
                                    } elseif ($sisa === 1) {
                                        $infoSewa = ['Masa sewa berakhir besok.', 'bg-yellow-50 text-yellow-700 border-yellow-200'];
                                    } else {
                                        $infoSewa = ['Sedang disewa. Sisa ' . $sisa . ' hari (sampai ' . $p->tanggal_selesai->format('d/m/Y') . ').', 'bg-peach-soft text-brand-dark border-[#F9DCC0]'];
                                    }
                                } elseif ($p->status === 'selesai') {
                                    $waktuKembali = $p->dikembalikan_pada ?? $p->updated_at;
                                    $telat = (int) $p->tanggal_selesai->copy()->startOfDay()->diffInDays($waktuKembali->copy()->startOfDay(), false);
                                    $teks  = 'Dikembalikan pada ' . $waktuKembali->format('d/m/Y H:i');
                                    $teks .= $telat > 0 ? ' (terlambat ' . $telat . ' hari)' : ' (tepat waktu)';
                                    $infoSewa = [$teks, $telat > 0 ? 'bg-red-50 text-red-700 border-red-200' : 'bg-leaf-tint text-leaf border-leaf-tint'];
                                }
                            @endphp

                            <article class="rounded-[20px] border border-line bg-white p-5 shadow-card">
                                <div class="flex flex-col gap-4 sm:flex-row sm:items-center">

                                    <img src="{{ $gambar }}" alt="{{ $p->nama_motor }}"
                                         class="h-24 w-full rounded-xl bg-[#F3E6D8] object-cover sm:h-20 sm:w-28"
                                         onerror="this.onerror=null;this.src='{{ $placeholder }}'">

                                    <div class="min-w-0 flex-1">
                                        <div class="mb-1 flex flex-wrap items-center gap-2">
                                            <span class="text-xs font-semibold text-muted">#INV-{{ str_pad($p->id, 6, '0', STR_PAD_LEFT) }}</span>
                                            <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $warna }}">{{ $labelStatus }}</span>
                                        </div>
                                        <h2 class="truncate text-base font-medium">{{ $p->nama_motor }}</h2>
                                        <p class="mt-0.5 text-sm text-muted">
                                            {{ $p->tanggal_mulai->format('d/m/Y') }} – {{ $p->tanggal_selesai->format('d/m/Y') }}
                                            ({{ $p->total_hari }} hari)
                                        </p>
                                        @if (in_array($p->status, ['success', 'selesai']))
                                            @if ($p->metode_label)
                                                <p class="mt-0.5 text-xs text-muted">Metode: {{ $p->metode_label }}</p>
                                            @endif
                                            @if ($p->motor?->plat_nomor)
                                                <p class="mt-0.5 text-xs text-muted">Plat nomor: <span class="font-semibold text-ink">{{ $p->motor->plat_nomor }}</span></p>
                                            @endif
                                        @endif
                                    </div>

                                    <div class="sm:text-right">
                                    
                                            <p class="text-[11px] font-bold uppercase tracking-[.12em] text-brand-dark">Total</p>
                                              <p class="text-lg font-bold text-brand-dark">Rp {{ number_format($p->jumlah, 0, ',', '.') }}</p>

                                                                {{-- tambahan: tombol invoice --}}
                                                                @if (in_array($p->status, ['success', 'selesai']))
                                                                    <a href="{{ route('sewa.invoice', $p) }}"
                                                                    class="mt-2 inline-block text-sm font-semibold text-brand-dark hover:underline">
                                                                        Lihat Invoice
                                                                    </a>
                                                                @endif
                                                                

                                        @if ($bisaBayar)
                                            <a href="{{ $p->invoice_url }}"
                                               class="mt-2 inline-flex items-center justify-center rounded-xl bg-brand px-4 py-2 text-sm font-semibold text-ink transition hover:bg-brand-hover">
                                                Bayar sekarang
                                            </a>
                                        @elseif ($p->status === 'pending')
                                            <p class="mt-2 text-xs text-muted">Waktu pembayaran habis.</p>
                                        @endif

                                        
                                        
                                    </div>
                                </div>

                                {{-- Status sewa & pengembalian --}}
                                @if ($infoSewa)
                                    <div class="mt-4 flex items-start gap-2.5 rounded-xl border px-4 py-3 text-sm {{ $infoSewa[1] }}">
                                        <i data-lucide="{{ $p->status === 'selesai' ? 'check' : 'clock' }}" class="mt-0.5 size-4 shrink-0"></i>
                                        <p>{{ $infoSewa[0] }}</p>
                                    </div>
                                @endif
                            </article>
                        @endforeach
                    </div>

                    <div class="mt-10">
                        {{ $payments->links('pelanggan.pagination.pelanggan') }}
                    </div>
                @endif
            </div>
        </x-pelanggan.container>
    </section>
</div>
@endsection