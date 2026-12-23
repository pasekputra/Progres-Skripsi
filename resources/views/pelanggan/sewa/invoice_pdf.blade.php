
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @page {
            margin: 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #334155;
            background-color: #ffffff;
            margin: 0;
            padding: 0;
        }

        .invoice {
            border: 1px solid #e2e8f0;
            padding: 25px;
        }

        .header {
            width: 100%;
            border-bottom: 3px solid #f59e0b;
            padding-bottom: 18px;
            margin-bottom: 25px;
        }

        .header td {
            border: none;
            padding: 0;
            vertical-align: middle;
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
            color: #0f172a;
        }

        .brand span {
            color: #f59e0b;
        }

        .subtitle {
            font-size: 10px;
            color: #64748b;
            margin-top: 5px;
        }

        .invoice-title {
            text-align: right;
            font-size: 20px;
            font-weight: bold;
            color: #0f172a;
        }

        .invoice-number {
            text-align: right;
            color: #64748b;
            font-size: 10px;
            margin-top: 5px;
        }

        .status {
            display: inline-block;
            background-color: #dcfce7;
            color: #15803d;
            padding: 6px 12px;
            font-size: 10px;
            font-weight: bold;
            border-radius: 4px;
            margin-top: 8px;
        }

        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #0f172a;
            margin-bottom: 12px;
        }

        .details {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .details td {
            padding: 12px 10px;
            border-bottom: 1px solid #e2e8f0;
        }

        .details td:first-child {
            color: #64748b;
            width: 40%;
        }

        .details td.isi {
            text-align: right;
            font-weight: bold;
            color: #1e293b;
        }

        .total-box {
            background-color: #0f172a;
            padding: 16px;
            margin-top: 20px;
        }

        .total-box table {
            width: 100%;
        }

        .total-box td {
            border: none;
            color: #ffffff;
            padding: 5px 0;
        }

        .total-label {
            font-size: 12px;
            font-weight: bold;
        }

        .total-price {
            text-align: right;
            font-size: 19px;
            font-weight: bold;
            color: #fbbf24 !important;
        }

        .footer {
            margin-top: 35px;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            color: #64748b;
            font-size: 9px;
            line-height: 1.8;
        }

        .footer strong {
            color: #0f172a;
        }
    </style>
</head>
<body>

    <div class="invoice">

        <!-- Header -->
        <table class="header">
            <tr>
                <td>
                    <div class="brand">
                        PUTRI AYU <span>RENT</span>
                    </div>
                    <div class="subtitle">
                        Motorcycle Rental Service
                    </div>
                </td>
                <td>
                    <div class="invoice-title">INVOICE</div>
                    <div class="invoice-number">
                        #INV-{{ str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}
                    </div>
                    <div class="invoice-number">
                        <span class="status">LUNAS</span>
                    </div>
                </td>
            </tr>
        </table>

        <!-- Customer Details -->
        <div class="section-title">
            DETAIL TRANSAKSI
        </div>

        <table class="details">
            <tr>
                <td>Nama Penyewa</td>
                <td class="isi">
                    {{ auth('web')->user()->nama }}
                </td>
            </tr>

            <tr>
                <td>Nama Motor</td>
                <td class="isi">
                    {{ $payment->nama_motor }}
                </td>
            </tr>

            <tr>
                <td>Nomor Plat</td>
                <td class="isi">
                    {{ $payment->motor?->plat_nomor ?? '-' }}
                </td>
            </tr>

            <tr>
                <td>Tanggal Penyewaan</td>
                <td class="isi">
                    {{ $payment->tanggal_mulai->format('d/m/Y') }}
                    -
                    {{ $payment->tanggal_selesai->format('d/m/Y') }}
                </td>
            </tr>

            <tr>
                <td>Lama Penyewaan</td>
                <td class="isi">
                    {{ $payment->total_hari }} Hari
                </td>
            </tr>

            <tr>
                <td>Metode Pembayaran</td>
                <td class="isi">
                    {{ $payment->metode_label ?? '-' }}
                </td>
            </tr>
        </table>

        <!-- Total Payment -->
        <div class="total-box">
            <table>
                <tr>
                    <td class="total-label">
                        TOTAL PEMBAYARAN
                    </td>
                    <td class="total-price">
                        Rp {{ number_format($payment->jumlah, 0, ',', '.') }}
                    </td>
                </tr>
            </table>
        </div>

        <!-- Footer -->
        <div class="footer">
            <strong>Terima kasih telah menggunakan layanan Putri Ayu Rent.</strong>
            <br>
            Invoice ini merupakan bukti pembayaran resmi transaksi penyewaan kendaraan.
            <br>
            Simpan invoice ini sebagai bukti transaksi Anda.
        </div>

    </div>

</body>
</html>
