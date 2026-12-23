<?php

namespace App\Services;

use App\Models\Notifikasi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class NotifikasiService
{
    /** Buat notifikasi untuk satu penerima (Pelanggan atau Administrator). $kunci mencegah duplikat. */
    public function kirim(Model $penerima, string $tipe, string $kunci, array $data): Notifikasi
    {
        return Notifikasi::firstOrCreate(
            [
                'notifiable_type' => $penerima->getMorphClass(),
                'notifiable_id'   => $penerima->getKey(),
                'kunci'           => $kunci,
            ],
            [
                'id'   => (string) Str::uuid(),
                'tipe' => $tipe,
                'data' => $data,
            ]
        );
    }
}
