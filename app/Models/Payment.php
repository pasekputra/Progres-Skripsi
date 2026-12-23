<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model untuk tabel `payments` (transaksi sewa motor).
 */
class Payment extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_SUCCESS = 'success';
    public const STATUS_FAILED  = 'failed';
    public const STATUS_EXPIRED = 'expired';
    public const STATUS_SELESAI = 'selesai';

    protected $table = 'payments';

    protected $fillable = [
        'pelanggan_id',
        'motor_id',
        'nama_motor',
        'tanggal_mulai',
        'tanggal_selesai',
        'total_hari',
        'jumlah',
        'status',
        'id_xendit',
        'invoice_url',
        'metode_pembayaran',
         'dikembalikan_pada',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai'   => 'date',
            'tanggal_selesai' => 'date',
            'total_hari'      => 'integer',
            'jumlah'          => 'decimal:2',
            'dikembalikan_pada' => 'datetime',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi
    |--------------------------------------------------------------------------
    */

    /** Pembayaran dimiliki oleh satu pelanggan. */
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    /** Pembayaran merujuk ke satu motor. */
    public function motor()
    {
        return $this->belongsTo(Motor::class, 'motor_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Scope & helper
    |--------------------------------------------------------------------------
    */

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeSukses($query)
    {
        return $query->where('status', self::STATUS_SUCCESS);
    }

    public function isSukses(): bool
    {
        return $this->status === self::STATUS_SUCCESS;
    }

        /** "BANK_TRANSFER BCA" → "Virtual Account BCA", "QR_CODE QRIS" → "QRIS". */
    public function getMetodeLabelAttribute(): ?string
    {
        if (! $this->metode_pembayaran) {
            return null;
        }

        $bagian = preg_split('/\s+/', trim($this->metode_pembayaran), 2);
        $metode = $bagian[0] ?? '';
        $kanal  = $bagian[1] ?? '';

        return match ($metode) {
            'BANK_TRANSFER' => trim('Virtual Account ' . $kanal),
            'QR_CODE'       => 'QRIS',
            'EWALLET'       => trim('E-Wallet ' . $kanal),
            'RETAIL_OUTLET' => trim('Gerai ritel ' . $kanal),
            'CREDIT_CARD'   => 'Kartu kredit',
            default         => trim(str_replace('_', ' ', $metode) . ' ' . $kanal),
        };
    }
}