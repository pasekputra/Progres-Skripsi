<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Model untuk tabel `administrator`.
 */
class Administrator extends Authenticatable
{
    use Notifiable;

    protected $table = 'administrator';

    protected $fillable = [
        'username',
        'password',
        'token',
    ];

    protected $hidden = [
        'password',
        'token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed', // otomatis di-hash saat disimpan
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi notifikasi (memakai tabel `notifikasi` dengan kolom berbahasa Indonesia)
    |--------------------------------------------------------------------------
    */
public function notifications()
{
    return $this->morphMany(Notifikasi::class, 'notifiable')->latest();
}

public function unreadNotifications()
{
    return $this->notifications()->whereNull('dibaca_pada');
}
}