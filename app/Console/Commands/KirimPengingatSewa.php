<?php

namespace App\Console\Commands;

use App\Models\Administrator;
use App\Models\Payment;
use App\Services\NotifikasiService;
use Illuminate\Console\Command;

class KirimPengingatSewa extends Command
{
    protected $signature = 'sewa:ingatkan';

    protected $description = 'Buat notifikasi batas masa sewa untuk pelanggan dan administrator';

    public function handle(NotifikasiService $notifikasi): int
    {
        $hariIni = today();
        $administrators  = Administrator::all();
        $dibuat  = 0;

        // Sewa yang sudah dibayar, belum dikembalikan, dan batasnya hari ini atau sudah lewat.
        $payments = Payment::with(['pelanggan', 'motor'])
            ->where('status', Payment::STATUS_SUCCESS)
            ->whereNull('dikembalikan_pada')
            ->whereDate('tanggal_selesai', '<=', $hariIni->toDateString())
            ->get();

        foreach ($payments as $p) {
            $selesai = $p->tanggal_selesai->copy()->startOfDay();
            $tglSel  = $selesai->format('d/m/Y');
            $plat    = $p->motor->plat_nomor ?? '-';
            $nama    = $p->pelanggan->nama ?? 'Pelanggan';

            if ($selesai->equalTo($hariIni)) {
                $tipe       = 'sewa_hari_ini';
                $kunci      = 'hari-ini:' . $p->id;
                $judul      = 'Masa sewa berakhir hari ini';
                $pesanPelanggan  = "Sewa {$p->nama_motor} berakhir hari ini ({$tglSel}). Mohon kembalikan motor hari ini.";
                $pesanAdministrator = "Sewa {$p->nama_motor} ({$plat}) oleh {$nama} mencapai batas hari ini ({$tglSel}).";
            } else {
                $telat      = (int) abs($selesai->diffInDays($hariIni));
                $tipe       = 'sewa_terlambat';
                // Tanggal ada di kunci: satu pengingat per hari sampai motor dikembalikan.
                $kunci      = 'terlambat:' . $p->id . ':' . $hariIni->toDateString();
                $judul      = 'Sewa melewati batas waktu';
                $pesanPelanggan  = "Sewa {$p->nama_motor} sudah melewati batas ({$tglSel}), terlambat {$telat} hari. Segera kembalikan motor atau hubungi kami.";
                $pesanAdministrator = "Sewa {$p->nama_motor} ({$plat}) oleh {$nama} terlambat {$telat} hari (batas {$tglSel}).";
            }

            if ($p->pelanggan) {
                $n = $notifikasi->kirim($p->pelanggan, $tipe, $kunci, [
                    'judul'      => $judul,
                    'pesan'      => $pesanPelanggan,
                    'payment_id' => $p->id,
                ]);
                $dibuat += (int) $n->wasRecentlyCreated;
            }

            foreach ($administrators as $administrator) {
                $n = $notifikasi->kirim($administrator, $tipe, $kunci, [
                    'judul'      => $judul,
                    'pesan'      => $pesanAdministrator,
                    'payment_id' => $p->id,
                ]);
                $dibuat += (int) $n->wasRecentlyCreated;
            }
        }

        $this->info("Selesai. {$dibuat} notifikasi baru dibuat.");

        return self::SUCCESS;
    }
}