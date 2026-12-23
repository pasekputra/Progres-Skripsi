@extends('layouts.administrator_layout')

@section('title', 'Laporan')

@section('content')
    @php
        $input = 'w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-orange-500 focus:ring-2 focus:ring-orange-500';
        $pilihan = [
            'berbayar' => 'Dibayar & selesai',
            'semua'    => 'Semua status',
            'success'  => 'Dibayar (sedang disewa)',
            'selesai'  => 'Selesai (dikembalikan)',
            'pending'  => 'Menunggu',
            'failed'   => 'Gagal',
            'expired'  => 'Kedaluwarsa',
        ];
    @endphp

    <x-administrator.page-header title="Laporan" subtitle="Ringkasan transaksi penyewaan per periode." />

    {{-- Filter. HP: 1 kolom · sm: tanggal berdampingan, status & tombol di baris sendiri · lg: satu baris --}}
    <form method="GET" class="mb-6 grid gap-3 rounded-xl border border-orange-100 bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-5">
        <div>
            <label for="dari" class="mb-1 block text-xs font-semibold text-gray-500">Dari tanggal</label>
            <input id="dari" type="date" name="dari" value="{{ $dari }}" class="{{ $input }}">
        </div>
        <div>
            <label for="sampai" class="mb-1 block text-xs font-semibold text-gray-500">Sampai tanggal</label>
            <input id="sampai" type="date" name="sampai" value="{{ $sampai }}" class="{{ $input }}">
        </div>
        <div class="sm:col-span-2 lg:col-span-1">
            <label for="status" class="mb-1 block text-xs font-semibold text-gray-500">Status</label>
            <select id="status" name="status" class="{{ $input }}">
                @foreach ($pilihan as $nilai => $nama)
                    <option value="{{ $nilai }}" @selected($status === $nilai)>{{ $nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-2 gap-3 sm:col-span-2 lg:col-span-2 lg:self-end">
            <button type="submit" class="w-full rounded-lg bg-gray-800 px-4 py-2.5 text-sm cursor-pointer font-semibold text-white hover:bg-gray-900">Terapkan</button>
            <a href="{{ route('administrator.laporan.unduh', ['dari' => $dari, 'sampai' => $sampai, 'status' => $status]) }}"
               class="w-full rounded-lg bg-orange-500 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-orange-600">Unduh Excel</a>
        </div>
    </form>

    @if ($errors->any())
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-3 text-sm font-medium text-red-700">{{ $errors->first() }}</div>
    @endif

    {{-- Ringkasan --}}
    <div class="mb-6 grid gap-3 sm:grid-cols-2 sm:gap-4 xl:grid-cols-4">
        <x-administrator.stat-card label="Total Transaksi" :value="$ringkasan['transaksi']" hint="Semua status pada periode" />
        <x-administrator.stat-card label="Pendapatan" :value="'Rp ' . number_format($ringkasan['pendapatan'], 0, ',', '.')" hint="Dibayar + selesai" />
        <x-administrator.stat-card label="Sedang Disewa" :value="$ringkasan['disewa']" hint="Dibayar, belum dikembalikan" />
        <x-administrator.stat-card label="Sudah Dikembalikan" :value="$ringkasan['selesai']" :hint="$ringkasan['terlambat'] . ' terlambat'" />
    </div>

    {{-- Tabel --}}
    @if ($transaksi->isEmpty())
        <x-administrator.empty-state title="Tidak ada transaksi" text="Coba ubah periode atau status." />
    @else
        <x-administrator.table min="min-w-[900px]">
            <x-slot:head>
                <th class="px-4 py-3">No. Invoice</th>
                <th class="px-4 py-3">Tgl Pesan</th>
                <th class="px-4 py-3">Pelanggan</th>
                <th class="px-4 py-3">Motor</th>
                <th class="px-4 py-3">Periode Sewa</th>
                <th class="px-4 py-3">Total</th>
                <th class="px-4 py-3">Status</th>
            </x-slot:head>

            @foreach ($transaksi as $t)
                <tr>
                    <td class="whitespace-nowrap px-4 py-3 font-normal text-gray-900">
                        <a href="{{ route('administrator.transaksi.show', $t) }}" class="hover:text-orange-600">#INV-{{ str_pad($t->id, 6, '0', STR_PAD_LEFT) }}</a>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3">{{ $t->created_at->format('d/m/Y') }}</td>
                    <td class="px-4 py-3">{{ $t->pelanggan->nama ?? '-' }}</td>
                    <td class="px-4 py-3">
                        {{ $t->nama_motor }}
                        <p class="text-xs text-gray-500">{{ $t->motor->plat_nomor ?? '-' }} &middot; {{ $t->motor?->cc ? $t->motor->cc . ' cc' : '-' }}</p>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3">
                        {{ $t->tanggal_mulai->format('d/m/Y') }} – {{ $t->tanggal_selesai->format('d/m/Y') }}
                        <p class="text-xs text-gray-500">{{ $t->total_hari }} hari</p>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3">Rp {{ number_format($t->jumlah, 0, ',', '.') }}</td>
                    <td class="px-4 py-3"><x-administrator.badge-status :status="$t->status" /></td>
                </tr>
            @endforeach
        </x-administrator.table>

        <div class="mt-4">{{ $transaksi->links() }}</div>
    @endif
@endsection