@extends('layouts.administrator_layout')

@section('title', 'Notifikasi')

@section('content')
    @php
        $gaya = [
            'pesanan_baru'   => 'bg-green-100 text-green-700',
            'sewa_h1'        => 'bg-yellow-100 text-yellow-700',
            'sewa_hari_ini'  => 'bg-orange-100 text-orange-700',
            'sewa_terlambat' => 'bg-red-100 text-red-700',
        ];
        $label = [
            'pesanan_baru'   => 'Pesanan baru',
            'sewa_h1'        => 'Berakhir besok',
            'sewa_hari_ini'  => 'Berakhir hari ini',
            'sewa_terlambat' => 'Terlambat',
        ];
        $belumDibaca = auth('administrator')->user()->unreadNotifications()->count();
    @endphp

    <x-administrator.page-header title="Notifikasi" subtitle="Pesanan baru dan pengingat batas masa sewa.">
        <x-slot:actions>
            @if ($belumDibaca > 0)
                <form method="POST" action="{{ route('administrator.notifikasi.baca-semua') }}" class="w-full sm:w-auto">
                    @csrf
                    <button type="submit" class="w-full rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 sm:w-auto">
                        Tandai semua dibaca ({{ $belumDibaca }})
                    </button>
                </form>
            @endif
        </x-slot:actions>
    </x-administrator.page-header>

    @if ($notifikasi->isEmpty())
        <x-administrator.empty-state title="Belum ada notifikasi" text="Pengingat muncul otomatis saat ada sewa yang mendekati atau melewati batas." />
    @else
        <div class="space-y-3">
            @foreach ($notifikasi as $n)
                @php $d = $n->data ?? []; @endphp

                {{-- HP & sm: badge, isi, tombol bertumpuk. Mulai md: tiga kolom sejajar. --}}
                <div class="flex flex-col gap-3 rounded-xl border bg-white p-4 shadow-sm md:flex-row md:items-start md:gap-4 {{ $n->unread() ? 'border-orange-300' : 'border-orange-100' }}">
                    <span class="inline-flex w-fit shrink-0 self-start whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold md:mt-0.5 {{ $gaya[$n->tipe] ?? 'bg-gray-100 text-gray-600' }}">
                        {{ $label[$n->tipe] ?? 'Info' }}
                    </span>

                    <div class="min-w-0 flex-1">
                        <p class="break-words font-medium text-gray-900">{{ $d['judul'] ?? 'Notifikasi' }}</p>
                        <p class="mt-0.5 break-words text-sm text-gray-600">{{ $d['pesan'] ?? '' }}</p>
                        <p class="mt-1 text-xs text-gray-400">{{ $n->created_at->locale('id')->diffForHumans() }}</p>
                    </div>

                    @if (! empty($d['payment_id']) || $n->unread())
                        <div class="flex flex-wrap items-center gap-2 md:shrink-0">
                            @if (! empty($d['payment_id']))
                                <a href="{{ route('administrator.transaksi.show', $d['payment_id']) }}"
                                   class="rounded-lg border border-orange-200 px-3 py-2 text-xs font-medium text-orange-600 hover:bg-orange-50 md:py-1.5">Lihat transaksi</a>
                            @endif
                            @if ($n->unread())
                                <form method="POST" action="{{ route('administrator.notifikasi.baca', $n->id) }}">
                                    @csrf
                                    <button type="submit" class="rounded-lg px-3 py-2 text-xs font-medium text-gray-500 hover:bg-gray-50 md:py-1.5">Tandai dibaca</button>
                                </form>
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="mt-4">{{ $notifikasi->links() }}</div>
    @endif
@endsection