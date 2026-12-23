@php
    $input = 'w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-orange-500 focus:ring-2 focus:ring-orange-500';
@endphp

{{-- HP: 1 kolom · sm ke atas: 2 kolom --}}
<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label for="nama" class="mb-1 block text-sm font-medium text-gray-700">Nama Motor</label>
        <input id="nama" name="nama" type="text" value="{{ old('nama', $motor->nama ?? '') }}" required class="{{ $input }}">
        @error('nama') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="plat_nomor" class="mb-1 block text-sm font-medium text-gray-700">Plat Nomor</label>
        <input id="plat_nomor" name="plat_nomor" type="text" value="{{ old('plat_nomor', $motor->plat_nomor ?? '') }}"
               placeholder="DK 1234 AB" required autocapitalize="characters" class="{{ $input }} uppercase">
        @error('plat_nomor') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="merk" class="mb-1 block text-sm font-medium text-gray-700">Merk</label>
        <input id="merk" name="merk" type="text" value="{{ old('merk', $motor->merk ?? '') }}" required class="{{ $input }}">
        @error('merk') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="kategori_id" class="mb-1 block text-sm font-medium text-gray-700">Kategori</label>
        <select id="kategori_id" name="kategori_id" required class="{{ $input }}">
            <option value="">Pilih kategori</option>
            @foreach ($kategori as $k)
                <option value="{{ $k->id }}" @selected(old('kategori_id', $motor->kategori_id ?? '') == $k->id)>{{ $k->nama }}</option>
            @endforeach
        </select>
        @error('kategori_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="tahun_produksi" class="mb-1 block text-sm font-medium text-gray-700">Tahun Produksi</label>
        <input id="tahun_produksi" name="tahun_produksi" type="number" inputmode="numeric" value="{{ old('tahun_produksi', $motor->tahun_produksi ?? '') }}" required class="{{ $input }}">
        @error('tahun_produksi') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="harga_per_hari" class="mb-1 block text-sm font-medium text-gray-700">Harga Sewa per Hari (Rp)</label>
        <input id="harga_per_hari" name="harga_per_hari" type="number" inputmode="numeric" min="0" step="1000" value="{{ old('harga_per_hari', isset($motor) ? (int) $motor->harga_per_hari : '') }}" required class="{{ $input }}">
        @error('harga_per_hari') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="cc" class="mb-1 block text-sm font-medium text-gray-700">Kapasitas Mesin (cc)</label>
        <input id="cc" name="cc" type="number" inputmode="numeric" min="1" max="65535" value="{{ old('cc', $motor->cc ?? '') }}" placeholder="Contoh: 125" class="{{ $input }}">
        @error('cc') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="min-w-0">
        <label for="gambar" class="mb-1 block text-sm font-medium text-gray-700">Gambar (maks. 2 MB)</label>
        <input id="gambar" name="gambar" type="file" accept="image/*"
               class="block w-full text-sm text-gray-600 file:mr-3 file:rounded-lg file:border-0 file:bg-orange-50 file:px-4 file:py-2.5 file:text-sm file:font-medium file:text-orange-600 hover:file:bg-orange-100">
        @error('gambar') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        @if (! empty($motor?->gambar))
            <img src="{{ asset('storage/' . $motor->gambar) }}" alt="Gambar saat ini" class="mt-3 h-24 max-w-full rounded-lg object-cover">
            <p class="mt-1 text-xs text-gray-400">Kosongkan jika tidak ingin mengganti gambar.</p>
        @endif
    </div>

    <div class="sm:col-span-2">
        <label for="deskripsi" class="mb-1 block text-sm font-medium text-gray-700">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="4" class="{{ $input }}">{{ old('deskripsi', $motor->deskripsi ?? '') }}</textarea>
        @error('deskripsi') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

{{-- HP: tombol bertumpuk selebar layar (Simpan di atas). sm ke atas: sejajar. --}}
<div class="mt-6 flex flex-col gap-2 sm:flex-row">
    <button type="submit" class="w-full rounded-lg bg-orange-500 px-5 py-3 text-sm font-semibold text-white hover:bg-orange-600 sm:w-auto sm:py-2.5">Simpan</button>
    <a href="{{ route('administrator.motor.index') }}" class="w-full rounded-lg border border-gray-200 px-5 py-3 text-center text-sm font-medium text-gray-600 hover:bg-gray-50 sm:w-auto sm:py-2.5">Batal</a>
</div>