<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use App\Models\Motor;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function tampilkan()
    {
        $awalBulan  = today()->startOfMonth();
        $akhirBulan = today()->endOfMonth();

        $totalMotor = Motor::count();
        $tersedia   = Motor::tersedia()->count();
        $disewa     = Motor::disewa()->count();

        // Invoice Xendit berlaku 1 jam; pending yang lebih lama dianggap sudah habis waktu.
        $menunggu = Payment::where('status', Payment::STATUS_PENDING)
            ->where('created_at', '>=', now()->subHour())
            ->count();

        $pendapatan = Payment::whereIn('status', [Payment::STATUS_SUCCESS, Payment::STATUS_SELESAI])
            ->whereBetween('created_at', [$awalBulan, $akhirBulan])
            ->sum('jumlah');

        $terlambat = Payment::where('status', Payment::STATUS_SUCCESS)
            ->whereDate('tanggal_selesai', '<', today())
            ->count();

        $ringkasan = [
            ['label' => 'Total Motor',          'value' => $totalMotor, 'hint' => $tersedia . ' tersedia'],
            ['label' => 'Sedang Disewa',        'value' => $disewa,     'hint' => 'dari ' . $totalMotor . ' unit'],
            ['label' => 'Menunggu Pembayaran',  'value' => $menunggu,   'hint' => 'invoice aktif (maks. 1 jam)'],
            ['label' => 'Pendapatan Bulan Ini', 'value' => 'Rp ' . number_format($pendapatan, 0, ',', '.'),
             'hint'  => now()->locale('id')->translatedFormat('F Y')],
        ];

        $terbaru = Payment::with(['pelanggan', 'motor'])->latest()->take(5)->get();

        // Sewa yang sudah dibayar, belum dikembalikan, dan berakhir paling lambat besok.
        $batasSewa = Payment::with(['pelanggan', 'motor'])
            ->where('status', Payment::STATUS_SUCCESS)
            ->whereDate('tanggal_selesai', '<=', today()->addDay())
            ->orderBy('tanggal_selesai')
            ->take(5)
            ->get();

        return view('administrator.dashboard', compact('ringkasan', 'terbaru', 'batasSewa', 'terlambat'));
    }
}
