@extends('layouts.administrator_layout')

@section('title', 'Data Motor')

@section('content')
    @php
        $input = 'w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-orange-500 focus:ring-2 focus:ring-orange-500';
    @endphp

    <x-administrator.page-header title="Data Motor" subtitle="Kelola armada motor Putri Ayu Rent.">
        <x-slot:actions>
            <a href="{{ route('administrator.motor.create') }}"
               class="inline-flex w-full items-center justify-center rounded-lg bg-orange-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-orange-600 sm:w-auto">+ Tambah Motor</a>
        </x-slot:actions>
    </x-administrator.page-header>

    {{-- HP: 1 kolom · sm: 2 kolom · lg: satu baris --}}
    <form method="GET" class="mb-4 grid gap-3 rounded-xl border border-orange-100 bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-4">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama / merk..." class="{{ $input }}">
        <select name="kategori_id" class="{{ $input }}">
            <option value="">Semua kategori</option>
            @foreach ($kategori as $k)
                <option value="{{ $k->id }}" @selected(request('kategori_id') == $k->id)>{{ $k->nama }}</option>
            @endforeach
        </select>
        <select name="status" class="{{ $input }}">
            <option value="">Semua status</option>
            <option value="tersedia" @selected(request('status') === 'tersedia')>Tersedia</option>
            <option value="disewa" @selected(request('status') === 'disewa')>Disewa</option>
        </select>
        <button type="submit" class="w-full cursor-pointer rounded-lg bg-gray-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-gray-900">Filter</button>
    </form>

    @if ($motor->isEmpty())
        <x-administrator.empty-state title="Belum ada data motor" text="Klik “Tambah Motor” untuk menambahkan armada." />
    @else
        <div id="daftar-motor" class="scroll-mt-20">
            <x-administrator.table min="min-w-[840px]">
            <x-slot:head>
                <th class="px-4 py-3">Motor</th>
                <th class="px-4 py-3">Kategori</th>
                <th class="px-4 py-3">CC</th>
                <th class="px-4 py-3">Tahun</th>
                <th class="px-4 py-3">Harga / Hari</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </x-slot:head>
            @foreach ($motor as $m)
                <tr>
                    <td class="px-4 py-3">
                        <div class="flex min-w-0 items-center gap-3">
                            @if ($m->gambar)
                                <img src="{{ asset('storage/' . $m->gambar) }}" alt="{{ $m->nama }}" class="h-12 w-16 shrink-0 rounded-lg object-cover">
                            @else
                                <div class="flex h-12 w-16 shrink-0 items-center justify-center rounded-lg bg-orange-50 text-xs text-orange-300">-</div>
                            @endif
                            <div class="min-w-0">
                                <p class="font-normal text-gray-900">{{ $m->nama }}</p>
                                <p class="text-xs text-gray-500">{{ $m->merk }} &middot;
                                    <span class="font-normal text-gray-700">{{ $m->plat_nomor ?? 'Plat belum diisi' }}</span>
                                </p>
                            </div>
                        </div>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3">{{ $m->kategori->nama ?? '-' }}</td>
                    <td class="whitespace-nowrap px-4 py-3">{{ $m->cc ? $m->cc . ' cc' : '-' }}</td>
                    <td class="whitespace-nowrap px-4 py-3">{{ $m->tahun_produksi }}</td>
                    <td class="whitespace-nowrap px-4 py-3">Rp {{ number_format($m->harga_per_hari, 0, ',', '.') }}</td>
                    <td class="px-4 py-3"><x-administrator.badge-status :status="$m->status" /></td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('administrator.motor.edit', $m) }}" class="whitespace-nowrap rounded-lg border border-orange-200 px-3 py-1.5 text-xs font-semibold text-orange-600 hover:bg-orange-50">Ubah</a>
                            <button type="button" data-modal-open="modal-hapus"
                                    data-action="{{ route('administrator.motor.destroy', $m) }}"
                                    class="cursor-pointer whitespace-nowrap rounded-lg bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-100">Hapus</button>
                        </div>
                    </td>
                </tr>
            @endforeach
            </x-administrator.table>

            <div class="mt-4">{{ $motor->links('administrator.motor.pagination') }}</div>
        </div>
    @endif

    <x-administrator.confirm-modal id="modal-hapus" title="Hapus motor?"
        message="Data dan gambar motor akan dihapus. Motor yang punya riwayat transaksi tidak bisa dihapus." confirm="Hapus" method="DELETE" />

    @push('scripts')
        <script>
            (function () {
                if (location.hash !== '#daftar-motor') return;
                window.addEventListener('load', function () {
                    const anchor = document.getElementById('daftar-motor');
                    if (anchor) anchor.scrollIntoView();
                });
            })();
        </script>
    @endpush
@endsection