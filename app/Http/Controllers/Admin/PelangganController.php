<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function indeks(Request $request)
    {
        $cari = trim((string) $request->query('q', ''));

        $pelanggan = User::withCount('payments')
            ->when($cari !== '', function ($query) use ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('nama', 'like', "%{$cari}%")
                      ->orWhere('email', 'like', "%{$cari}%");
                });
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pelanggan.index', compact('pelanggan', 'cari'));
    }

    public function tampilkan(int $id)
    {
        $pelanggan = User::findOrFail($id);

        $transaksi = $pelanggan->payments()
            ->with('motor')
            ->latest()
            ->paginate(10);

        $totalTransaksi = $pelanggan->payments()->count();

        // Hanya transaksi yang sudah dibayar (sedang disewa atau sudah selesai).
        $totalBelanja = (float) $pelanggan->payments()
            ->whereIn('status', [Payment::STATUS_SUCCESS, 'selesai'])
            ->sum('jumlah');

        return view('admin.pelanggan.show', compact(
            'pelanggan', 'transaksi', 'totalTransaksi', 'totalBelanja'
        ));
    }
}