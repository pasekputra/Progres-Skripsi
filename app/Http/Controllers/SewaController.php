<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use App\Models\Payment;
use App\Services\PembayaranService;
use App\Services\XenditService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;



class SewaController extends Controller
{
    private const MAKS_HARI = 30;

    public function create(Request $request, Motor $motor)
    {
        $mulai   = $request->query('mulai', today()->toDateString());
        $selesai = $request->query('selesai', $mulai);

        try {
            [$hari, $total] = $this->hitung($motor, $mulai, $selesai);
        } catch (ValidationException $e) {
            return redirect()->route('pelanggan.motor.detail', $motor->id)
                ->with('gagal', collect($e->errors())->flatten()->first());
        }

        return view('pelanggan.sewa.create', compact('motor', 'mulai', 'selesai', 'hari', 'total'));
    }

    public function store(Request $request, Motor $motor, XenditService $xendit)
    {
        $data = $request->validate([
            'mulai'   => ['required', 'date', 'after_or_equal:today'],
            'selesai' => ['required', 'date', 'after_or_equal:mulai'],
        ]);

        // Total SELALU dihitung ulang di server, jangan percaya angka dari browser.
        [$hari, $total] = $this->hitung($motor, $data['mulai'], $data['selesai']);

        $payment = Payment::create([
            'pelanggan_id'         => $request->user()->id,
            'motor_id'        => $motor->id,
             'nama_motor'      => Str::startsWith(Str::lower($motor->nama), Str::lower($motor->merk))
                ? $motor->nama
                : trim($motor->merk . ' ' . $motor->nama),
            'tanggal_mulai'   => $data['mulai'],
            'tanggal_selesai' => $data['selesai'],
            'total_hari'      => $hari,
            'jumlah'          => $total,
            'status'          => Payment::STATUS_PENDING,
        ]);

        try {
            $invoice = $xendit->buatInvoice([
                'external_id'          => 'PAR-' . $payment->id . '-' . time(),
                'amount'               => (int) $total,
                'currency'             => 'IDR',
                'payer_email'          => $request->user()->email,
                'description'          => 'Sewa ' . $payment->nama_motor . ' (' . $hari . ' hari)',
                'invoice_duration'     => 3600, // 1 jam
                'success_redirect_url' => route('sewa.riwayat'),
                'failure_redirect_url' => route('sewa.riwayat'),
            ]);
        } catch (\Throwable $e) {
            Log::error('Sewa: gagal membuat invoice', [
                'payment_id' => $payment->id,
                'pesan'      => $e->getMessage(),
            ]);

            $payment->update(['status' => Payment::STATUS_FAILED]);

            // Saat APP_DEBUG=true, tampilkan penyebab asli supaya mudah ditelusuri.
            $pesan = config('app.debug')
                ? 'Gagal membuat invoice: ' . $e->getMessage()
                : 'Pembayaran belum bisa diproses. Silakan coba lagi.';

            return back()->with('gagal', $pesan);
        }

        $payment->update([
            'id_xendit'   => $invoice['id'],
            'invoice_url' => $invoice['invoice_url'],
        ]);

        return redirect()->away($invoice['invoice_url']);
    }

    public function riwayat(Request $request, PembayaranService $pembayaran)
    {
        // Cek ke Xendit untuk pesanan yang masih pending (tanpa menunggu webhook).
                $pembayaran->perbaruiStatusPending($request->user());

        $tampil = $request->query('tampil', 'semua'); // semua | disewa | selesai | belum

        $payments = $request->user()->payments()->with('motor')
            ->when($tampil === 'disewa',  fn ($q) => $q->where('status', Payment::STATUS_SUCCESS))
            ->when($tampil === 'selesai', fn ($q) => $q->where('status', Payment::STATUS_SELESAI))
            ->when($tampil === 'belum',   fn ($q) => $q->whereIn('status', [
                Payment::STATUS_PENDING, Payment::STATUS_FAILED, Payment::STATUS_EXPIRED,
            ]))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pelanggan.sewa.riwayat', compact('payments', 'tampil'));
    }

    /** Validasi tanggal + ketersediaan, lalu kembalikan [jumlah hari, total]. */
    private function hitung(Motor $motor, string $mulai, string $selesai): array
    {
        try {
            $m = Carbon::parse($mulai)->startOfDay();
            $s = Carbon::parse($selesai)->startOfDay();
        } catch (\Throwable $e) {
            throw ValidationException::withMessages(['mulai' => 'Tanggal tidak valid.']);
        }

        if ($m->lt(today())) {
            throw ValidationException::withMessages(['mulai' => 'Tanggal mulai tidak boleh sebelum hari ini.']);
        }
        if ($s->lt($m)) {
            throw ValidationException::withMessages(['selesai' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.']);
        }

        $hari = (int) $m->diffInDays($s) + 1; // hari terakhir ikut dihitung (sama dengan halaman detail)
        if ($hari > self::MAKS_HARI) {
            throw ValidationException::withMessages(['selesai' => 'Maksimal ' . self::MAKS_HARI . ' hari. Hubungi kami untuk sewa lebih lama.']);
        }

        if (! $motor->isTersedia()) {
            throw ValidationException::withMessages(['mulai' => 'Motor ini sedang disewa.']);
        }

        // Cegah dua pelanggan memesan motor yang sama di tanggal yang bertabrakan.
        $bentrok = Payment::where('motor_id', $motor->id)
            ->where('tanggal_mulai', '<=', $s->toDateString())
            ->where('tanggal_selesai', '>=', $m->toDateString())
            ->where(function ($q) {
                $q->where('status', Payment::STATUS_SUCCESS)
                  ->orWhere(fn ($p) => $p->where('status', Payment::STATUS_PENDING)
                                         ->where('created_at', '>=', now()->subHour()));
            })
            ->exists();

        if ($bentrok) {
            throw ValidationException::withMessages(['mulai' => 'Motor sudah dipesan pada tanggal tersebut. Pilih tanggal lain.']);
        }

        return [$hari, $hari * (float) $motor->harga_per_hari];
    }


    public function invoice(Payment $payment)
    {
        abort_unless($payment->pelanggan_id == auth('web')->id(), 403);
        abort_unless(in_array($payment->status, [Payment::STATUS_SUCCESS, Payment::STATUS_SELESAI]), 404);

        return view('pelanggan.sewa.invoice', compact('payment'));
    }


        public function unduhInvoice(Payment $payment)
    {
        abort_unless($payment->pelanggan_id == auth('web')->id(), 403);
        abort_unless(in_array($payment->status, [Payment::STATUS_SUCCESS, Payment::STATUS_SELESAI]), 404);

        return \Barryvdh\DomPDF\Facade\Pdf::loadView('pelanggan.sewa.invoice_pdf', compact('payment'))
            ->download('INV-' . str_pad($payment->id, 6, '0', STR_PAD_LEFT) . '.pdf');
    }
}