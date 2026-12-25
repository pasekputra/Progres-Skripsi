@extends('layouts.pelanggan_layout')

@section('title', 'Syarat & Ketentuan | ' . config('rental.nama'))

@section('content')
@php
    // Isi dalam [kurung siku] WAJIB dipastikan ke pemilik rental
    $bagian = [
        'Syarat penyewa' => [
            'Penyewa berusia minimal [17] tahun dan memiliki SIM C yang masih berlaku.',
            'Penyewa menunjukkan [KTP atau paspor] dan SIM saat mengambil motor.',
            'Wisatawan asing membawa SIM internasional yang berlaku untuk sepeda motor.',
        ],
        'Pemesanan dan pembayaran' => [
            'Pembayaran dilakukan online melalui metode Transaksi Virtual Account (transfer ke 
            nomor rekening virtual bank) dan QRIS (pemindaian kode QR melalui 
            mobile banking atau e-wallet). Tagihan berlaku 1 jam.',
            'Pesanan dianggap sah setelah pembayaran berhasil.',
            'Lama sewa dihitung per tanggal, termasuk hari terakhir.',
        ],
        'Pembatalan dan pengembalian dana' => [
            '[Tuliskan apakah pembayaran bisa dikembalikan, kapan batasnya, dan berapa potongannya.]',
            'Jika rental tidak bisa menyediakan motor yang dipesan, penyewa mendapat pengganti setara atau pengembalian dana penuh.',
        ],
        'Penggunaan motor' => [
            'Penyewa dan penumpang wajib memakai helm serta mematuhi aturan lalu lintas.',
            'Motor tidak boleh dipinjamkan, disewakan ulang, digadaikan, atau dipakai balapan.',
            'Motor hanya digunakan di wilayah [Bali].',
        ],
        'Pengembalian dan keterlambatan' => [
            'Motor dikembalikan pada tanggal dan tempat yang disepakati.',
            'Keterlambatan dikenai biaya [jumlah] per [jam atau hari].',
            'Bahan bakar dikembalikan [sama seperti saat diterima].',
        ],
        'Kerusakan, kehilangan, dan tilang' => [
            'Kerusakan atau kehilangan karena kelalaian penyewa menjadi tanggung jawab penyewa.',
            'Kecelakaan atau pencurian harus segera dilaporkan kepada rental.',
            'Denda tilang dan parkir selama masa sewa ditanggung penyewa.',
        ],
        'Data pribadi' => [
            'Data penyewa dipakai untuk memproses sewa dan menghubungi penyewa.',
        ],
    ];
    $kontak = config('rental.kontak');
@endphp

<div class="bg-cream py-12 sm:py-16">
    <x-pelanggan.container>
        <div class="mx-auto max-w-3xl">
            <h1 class="mb-8 text-[clamp(28px,4vw,40px)] font-normal">Syarat &amp; Ketentuan</h1>

            <div class="space-y-4">
                @foreach ($bagian as $judul => $butir)
                    <section class="rounded-2xl border border-line bg-white p-5 shadow-card sm:p-6">
                        <h2 class="mb-3 text-lg font-semibold">{{ $loop->iteration }}. {{ $judul }}</h2>
                        <ul class="list-disc space-y-2 pl-5 text-sm leading-relaxed text-muted">
                            @foreach ($butir as $isi)
                                <li>{{ $isi }}</li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach
            </div>

            <p class="mt-8 text-sm text-muted">Ada pertanyaan? Hubungi kami di {{ $kontak['telepon'] }}.</p>
        </div>
    </x-pelanggan.container>
</div>
@endsection