<?php

namespace App\Services;

use App\Models\Motor;
use App\Models\Payment;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PembayaranService
{
    /**
     * Dipanggil saat pelanggan membuka halaman riwayat.
     * Menutup pesanan pending yang sudah basi, lalu menanyakan sisanya ke Xendit.
     */
    public function perbaruiStatusPending(Pelanggan $pelanggan): void
    {
        // Invoice berlaku 1 jam, jadi pending lebih dari 24 jam pasti tidak bisa dibayar lagi.
        $pelanggan->payments()
            ->where('status', Payment::STATUS_PENDING)
            ->where('created_at', '<', now()->subDay())
            ->update(['status' => Payment::STATUS_EXPIRED]);

        // Pending yang masih baru ditanyakan ke Xendit (tanpa menunggu webhook).
        $pelanggan->payments()
            ->where('status', Payment::STATUS_PENDING)
            ->whereNotNull('id_xendit')
            ->latest()
            ->limit(5)
            ->get()
            ->each(fn ($p) => $this->sinkronDariXendit($p));
    }

    /** Tanya status invoice langsung ke Xendit, lalu terapkan ke database. */
    public function sinkronDariXendit(Payment $payment): void
    {
        if (! $payment->id_xendit) {
            return;
        }

        try {
            $res = Http::withBasicAuth((string) config('services.xendit.secret_key'), '')
                ->acceptJson()
                ->timeout(10)
                ->get('https://api.xendit.co/v2/invoices/' . $payment->id_xendit)
                ->throw()
                ->json();

            $this->terapkanStatus(
                $payment->id_xendit,
                (string) ($res['status'] ?? ''),
                trim(($res['payment_method'] ?? '') . ' ' . ($res['payment_channel'] ?? ''))
            );
        } catch (\Throwable $e) {
            Log::warning('Sinkron Xendit gagal', [
                'payment_id' => $payment->id,
                'pesan'      => $e->getMessage(),
            ]);
        }
    }

    /** Logika tunggal pembaruan status. Dipakai webhook DAN sinkronDariXendit(). Aman dipanggil berulang. */
    public function terapkanStatus(string $idXendit, string $status, string $metode = ''): void
    {
        $status = strtoupper($status);

        DB::transaction(function () use ($idXendit, $status, $metode) {
            $payment = Payment::where('id_xendit', $idXendit)->lockForUpdate()->first();

            // Abaikan jika tidak ditemukan atau sudah bukan pending.
            if (! $payment || $payment->status !== Payment::STATUS_PENDING) {
                return;
            }

            if (in_array($status, ['PAID', 'SETTLED'], true)) {
                $payment->update([
                    'status'            => Payment::STATUS_SUCCESS,
                    'metode_pembayaran' => substr($metode, 0, 50),
                ]);
                $payment->motor()->update(['status' => Motor::STATUS_DISEWA]);
            } elseif ($status === 'EXPIRED') {
                $payment->update(['status' => Payment::STATUS_EXPIRED]);
            }
        });
    }
}