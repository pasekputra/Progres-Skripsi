{{-- Pemakaian:
<button type="button" data-modal-open="modal-hapus" data-action="{{ route('administrator.motor.index') }}/1">Hapus</button>
<x-administrator.confirm-modal id="modal-hapus" title="Hapus motor?" message="Data tidak bisa dikembalikan." confirm="Hapus" method="DELETE" />

Menutup modal: tombol Batal, klik latar gelap, atau tombol Esc (ditangani administrator_layout).
--}}
@props(['id', 'title' => 'Yakin?', 'message' => '', 'confirm' => 'Ya, lanjutkan', 'method' => 'DELETE'])

<div id="{{ $id }}" data-modal role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-judul"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 p-4">
    <div class="max-h-[90dvh] w-full max-w-sm overflow-y-auto rounded-xl bg-white p-5 shadow-xl sm:p-6">
        <h3 id="{{ $id }}-judul" class="text-lg font-bold text-gray-900">{{ $title }}</h3>
        @if ($message)
            <p class="mt-2 text-sm text-gray-500">{{ $message }}</p>
        @endif

        {{-- HP: tombol bertumpuk selebar layar (aksi utama di atas). sm ke atas: sejajar di kanan. --}}
        <form method="POST" action="#" class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
            @csrf
            @method($method)
            <button type="button" data-modal-close class="w-full rounded-lg border border-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-50 sm:w-auto sm:py-2">Batal</button>
            <button type="submit" class="w-full rounded-lg bg-orange-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-orange-600 sm:w-auto sm:py-2">{{ $confirm }}</button>
        </form>
    </div>
</div>