@extends('layouts.pelanggan_layout')
@section('title', 'Invoice | ' . config('rental.nama'))

@section('content')
<div class="mx-auto my-10 max-w-lg rounded-2xl border border-line bg-white p-6 text-sm">
    <h1 class="text-xl font-bold">{{ config('rental.nama') }}</h1>
    <p class="mb-4 text-muted">Invoice #INV-{{ str_pad($payment->id, 6, '0', STR_PAD_LEFT) }} · LUNAS</p>

    @foreach ([
        'Penyewa' => auth('web')->user()->nama,
        'Motor'   => $payment->nama_motor,
        'Plat'    => $payment->motor?->plat_nomor ?? '-',
        'Tanggal' => $payment->tanggal_mulai->format('d/m/Y') . ' – ' . $payment->tanggal_selesai->format('d/m/Y'),
        'Lama'    => $payment->total_hari . ' hari',
        'Metode'  => $payment->metode_label ?? '-',
        'Total'   => 'Rp ' . number_format($payment->jumlah, 0, ',', '.'),
    ] as $label => $isi)
        <div class="flex justify-between gap-4 border-t border-line py-2">
            <span class="text-muted">{{ $label }}</span>
            <strong class="text-right">{{ $isi }}</strong>
        </div>
    @endforeach


        

    <a href="{{ route('sewa.invoice.unduh', $payment) }}"
   class="mt-4 inline-block rounded-xl bg-brand px-5 py-2.5 font-semibold">
    Unduh PDF
</a>
</div>
@endsection