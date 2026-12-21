<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    public function indeks(Request $request)
    {
        $notifikasi = $request->user('admin')->notifications()->paginate(15);

        return view('admin.notifikasi.index', compact('notifikasi'));
    }

    public function baca(Request $request, string $id)
    {
        $request->user('admin')->notifications()->whereKey($id)->firstOrFail()->markAsRead();

        return back();
    }

    public function bacaSemua(Request $request)
    {
        $admin = $request->user('admin');

        Notifikasi::where('notifiable_type', $admin->getMorphClass())
            ->where('notifiable_id', $admin->getKey())
        ->whereNull('dibaca_pada')
            ->update(['dibaca_pada' => now()]);

        return back()->with('sukses', 'Semua notifikasi ditandai sudah dibaca.');
    }
}