@extends('layouts.administrator_layout')

@section('title', 'Kategori')

@section('content')
    <x-administrator.page-header title="Kategori" subtitle="Kelola jenis motor (Matic, Sport, Bebek, dll)." />

    <div class="grid gap-6 lg:grid-cols-3">
        <form method="POST" action="{{ route('administrator.kategori.store') }}"
              class="h-fit rounded-xl border border-orange-100 bg-white p-5 shadow-sm">
            @csrf
            <h2 class="mb-4 font-bold text-gray-900">Tambah Kategori</h2>
            <label for="nama" class="mb-1 block text-sm font-medium text-gray-700">Nama Kategori</label>
            <input id="nama" name="nama" type="text" value="{{ old('nama') }}" required placeholder="Contoh: Matic"
                   class="w-full rounded-lg border px-4 py-2.5 text-sm focus:border-orange-500 focus:ring-2 focus:ring-orange-500 @error('nama') border-red-500 @else border-gray-300 @enderror">
            @error('nama') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            <button type="submit" class="mt-4 w-full rounded-lg bg-orange-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-orange-600">Simpan</button>
        </form>

        <div class="lg:col-span-2">
            @if ($kategori->isEmpty())
                <x-administrator.empty-state title="Belum ada kategori" text="Tambahkan kategori pertama lewat form di samping." />
            @else
                <x-administrator.table>
                    <x-slot:head>
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Jumlah Motor</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </x-slot:head>
                    @foreach ($kategori as $k)
                        <tr>
                            <td class="px-4 py-3">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3 font-normal text-gray-900">{{ $k->nama }}</td>
                            <td class="px-4 py-3">{{ $k->motor_count }}</td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('administrator.kategori.edit', $k) }}"
                                       class="rounded-lg border border-orange-200 px-3 py-1.5 text-xs font-semibold text-orange-600 hover:bg-orange-50">Ubah</a>
                                    <button type="button" data-modal-open="modal-hapus"
                                            data-action="{{ route('administrator.kategori.destroy', $k) }}"
                                            class="rounded-lg bg-red-50 px-3 py-1.5 text-xs cursor-pointer font-semibold text-red-600 hover:bg-red-100">Hapus</button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-administrator.table>
            @endif
        </div>
    </div>

    <x-administrator.confirm-modal id="modal-hapus" title="Hapus kategori?"
        message="Kategori yang masih dipakai oleh motor tidak bisa dihapus." confirm="Hapus" method="DELETE" />
@endsection