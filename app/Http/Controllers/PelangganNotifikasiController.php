<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\Request;

class PelangganNotifikasiController extends Controller
{
    public function indeks(Request $request)
    {
        $notifikasi = $request->user()->notifications()->paginate(15);

        return view('pelanggan.notifikasi.index', compact('notifikasi'));
    }

    public function baca(Request $request, string $id)
    {
        // Dicari lewat relasi milik pengguna sendiri, jadi tidak bisa membuka notifikasi orang lain.
        $request->user()->notifications()->whereKey($id)->firstOrFail()->markAsRead();

        return back();
    }

    public function bacaSemua(Request $request)
    {
        $pelanggan = $request->user();

        Notifikasi::where('notifiable_type', $pelanggan->getMorphClass())
            ->where('notifiable_id', $pelanggan->getKey())
            ->whereNull('dibaca_pada')
            ->update(['dibaca_pada' => now()]);

        return back()->with('sukses', 'Semua notifikasi ditandai sudah dibaca.');
    }
}