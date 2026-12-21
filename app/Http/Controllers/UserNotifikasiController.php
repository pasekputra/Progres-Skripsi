<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\Request;

class UserNotifikasiController extends Controller
{
    public function indeks(Request $request)
    {
        $notifikasi = $request->user()->notifications()->paginate(15);

        return view('user.notifikasi.index', compact('notifikasi'));
    }

    public function baca(Request $request, string $id)
    {
        // Dicari lewat relasi milik pengguna sendiri, jadi tidak bisa membuka notifikasi orang lain.
        $request->user()->notifications()->whereKey($id)->firstOrFail()->markAsRead();

        return back();
    }

    public function bacaSemua(Request $request)
    {
        $user = $request->user();

        Notifikasi::where('notifiable_type', $user->getMorphClass())
            ->where('notifiable_id', $user->getKey())
            ->whereNull('dibaca_pada')
            ->update(['dibaca_pada' => now()]);

        return back()->with('sukses', 'Semua notifikasi ditandai sudah dibaca.');
    }
}