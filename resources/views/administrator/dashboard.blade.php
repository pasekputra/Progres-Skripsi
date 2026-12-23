@extends('layouts.administrator_layout')

@section('title', 'Dashboard')

@section('content')
    <x-administrator.page-header title="Dashboard" subtitle="Ringkasan penyewaan motor." />

    @if ($terlambat > 0)
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3 rounded-lg border border-red-200 bg-red-50 p-3 text-sm font-medium text-red-700">
            <span>{{ $terlambat }} sewa melewati batas waktu dan belum dikembalikan.</span>
            <a href="{{ route('administrator.transaksi.index', ['status' => 'success']) }}" class="font-semibold underline">Lihat transaksi</a>
        </div>
    @endif

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($ringkasan as $r)
            <x-administrator.stat-card :label="$r['label']" :value="$r['value']" :hint="$r['hint']" />
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">

        {{-- Batas sewa --}}
        <div>
            <div class="mb-3 flex items-center justify-between">
                <h2 class="font-bold text-gray-900">Batas sewa mendekati / terlewat</h2>
                <a href="{{ route('administrator.transaksi.index', ['status' => 'success']) }}" class="text-sm font-medium text-orange-600 hover:underline">Lihat semua</a>
            </div>

            @if ($batasSewa->isEmpty())
                <x-administrator.empty-state title="Tidak ada" text="Belum ada sewa yang berakhir hari ini atau terlambat." />
            @else
                <x-administrator.table>
                    <x-slot:head>
                        <th class="px-4 py-3">Motor</th>
                        <th class="px-4 py-3">Pelanggan</th>
                        <th class="px-4 py-3">Batas</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </x-slot:head>

                    @foreach ($batasSewa as $t)
                        @php
                            $sisa = (int) today()->diffInDays($t->tanggal_selesai->copy()->startOfDay(), false);
                            if ($sisa < 0) {
                                $label = 'Terlambat ' . abs($sisa) . ' hari';
                                $warna = 'bg-red-100 text-red-700';
                            } elseif ($sisa === 0) {
                                $label = 'Hari ini';
                                $warna = 'bg-orange-100 text-orange-700';
                            } else {
                                $label = 'Besok';
                                $warna = 'bg-yellow-100 text-yellow-700';
                            }
                        @endphp
                        <tr>
                            <td class="px-4 py-3">
                                <p class="font-normal text-gray-900">{{ $t->nama_motor }}</p>
                                <p class="text-xs text-gray-500">{{ $t->motor->plat_nomor ?? '-' }}</p>
                            </td>
                            <td class="px-4 py-3">{{ $t->pelanggan->nama ?? '-' }}</td>
                            <td class="px-4 py-3">
                                {{ $t->tanggal_selesai->format('d/m/Y') }}
                                <span class="ml-1 inline-flex rounded-full px-2 py-0.5 text-xs font-semibold {{ $warna }}">{{ $label }}</span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('administrator.transaksi.show', $t) }}"
                                   class="rounded-lg border border-orange-200 px-3 py-1.5 text-xs font-semibold text-orange-600 hover:bg-orange-50">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </x-administrator.table>
            @endif
        </div>

        {{-- Transaksi terbaru --}}
        <div>
            <div class="mb-3 flex items-center justify-between">
                <h2 class="font-bold text-gray-900">Transaksi terbaru</h2>
                <a href="{{ route('administrator.transaksi.index') }}" class="text-sm font-medium text-orange-600 hover:underline">Lihat semua</a>
            </div>

            @if ($terbaru->isEmpty())
                <x-administrator.empty-state title="Belum ada transaksi" text="Transaksi muncul setelah pelanggan memesan motor." />
            @else
                <x-administrator.table>
                    <x-slot:head>
                        <th class="px-4 py-3">Invoice</th>
                        <th class="px-4 py-3">Pelanggan</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Status</th>
                    </x-slot:head>

                    @foreach ($terbaru as $t)
                        <tr>
                            <td class="px-4 py-3">
                                <a href="{{ route('administrator.transaksi.show', $t) }}" class="font-normal text-gray-900 hover:text-orange-600">
                                    #INV-{{ str_pad($t->id, 6, '0', STR_PAD_LEFT) }}
                                </a>
                                <p class="text-xs text-gray-500">{{ $t->nama_motor }}</p>
                            </td>
                            <td class="px-4 py-3">{{ $t->pelanggan->nama ?? '-' }}</td>
                            <td class="px-4 py-3">Rp {{ number_format($t->jumlah, 0, ',', '.') }}</td>
                            <td class="px-4 py-3"><x-administrator.badge-status :status="$t->status" /></td>
                        </tr>
                    @endforeach
                </x-administrator.table>
            @endif
        </div>
    </div>
@endsection