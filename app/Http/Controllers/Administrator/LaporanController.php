<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class LaporanController extends Controller
{
    /** Status yang dihitung sebagai pendapatan. */
    private const BERBAYAR = [Payment::STATUS_SUCCESS, Payment::STATUS_SELESAI];

    private const LABEL_STATUS = [
        'success' => 'Dibayar',
        'selesai' => 'Selesai',
        'pending' => 'Menunggu',
        'failed'  => 'Gagal',
        'expired' => 'Kedaluwarsa',
    ];

    public function indeks(Request $request)
    {
        [$dari, $sampai, $status] = $this->filter($request);

        $transaksi = $this->query($dari, $sampai, $status)
            ->with(['pelanggan', 'motor'])
            ->latest()
            ->paginate(15)
            ->withQueryString();

        // Ringkasan mengikuti periode saja (tidak terpengaruh filter status).
        $dasar = Payment::whereBetween('created_at', [$dari, $sampai]);

        $ringkasan = [
            'transaksi'  => (clone $dasar)->count(),
            'pendapatan' => (clone $dasar)->whereIn('status', self::BERBAYAR)->sum('jumlah'),
            'disewa'     => (clone $dasar)->where('status', Payment::STATUS_SUCCESS)->count(),
            'selesai'    => (clone $dasar)->where('status', Payment::STATUS_SELESAI)->count(),
            'terlambat'  => (clone $dasar)->where('status', Payment::STATUS_SELESAI)
                                ->whereNotNull('dikembalikan_pada')
                                ->whereRaw('DATE(dikembalikan_pada) > tanggal_selesai')
                                ->count(),
        ];

        return view('administrator.laporan.index', [
            'transaksi' => $transaksi,
            'ringkasan' => $ringkasan,
            'dari'      => $dari->toDateString(),
            'sampai'    => $sampai->toDateString(),
            'status'    => $status,
        ]);
    }

    public function unduh(Request $request)
    {
        [$dari, $sampai, $status] = $this->filter($request);

        $data = $this->query($dari, $sampai, $status)
            ->with(['pelanggan', 'motor'])
            ->oldest()
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Transaksi');

        $labelStatus = match ($status) {
            'berbayar' => 'Dibayar & selesai',
            'semua'    => 'Semua status',
            default    => self::LABEL_STATUS[$status] ?? $status,
        };

        $sheet->setCellValue('A1', 'LAPORAN TRANSAKSI PUTRI AYU RENT BIKE');
        $sheet->setCellValue('A2', 'Periode pemesanan: ' . $dari->format('d/m/Y') . ' - ' . $sampai->format('d/m/Y'));
        $sheet->setCellValue('A3', 'Status: ' . $labelStatus);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        $kolom = [
            'No', 'No. Invoice', 'Tanggal Pesan', 'Pelanggan', 'WhatsApp', 'Motor', 'Plat Nomor', 'CC',
            'Mulai Sewa', 'Selesai Sewa', 'Lama (hari)', 'Total (Rp)', 'Status', 'Metode Bayar', 'Dikembalikan',
        ];
        foreach ($kolom as $i => $judul) {
            $sheet->setCellValue(Coordinate::stringFromColumnIndex($i + 1) . '5', $judul);
        }
        $ujung = Coordinate::stringFromColumnIndex(count($kolom));
        $sheet->getStyle("A5:{$ujung}5")->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F58220']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        $baris = 6;
        $total = 0;

        foreach ($data as $i => $p) {
            $sheet->fromArray([
                $i + 1,
                '#INV-' . str_pad($p->id, 6, '0', STR_PAD_LEFT),
                $p->created_at->format('d/m/Y H:i'),
                $p->pelanggan->nama ?? '-',
                '',
                $p->nama_motor,
                $p->motor->plat_nomor ?? '-',
                $p->motor->cc ?? '-',
                $p->tanggal_mulai->format('d/m/Y'),
                $p->tanggal_selesai->format('d/m/Y'),
                $p->total_hari,
                (float) $p->jumlah,
                self::LABEL_STATUS[$p->status] ?? $p->status,
                $p->metode_pembayaran ?? '-',
                $p->dikembalikan_pada ? $p->dikembalikan_pada->format('d/m/Y H:i') : '-',
            ], null, 'A' . $baris);

            // Nomor WhatsApp disimpan sebagai teks agar tidak berubah menjadi 6,28E+11.
            $sheet->setCellValueExplicit('E' . $baris, (string) ($p->pelanggan->whatsapp ?? '-'), DataType::TYPE_STRING);

            if (in_array($p->status, self::BERBAYAR, true)) {
                $total += (float) $p->jumlah;
            }
            $baris++;
        }

        $sheet->setCellValue('J' . $baris, 'Total pendapatan');
        $sheet->setCellValue('K' . $baris, $total);
        $sheet->getStyle("J{$baris}:K{$baris}")->getFont()->setBold(true);
        $sheet->getStyle("K6:K{$baris}")->getNumberFormat()->setFormatCode('#,##0');

        for ($c = 1; $c <= count($kolom); $c++) {
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($c))->setAutoSize(true);
        }

        $nama = 'laporan-transaksi-' . $dari->format('Ymd') . '-' . $sampai->format('Ymd') . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            (new Xlsx($spreadsheet))->save('php://output');
        }, $nama, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /** Baca & rapikan filter: [dari, sampai, status]. Bawaan: awal bulan sampai hari ini, hanya yang dibayar. */
    private function filter(Request $request): array
    {
        $request->validate([
            'dari'   => ['nullable', 'date'],
            'sampai' => ['nullable', 'date'],
            'status' => ['nullable', 'in:berbayar,semua,success,selesai,pending,failed,expired'],
        ]);

        $dari   = $request->filled('dari')   ? Carbon::parse($request->dari)->startOfDay()   : today()->startOfMonth();
        $sampai = $request->filled('sampai') ? Carbon::parse($request->sampai)->endOfDay() : today()->endOfDay();

        if ($sampai->lt($dari)) {
            [$dari, $sampai] = [$sampai->copy()->startOfDay(), $dari->copy()->endOfDay()];
        }

        return [$dari, $sampai, $request->input('status', 'berbayar')];
    }

    private function query(Carbon $dari, Carbon $sampai, string $status): Builder
    {
        return Payment::query()
            ->whereBetween('created_at', [$dari, $sampai])
            ->when($status === 'berbayar', fn ($q) => $q->whereIn('status', self::BERBAYAR))
            ->when(! in_array($status, ['berbayar', 'semua'], true), fn ($q) => $q->where('status', $status));
    }
}