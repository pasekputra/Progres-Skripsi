<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Motor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function indeks(Request $request)
    {
        $cari = trim((string) $request->query('q', ''));
        $status = $request->query('status', '');

        $query = Payment::with(['pelanggan', 'motor']);

        // Pencarian transaksi
        $query->when($cari !== '', function ($q) use ($cari) {
            $q->where(function ($w) use ($cari) {
                $w->where('id', 'like', "%{$cari}%")
                    ->orWhere('nama_motor', 'like', "%{$cari}%")
                    ->orWhereHas('pelanggan', function ($pelanggan) use ($cari) {
                        $pelanggan->where('nama', 'like', "%{$cari}%")
                            ->orWhere('email', 'like', "%{$cari}%");
                    })
                    ->orWhereHas('motor', function ($motor) use ($cari) {
                        $motor->where('plat_nomor', 'like', "%{$cari}%");
                    });
            });
        });

        // Filter status
        if (in_array($status, [
            'pending', 'success', 'failed', 'expired', 'selesai'
        ], true)) {
            $query->where('status', $status);
        }

        // Daftar transaksi
        $transaksi = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Ringkasan transaksi
        $ringkasan = [
            'total' => Payment::count(),
            'pending' => Payment::where('status', 'pending')->count(),
            'success' => Payment::where('status', 'success')->count(),
            'selesai' => Payment::where('status', 'selesai')->count(),
        ];

        return view('administrator.transaksi.index', compact(
            'transaksi',
            'ringkasan',
            'cari',
            'status'
        ));
    }

    public function tampilkan($transaksi)
    {
        $transaksi = Payment::with(['pelanggan', 'motor'])
            ->findOrFail($transaksi);

        return view('administrator.transaksi.show', compact('transaksi'));
    }

    public function kembalikan($transaksi)
    {
        DB::transaction(function () use ($transaksi) {

            $payment = Payment::lockForUpdate()
                ->findOrFail($transaksi);

            if ($payment->status !== Payment::STATUS_SUCCESS) {
                abort(422, 'Transaksi tidak dapat diproses.');
            }

            if ($payment->dikembalikan_pada !== null) {
                abort(422, 'Motor sudah dikembalikan.');
            }

            $motor = Motor::lockForUpdate()
                ->findOrFail($payment->motor_id);

            $payment->update([
                'status' => Payment::STATUS_SELESAI,
                'dikembalikan_pada' => now(),
            ]);

            $motor->update([
                'status' => Motor::STATUS_TERSEDIA,
            ]);
        });

        return redirect()
            ->route('administrator.transaksi.show', $transaksi)
            ->with('sukses', 'Motor berhasil dikembalikan.');
    }
}
