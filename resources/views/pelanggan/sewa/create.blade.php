@extends('layouts.pelanggan_layout')

@section('title', 'Konfirmasi Sewa | ' . config('rental.nama'))

@section('content')
<div class="bg-cream">
    <section class="py-12 sm:py-16">
        <x-pelanggan.container>
            <div class="mx-auto max-w-xl">
                <h1 class="mb-6 text-[clamp(26px,3.5vw,36px)] font-normal tracking-[-.02em]">Konfirmasi sewa</h1>

                @if (session('gagal'))
                    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-3 text-sm font-medium text-red-700">{{ session('gagal') }}</div>
                @endif
                @if ($errors->any())
                    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-3 text-sm font-medium text-red-700">{{ $errors->first() }}</div>
                @endif

                <div class="rounded-[20px] border border-line bg-white p-6 shadow-card">
                    <p class="text-[11px] font-bold uppercase tracking-[.16em] text-brand-dark">{{ $motor->merk }}</p>
                    <h2 class="mb-4 text-xl font-medium">{{ $motor->nama }}</h2>

                    <dl class="space-y-3 border-t border-line pt-4 text-sm">
                        <div class="flex justify-between gap-4"><dt class="text-muted">Tanggal mulai</dt><dd class="font-medium">{{ \Carbon\Carbon::parse($mulai)->format('d/m/Y') }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-muted">Tanggal selesai</dt><dd class="font-medium">{{ \Carbon\Carbon::parse($selesai)->format('d/m/Y') }}</dd></div>
                        <div class="flex justify-between gap-4"><dt class="text-muted">Biaya sewa</dt><dd class="font-medium">Rp {{ number_format($motor->harga_per_hari, 0, ',', '.') }} × {{ $hari }} hari</dd></div>
                        <div class="flex justify-between gap-4 border-t border-line pt-3"><dt class="font-semibold">Total</dt><dd class="text-xl font-bold text-brand-dark">Rp {{ number_format($total, 0, ',', '.') }}</dd></div>
                    </dl>

                    <form method="POST" action="{{ route('sewa.store', $motor) }}" class="mt-6 flex flex-wrap gap-3">
                        @csrf
                        <input type="hidden" name="mulai" value="{{ $mulai }}">
                        <input type="hidden" name="selesai" value="{{ $selesai }}">
                        <button type="submit" class="rounded-xl bg-brand px-6 py-3.5 cursor-pointer text-sm font-semibold text-ink hover:bg-brand-hover">Bayar Sekarang</button>
                        <a href="{{ route('pelanggan.motor.detail', $motor->id) }}" class="rounded-xl border border-line bg-white px-6 py-3.5 text-sm font-semibold hover:border-brand">Ubah tanggal</a>
                    </form>
                    <p class="mt-4 text-xs text-muted">Anda akan diarahkan ke halaman pembayaran Xendit. Invoice berlaku 1 jam.</p>
                </div>
            </div>
        </x-pelanggan.container>
    </section>
</div>
@endsection