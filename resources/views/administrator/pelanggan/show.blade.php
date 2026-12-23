@extends('layouts.administrator_layout')

@section('title', 'Detail Pelanggan')

@section('content')
    <x-administrator.page-header title="Detail Pelanggan" subtitle="Data pelanggan dan riwayat transaksinya.">
        <x-slot:actions>
            <a href="{{ route('administrator.pelanggan.index') }}"
               class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-50">
                Kembali
            </a>
        </x-slot:actions>
    </x-administrator.page-header>

    {{-- Data pelanggan --}}
    <div class="mb-6 grid gap-4 lg:grid-cols-3">
        <div class="rounded-xl border border-orange-100 bg-white p-5 shadow-sm lg:col-span-2">
            <dl class="grid gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-xs uppercase tracking-wide text-gray-400">Nama</dt>
                    <dd class="mt-1 font-medium text-gray-900">{{ $pelanggan->nama }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wide text-gray-400">Email</dt>
                    <dd class="mt-1 text-gray-700">{{ $pelanggan->email }}</dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wide text-gray-400">WhatsApp</dt>
                    <dd class="mt-1 text-gray-700">
                        @if ($pelanggan->whatsapp)
                            <a href="https://wa.me/{{ $pelanggan->whatsapp }}" target="_blank" rel="noopener"
                               class="text-orange-600 hover:underline">{{ $pelanggan->whatsapp }}</a>
                        @else
                            -
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-xs uppercase tracking-wide text-gray-400">Terdaftar sejak</dt>
                    <dd class="mt-1 text-gray-700">{{ $pelanggan->created_at?->format('d/m/Y') ?? '-' }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs uppercase tracking-wide text-gray-400">Alamat</dt>
                    <dd class="mt-1 text-gray-700">{{ $pelanggan->alamat ?: '-' }}</dd>
                </div>
            </dl>
        </div>

        <div class="space-y-4">
            <div class="rounded-xl border border-orange-100 bg-white p-5 shadow-sm">
                <p class="text-xs uppercase tracking-wide text-gray-400">Total transaksi</p>
                <p class="mt-1 text-2xl font-bold text-gray-900">{{ $totalTransaksi }}</p>
            </div>
            <div class="rounded-xl border border-orange-100 bg-white p-5 shadow-sm">
                <p class="text-xs uppercase tracking-wide text-gray-400">Total belanja (dibayar)</p>
                <p class="mt-1 text-2xl font-bold text-orange-600">
                    Rp {{ number_format($totalBelanja, 0, ',', '.') }}
                </p>
            </div>
        </div>
    </div>

    {{-- Riwayat transaksi --}}
    <h2 class="mb-3 text-lg font-bold text-gray-900">Riwayat Transaksi</h2>

    @if ($transaksi->isEmpty())
        <x-administrator.empty-state title="Belum ada transaksi" text="Pelanggan ini belum pernah melakukan penyewaan." />
    @else
        <x-administrator.table>
            <x-slot:head>
                <th class="px-4 py-3 text-left">Motor</th>
                <th class="px-4 py-3 text-left">Periode</th>
                <th class="px-4 py-3 text-center">Hari</th>
                <th class="px-4 py-3 text-right">Total</th>
                <th class="px-4 py-3 text-center">Status</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </x-slot:head>

            @foreach ($transaksi as $t)
                <tr class="border-t border-gray-100 hover:bg-orange-50/40">
                    <td class="px-4 py-3 text-sm">
                        <p class="font-normal text-gray-900">{{ $t->nama_motor }}</p>
                        <p class="text-xs text-gray-400">{{ $t->motor->plat_nomor ?? '-' }}</p>
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-600">
                        {{ $t->tanggal_mulai->format('d/m/Y') }} – {{ $t->tanggal_selesai->format('d/m/Y') }}
                    </td>
                    <td class="px-4 py-3 text-center text-sm text-gray-600">{{ $t->total_hari }}</td>
                    <td class="px-4 py-3 text-right text-sm font-normal text-gray-900">
                        Rp {{ number_format((float) $t->jumlah, 0, ',', '.') }}
                    </td>
                    <td class="px-4 py-3 text-center">
                        <x-administrator.badge-status :status="$t->status" />
                    </td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('administrator.transaksi.show', $t->id) }}"
                           class="rounded-lg border border-orange-200 px-3 py-1.5 text-xs font-semibold text-orange-600 hover:bg-orange-50">
                            Lihat
                        </a>
                    </td>
                </tr>
            @endforeach
        </x-administrator.table>

        <div class="mt-4">{{ $transaksi->links() }}</div>
    @endif
@endsection