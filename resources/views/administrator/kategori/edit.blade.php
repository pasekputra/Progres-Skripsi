@extends('layouts.administrator_layout')

@section('title', 'Ubah Kategori')

@section('content')
    <x-administrator.page-header title="Ubah Kategori">
        <x-slot:actions>
            <a href="{{ route('administrator.kategori.index') }}" class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-50">Kembali</a>
        </x-slot:actions>
    </x-administrator.page-header>

    <form method="POST" action="{{ route('administrator.kategori.update', $kategori) }}"
          class="max-w-md rounded-xl border border-orange-100 bg-white p-5 shadow-sm">
        @csrf
        @method('PUT')
        <label for="nama" class="mb-1 block text-sm font-medium text-gray-700">Nama Kategori</label>
        <input id="nama" name="nama" type="text" value="{{ old('nama', $kategori->nama) }}" required
               class="w-full rounded-lg border px-4 py-2.5 text-sm focus:border-orange-500 focus:ring-2 focus:ring-orange-500 @error('nama') border-red-500 @else border-gray-300 @enderror">
        @error('nama') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        <button type="submit" class="mt-4 rounded-lg bg-orange-500 px-5 py-2.5 text-sm font-semibold text-white hover:bg-orange-600">Perbarui</button>
    </form>
@endsection