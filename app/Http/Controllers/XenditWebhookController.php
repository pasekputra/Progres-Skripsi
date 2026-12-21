<?php

namespace App\Http\Controllers;

use App\Services\PembayaranService;
use Illuminate\Http\Request;

class XenditWebhookController extends Controller
{
    public function handle(Request $request, PembayaranService $pembayaran)
    {
        // Pastikan request benar-benar dari Xendit.
        $diharapkan = (string) config('services.xendit.webhook_token');
        $token      = (string) $request->header('x-callback-token');

        // Tolak juga jika token di konfigurasi kosong.
        if ($diharapkan === '' || ! hash_equals($diharapkan, $token)) {
            abort(403);
        }

        $pembayaran->terapkanStatus(
            (string) $request->input('id'),
            (string) $request->input('status'),
            trim($request->input('payment_method') . ' ' . $request->input('payment_channel'))
        );

        return response()->json(['ok' => true]);
    }
}