<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    public function indeks(Request $request)
    {
        $notifikasi = $request->user('administrator')->notifications()->paginate(15);

        return view('administrator.notifikasi.index', compact('notifikasi'));
    }

    public function baca(Request $request, string $id)
    {
        $request->user('administrator')->notifications()->whereKey($id)->firstOrFail()->markAsRead();

        return back();
    }

    public function bacaSemua(Request $request)
    {
        $administrator = $request->user('administrator');

        Notifikasi::where('notifiable_type', $administrator->getMorphClass())
            ->where('notifiable_id', $administrator->getKey())
        ->whereNull('dibaca_pada')
            ->update(['dibaca_pada' => now()]);

        return back()->with('sukses', 'Semua notifikasi ditandai sudah dibaca.');
    }
}