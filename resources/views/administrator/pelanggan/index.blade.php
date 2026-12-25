@extends('layouts.administrator_layout')

@section('title', 'Pelanggan')

@section('content')
    <x-administrator.page-header title="Pelanggan" subtitle="Daftar pelanggan yang terdaftar di sistem.">
        <x-slot:actions>
            {{-- HP: form selebar layar, kolom cari melebar. sm ke atas: lebar tetap di kanan. --}}
            <form method="GET" action="{{ route('administrator.pelanggan.index') }}" class="flex w-full items-center gap-2 sm:w-auto">
                <input type="text" name="q" value="{{ $cari }}" placeholder="Cari data pelanggan.."
                       class="min-w-0 flex-1 rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:border-orange-400 focus:outline-none focus:ring-1 focus:ring-orange-400 sm:w-64 sm:flex-none">
                <button type="submit"
                        class="shrink-0 rounded-lg bg-orange-500 px-4 py-2.5 text-sm font-semibold text-white cursor-pointer hover:bg-orange-600">
                    Cari
                </button>
                @if ($cari !== '')
                    <a href="{{ route('administrator.pelanggan.index') }}"
                       class="shrink-0 rounded-lg border border-gray-200 bg-white px-4 py-2.5 cursor-pointer text-sm font-semibold text-gray-600 hover:bg-gray-50">
                        Reset
                    </a>
                @endif
            </form>
        </x-slot:actions>
    </x-administrator.page-header>

    @if ($pelanggan->isEmpty())
        <x-administrator.empty-state title="Pelanggan tidak ditemukan"
                             text="{{ $cari !== '' ? 'Coba kata kunci lain.' : 'Belum ada pelanggan yang mendaftar.' }}" />
    @else
        <x-administrator.table min="min-w-[680px]">
            <x-slot:head>
                <th class="px-4 py-3 text-left">No</th>
                <th class="px-4 py-3 text-left">Nama</th>
                <th class="px-4 py-3 text-left">Email</th>
                <th class="px-4 py-3 text-left">WhatsApp</th>
                <th class="px-4 py-3 text-center">Transaksi</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </x-slot:head>

            @foreach ($pelanggan as $p)
                <tr class="border-t border-gray-100 hover:bg-orange-50/40">
                    <td class="px-4 py-3 text-sm text-gray-500">{{ $pelanggan->firstItem() + $loop->index }}</td>
                    <td class="px-4 py-3 text-sm font-normal text-gray-900">{{ $p->nama }}</td>
                    <td class="px-4 py-3 text-sm text-gray-600">{{ $p->email }}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600">{{ $p->whatsapp ?: '-' }}</td>
                    <td class="px-4 py-3 text-center text-sm">
                        <span class="inline-flex rounded-full bg-orange-100 px-2.5 py-0.5 text-xs font-semibold text-orange-700">
                            {{ $p->payments_count }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('administrator.pelanggan.show', $p->id) }}"
                           class="whitespace-nowrap rounded-lg border border-orange-200 px-3 py-1.5 text-xs font-semibold text-orange-600 hover:bg-orange-50">
                            Detail
                        </a>
                    </td>
                </tr>
            @endforeach
        </x-administrator.table>

        <div class="mt-4">{{ $pelanggan->links() }}</div>
    @endif
@endsection