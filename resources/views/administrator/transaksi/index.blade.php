
@extends('layouts.administrator_layout')

@section('title', 'Transaksi')

@section('content')
    <div class="space-y-6">

        {{-- Header halaman --}}
        <x-administrator.page-header
            title="Transaksi"
            subtitle="Kelola dan pantau seluruh transaksi penyewaan motor."
        />

        {{-- Notifikasi berhasil / gagal --}}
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

        {{-- Ringkasan transaksi --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Total transaksi --}}
            <div class="rounded-2xl border border-orange-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Total Transaksi
                        </p>
                        <h3 class="mt-2 text-2xl font-bold text-slate-800">
                            {{ number_format($ringkasan['total']) }}
                        </h3>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-100 text-orange-600">
                     <i data-lucide="receipt" class="text-xl"></i>
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-400">
                    Seluruh transaksi penyewaan
                </p>
            </div>

            {{-- Pending --}}
            <div class="rounded-2xl border border-orange-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Menunggu Pembayaran
                        </p>
                        <h3 class="mt-2 text-2xl font-bold text-amber-600">
                            {{ number_format($ringkasan['pending']) }}
                        </h3>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-100 text-amber-600">
                        <i data-lucide="clock" class="text-xl"></i>
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-400">
                    Transaksi belum dibayar
                </p>
            </div>

            {{-- Berhasil --}}
            <div class="rounded-2xl border border-orange-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Pembayaran Berhasil
                        </p>
                        <h3 class="mt-2 text-2xl font-bold text-green-600">
                            {{ number_format($ringkasan['success']) }}
                        </h3>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-100 text-green-600">
                        <i data-lucide="circle-check" class="text-xl"></i>
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-400">
                    Motor sedang dalam masa sewa
                </p>
            </div>

            {{-- Selesai --}}
            <div class="rounded-2xl border border-orange-100 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Transaksi Selesai
                        </p>
                        <h3 class="mt-2 text-2xl font-bold text-blue-600">
                            {{ number_format($ringkasan['selesai']) }}
                        </h3>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                        <i data-lucide="badge-check" class="text-xl"></i>
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-400">
                    Motor telah dikembalikan
                </p>
            </div>

        </div>

        {{-- Daftar transaksi --}}
        <div class="overflow-hidden rounded-2xl border border-orange-100 bg-white shadow-sm">

            {{-- Judul dan deskripsi --}}
            <div class="border-b border-slate-100 px-5 py-5 sm:px-6">
                <h3 class="text-lg font-bold text-slate-800">
                    Daftar Transaksi
                </h3>
                <p class="mt-1 text-sm text-slate-500">
                    Informasi seluruh aktivitas penyewaan pelanggan.
                </p>
            </div>

            {{-- Pencarian dan filter --}}
            <form action="{{ route('administrator.transaksi.index') }}"
                method="GET"
                class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:px-6">

                {{-- Pencarian --}}
                <div class="relative flex-1">
                <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input
                        type="text"
                        name="q"
                        value="{{ $cari }}"
                        placeholder="Cari ID, pelanggan, nama motor, atau plat nomor..."
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-orange-400 focus:bg-white focus:ring-2 focus:ring-orange-100"
                    >
                </div>

                {{-- Filter status --}}
                <div class="sm:w-52">
                    <select
                        name="status"
                        class="w-full rounded-xl border cursor-pointer  border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-orange-400 focus:bg-white focus:ring-2 focus:ring-orange-100">

                        <option value="">Semua Status</option>
                        <option value="pending" @selected($status === 'pending')>
                            Menunggu Pembayaran
                        </option>
                        <option value="success" @selected($status === 'success')>
                            Berhasil
                        </option>
                        <option value="failed" @selected($status === 'failed')>
                            Gagal
                        </option>
                        <option value="expired" @selected($status === 'expired')>
                            Kedaluwarsa
                        </option>
                        <option value="selesai" @selected($status === 'selesai')>
                            Selesai
                        </option>
                    </select>
                </div>

                {{-- Tombol filter --}}
                <button
                    type="s
                    ubmit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl cursor-pointer bg-orange-500 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-orange-600">
                  <i data-lucide="filter"></i>
                    Filter
                </button>

                {{-- Reset --}}
                @if ($cari !== '' || $status !== '')
                    <a href="{{ route('administrator.transaksi.index') }}"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                        Reset
                    </a>
                @endif

            </form>

            {{-- Tabel --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[950px] text-left text-sm">

                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-4 font-semibold">ID Transaksi</th>
                            <th class="px-6 py-4 font-semibold">Pelanggan</th>
                            <th class="px-6 py-4 font-semibold">Motor</th>
                            <th class="px-6 py-4 font-semibold">Periode Sewa</th>
                            <th class="px-6 py-4 font-semibold">Total Biaya</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                            <th class="px-6 py-4 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse ($transaksi as $item)
                            <tr class="transition hover:bg-orange-50/40">

                                {{-- ID --}}
                                <td class="whitespace-nowrap px-6 py-4">
                                    <span class="font-normal text-slate-800">
                                        TRX-{{ str_pad($item->id, 5, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <p class="mt-1 text-xs text-slate-400">
                                        {{ $item->created_at->format('d/m/Y H:i') }}
                                    </p>
                                </td>

                                {{-- Pelanggan --}}
                                <td class="px-6 py-4">
                                    <p class="font-normal text-slate-800">
                                        {{ $item->pelanggan?->nama ?? 'Pelanggan tidak tersedia' }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-400">
                                        {{ $item->pelanggan?->email ?? '-' }}
                                    </p>
                                </td>

                                {{-- Motor --}}
                                <td class="px-6 py-4">
                                    <p class="font-normal text-slate-800">
                                        {{ $item->nama_motor }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-400">
                                        {{ $item->motor?->plat_nomor ?? '-' }}
                                    </p>
                                </td>

                                {{-- Periode --}}
                                <td class="whitespace-nowrap px-6 py-4">
                                    <p class="text-slate-700">
                                        {{ $item->tanggal_mulai->format('d/m/Y') }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-400">
                                        s/d {{ $item->tanggal_selesai->format('d/m/Y') }}
                                    </p>
                                    <p class="mt-1 text-xs font-normal text-orange-600">
                                        {{ $item->total_hari }} hari
                                    </p>
                                </td>

                                {{-- Biaya --}}
                                <td class="whitespace-nowrap px-6 py-4 font-normal text-slate-800">
                                    Rp{{ number_format((float) $item->jumlah, 0, ',', '.') }}
                                </td>

                                {{-- Status --}}
                                <td class="whitespace-nowrap px-6 py-4">
                                    @php
                                        $statusTampilan = [
                                            'pending' => [
                                                'label' => 'Menunggu',
                                                'class' => 'bg-amber-100 text-amber-700',
                                            ],
                                            'success' => [
                                                'label' => 'Berhasil',
                                                'class' => 'bg-green-100 text-green-700',
                                            ],
                                            'failed' => [
                                                'label' => 'Gagal',
                                                'class' => 'bg-red-100 text-red-700',
                                            ],
                                            'expired' => [
                                                'label' => 'Kedaluwarsa',
                                                'class' => 'bg-slate-100 text-slate-600',
                                            ],
                                            'selesai' => [
                                                'label' => 'Selesai',
                                                'class' => 'bg-blue-100 text-blue-700',
                                            ],
                                        ];

                                        $tampilan = $statusTampilan[$item->status] ?? [
                                            'label' => ucfirst($item->status),
                                            'class' => 'bg-slate-100 text-slate-600',
                                        ];
                                    @endphp

                                    <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $tampilan['class'] }}">
                                        {{ $tampilan['label'] }}
                                    </span>
                                </td>

                                {{-- Aksi --}}
                                <td class="whitespace-nowrap px-6 py-4 text-center">
                                    <a href="{{ route('administrator.transaksi.show', $item->id) }}"
                                        class="inline-flex items-center gap-2 rounded-lg border border-orange-200 bg-orange-50 px-3 py-2 text-xs font-semibold text-orange-600 transition hover:bg-orange-500 hover:text-white">
                                      <i data-lucide="eye"></i>
                                        Detail
                                    </a>
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-16 text-center">
                                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-orange-50 text-orange-400">
                                        <i data-lucide="receipt" class="text-2xl"></i>
                                    </div>

                                    <h4 class="mt-4 font-bold text-slate-700">
                                        Transaksi tidak ditemukan
                                    </h4>

                                    <p class="mt-1 text-sm text-slate-400">
                                        Belum ada data transaksi yang sesuai dengan pencarian.
                                    </p>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if ($transaksi->hasPages())
                <div class="border-t border-slate-100 px-5 py-4 sm:px-6">
                    {{ $transaksi->links() }}
                </div>
            @endif

        </div>
    </div>
@endsection
