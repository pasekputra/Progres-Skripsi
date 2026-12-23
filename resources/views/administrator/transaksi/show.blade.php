
@extends('layouts.administrator_layout')

@section('title', 'Detail Transaksi')

@section('content')
    @php
        $statusTampilan = [
            'pending' => [
                'label' => 'Menunggu Pembayaran',
                'class' => 'bg-amber-100 text-amber-700',
                'icon' => 'clock',
            ],
            'success' => [
                'label' => 'Pembayaran Berhasil',
                'class' => 'bg-green-100 text-green-700',
                'icon' => 'circle-check',
            ],
            'failed' => [
                'label' => 'Pembayaran Gagal',
                'class' => 'bg-red-100 text-red-700',
                'icon' => 'circle-x',
            ],
            'expired' => [
                'label' => 'Invoice Kedaluwarsa',
                'class' => 'bg-slate-100 text-slate-600',
                'icon' => 'hourglass',
            ],
            'selesai' => [
                'label' => 'Penyewaan Selesai',
                'class' => 'bg-blue-100 text-blue-700',
                'icon' => 'badge-check',
            ],
        ];

        $status = $statusTampilan[$transaksi->status] ?? [
            'label' => ucfirst($transaksi->status),
            'class' => 'bg-slate-100 text-slate-600',
            'icon' => 'info',
        ];

        $sudahDikembalikan = !is_null($transaksi->dikembalikan_pada);
    @endphp

    <div class="space-y-6">

        {{-- Header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <x-administrator.page-header
                title="Detail Transaksi"
                subtitle="Informasi lengkap pembayaran dan penyewaan motor."
            />

            <a href="{{ route('administrator.transaksi.index') }}"
                class="inline-flex items-center justify-center gap-2 self-start rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 shadow-sm transition hover:border-orange-200 hover:bg-orange-50 hover:text-orange-600 sm:self-center">
                <i data-lucide="arrow-left"></i>
                Kembali
            </a>

        </div>

        {{-- Notifikasi --}}
        @if (session('sukses'))
            <div class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                <i data-lucide="circle-check"></i>
                {{ session('sukses') }}
            </div>
        @endif

        @if (session('gagal'))
            <div class="flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <i data-lucide="circle-alert"></i>
                {{ session('gagal') }}
            </div>
        @endif

        {{-- Informasi utama transaksi --}}
        <div class="overflow-hidden rounded-2xl border border-orange-100 bg-white shadow-sm">

            <div class="flex flex-col gap-4 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">

                <div>
                    <p class="text-sm text-slate-500">
                        ID Transaksi
                    </p>

                    <h2 class="mt-1 text-xl font-bold text-slate-800">
                        TRX-{{ str_pad($transaksi->id, 5, '0', STR_PAD_LEFT) }}
                    </h2>

                    <p class="mt-1 text-xs text-slate-400">
                        Dibuat pada
                        {{ $transaksi->created_at->format('d F Y, H:i') }}
                    </p>
                </div>

                <span class="inline-flex w-fit items-center gap-2 rounded-full px-4 py-2 text-xs font-semibold {{ $status['class'] }}">
                    <i data-lucide="{{ $status['icon'] }}"></i>
                    {{ $status['label'] }}
                </span>

            </div>

            <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-3 sm:px-6">

                <div>
                    <p class="text-sm text-slate-500">Total Pembayaran</p>
                    <h3 class="mt-2 text-xl font-bold text-orange-600">
                        Rp{{ number_format((float) $transaksi->jumlah, 0, ',', '.') }}
                    </h3>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Durasi Penyewaan</p>
                    <h3 class="mt-2 text-xl font-bold text-slate-800">
                        {{ $transaksi->total_hari }} Hari
                    </h3>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Metode Pembayaran</p>
                    <h3 class="mt-2 text-base font-bold text-slate-800">
                        {{ $transaksi->metode_label ?: 'Belum tersedia' }}
                    </h3>
                </div>

            </div>
        </div>

        {{-- Informasi pelanggan dan motor --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

            {{-- Data pelanggan --}}
            <div class="rounded-2xl border border-orange-100 bg-white p-5 shadow-sm sm:p-6">

                <div class="mb-5 flex items-center gap-3 border-b border-slate-100 pb-4">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-100 text-orange-600">
                        <i data-lucide="user" class="text-lg"></i>
                    </div>

                    <div>
                        <h3 class="font-bold text-slate-800">
                            Informasi Pelanggan
                        </h3>
                        <p class="text-xs text-slate-400">
                            Data pelanggan penyewa motor
                        </p>
                    </div>
                </div>

                <div class="space-y-4">

                    <div>
                        <p class="text-xs text-slate-400">Nama Pelanggan</p>
                        <p class="mt-1 font-semibold text-slate-800">
                            {{ $transaksi->pelanggan?->nama ?? 'Data tidak tersedia' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">Email</p>
                        <p class="mt-1 break-all font-medium text-slate-700">
                            {{ $transaksi->pelanggan?->email ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">Nomor WhatsApp</p>
                        <p class="mt-1 font-medium text-slate-700">
                            {{ $transaksi->pelanggan?->whatsapp ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">Alamat</p>
                        <p class="mt-1 text-sm leading-relaxed text-slate-700">
                            {{ $transaksi->pelanggan?->alamat ?? '-' }}
                        </p>
                    </div>

                </div>
            </div>

            {{-- Data motor --}}
            <div class="rounded-2xl border border-orange-100 bg-white p-5 shadow-sm sm:p-6">

                <div class="mb-5 flex items-center gap-3 border-b border-slate-100 pb-4">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-100 text-orange-600">
                        <i data-lucide="bike" class="text-lg"></i>
                    </div>

                    <div>
                        <h3 class="font-bold text-slate-800">
                            Informasi Motor
                        </h3>
                        <p class="text-xs text-slate-400">
                            Data kendaraan yang disewa
                        </p>
                    </div>
                </div>

                <div class="space-y-4">

                    <div>
                        <p class="text-xs text-slate-400">Nama Motor</p>
                        <p class="mt-1 font-semibold text-slate-800">
                            {{ $transaksi->nama_motor }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">Plat Nomor</p>
                        <p class="mt-1 font-medium text-slate-700">
                            {{ $transaksi->motor?->plat_nomor ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">Merek</p>
                        <p class="mt-1 font-medium text-slate-700">
                            {{ $transaksi->motor?->merk ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">Tahun Produksi</p>
                        <p class="mt-1 font-medium text-slate-700">
                            {{ $transaksi->motor?->tahun_produksi ?? '-' }}
                        </p>
                    </div>

                </div>
            </div>

        </div>

        {{-- Informasi masa sewa --}}
        <div class="rounded-2xl border border-orange-100 bg-white p-5 shadow-sm sm:p-6">

            <div class="mb-5 flex items-center gap-3 border-b border-slate-100 pb-4">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-100 text-orange-600">
                    <i data-lucide="calendar-days" class="text-lg"></i>
                </div>

                <div>
                    <h3 class="font-bold text-slate-800">
                        Periode Penyewaan
                    </h3>
                    <p class="text-xs text-slate-400">
                        Informasi waktu penyewaan dan pengembalian
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">

                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs text-slate-500">Tanggal Mulai</p>
                    <p class="mt-2 font-bold text-slate-800">
                        {{ $transaksi->tanggal_mulai->format('d F Y') }}
                    </p>
                </div>

                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs text-slate-500">Tanggal Selesai</p>
                    <p class="mt-2 font-bold text-slate-800">
                        {{ $transaksi->tanggal_selesai->format('d F Y') }}
                    </p>
                </div>

                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs text-slate-500">Tanggal Pengembalian Aktual</p>
                    <p class="mt-2 font-bold {{ $sudahDikembalikan ? 'text-green-600' : 'text-slate-400' }}">
                        {{ $sudahDikembalikan
                            ? $transaksi->dikembalikan_pada->format('d F Y, H:i')
                            : 'Belum dikembalikan' }}
                    </p>
                </div>

            </div>
        </div>

        {{-- Informasi pembayaran --}}
        <div class="rounded-2xl border border-orange-100 bg-white p-5 shadow-sm sm:p-6">

            <div class="mb-5 flex items-center gap-3 border-b border-slate-100 pb-4">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-100 text-orange-600">
                    <i data-lucide="banknote" class="text-lg"></i>
                </div>

                <div>
                    <h3 class="font-bold text-slate-800">
                        Informasi Pembayaran
                    </h3>
                    <p class="text-xs text-slate-400">
                        Informasi invoice dan pembayaran Xendit
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                <div>
                    <p class="text-xs text-slate-400">ID Invoice Xendit</p>
                    <p class="mt-1 break-all font-medium text-slate-700">
                        {{ $transaksi->id_xendit ?: '-' }}
                    </p>
                </div>
                <div>
                  <p class="text-sm text-muted">Nomor Invoice</p>
                    <p class="text-lg">INV-{{ str_pad($transaksi->id, 6, '0', STR_PAD_LEFT) }}</p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">Metode Pembayaran</p>
                    <p class="mt-1 font-medium text-slate-700">
                        {{ $transaksi->metode_label ?: '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">Total Pembayaran</p>
                    <p class="mt-1 font-bold text-orange-600">
                        Rp{{ number_format((float) $transaksi->jumlah, 0, ',', '.') }}
                    </p>
                </div>


            </div>

     

        </div>

        {{-- Aksi pengembalian --}}
        @if ($transaksi->status === 'success' && !$sudahDikembalikan)

            <div class="rounded-2xl border border-green-200 bg-green-50 p-5 sm:p-6">

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                    <div class="flex items-start gap-3">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-green-100 text-green-600">
                            <i data-lucide="bike" class="text-lg"></i>
                        </div>

                        <div>
                            <h3 class="font-bold text-green-800">
                                Konfirmasi Pengembalian Motor
                            </h3>
                            <p class="mt-1 text-sm leading-relaxed text-green-700">
                                Pastikan motor sudah diterima kembali sebelum mengonfirmasi pengembalian.
                            </p>
                        </div>
                    </div>

                    <form
                        action="{{ route('administrator.transaksi.kembalikan', $transaksi->id) }}"
                        method="POST"
                        onsubmit="return confirm('Apakah kamu yakin motor sudah dikembalikan?')">

                        @csrf

                        <button
                            type="submit"
                            class="inline-flex w-full items-center cursor-pointer justify-center gap-2 rounded-xl bg-green-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-green-700 sm:w-auto">
                            <i data-lucide="check"></i>
                            Tandai Dikembalikan
                        </button>

                    </form>

                </div>
            </div>

        @elseif ($transaksi->status === 'selesai' || $sudahDikembalikan)

            <div class="flex items-center gap-3 rounded-2xl border border-blue-200 bg-blue-50 p-5 text-blue-700">
                <i data-lucide="circle-check" class="text-xl"></i>
                <div>
                    <p class="font-bold">Motor Telah Dikembalikan</p>
                    <p class="mt-1 text-sm">
                        Pengembalian motor telah tercatat dalam sistem.
                    </p>
                </div>
            </div>

        @endif

    </div>
@endsection
