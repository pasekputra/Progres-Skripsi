<?php

use App\Http\Controllers\Administrator\AuthController;
use App\Http\Controllers\Administrator\DashboardController;
use App\Http\Controllers\Administrator\MotorController;
use App\Http\Controllers\Administrator\KategoriController;
use App\Http\Controllers\Administrator\PelangganController as AdministratorPelangganController;
use App\Http\Controllers\Administrator\TransaksiController;
use App\Http\Controllers\Administrator\ProfilController;
use App\Http\Controllers\Administrator\LaporanController;
use App\Http\Controllers\Administrator\NotifikasiController;
use App\Http\Controllers\SewaController;
use App\Http\Controllers\XenditWebhookController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PelangganAuthController;
use App\Http\Controllers\PelangganProfilController;
use App\Http\Controllers\PelangganNotifikasiController;
use Illuminate\Support\Facades\Route;


// Redirect 'login' ke administrator login (untuk Laravel auth middleware)
Route::get('/login', function () {
    return redirect()->route('administrator.login');
})->name('login');


/*
|--------------------------------------------------------------------------
| ADMINISTRATOR
|--------------------------------------------------------------------------
*/
Route::prefix('putriayurentbike/administrator')->group(function () {

    // Tanpa login
    Route::get('/login', [AuthController::class, 'login'])->name('administrator.login');
    Route::post('/login', [AuthController::class, 'proseslogin'])->name('administrator.login.proses');
    // Route::get('/register', [AuthController::class, 'daftar'])->name('administrator.register');

    // Wajib login administrator
    Route::middleware(['auth:administrator'])->group(function () {

        Route::get('/logout', [AuthController::class, 'logout'])->name('administrator.logout');
        Route::get('/dashboard', [DashboardController::class, 'tampilkan'])->name('administrator.dashboard');

        Route::prefix('motor')->name('administrator.motor.')->group(function () {
            Route::get('/', [MotorController::class, 'indeks'])->name('index');
            Route::get('buat', [MotorController::class, 'buat'])->name('create');
            Route::post('/', [MotorController::class, 'simpan'])->name('store');
            Route::get('{motor}/ubah', [MotorController::class, 'ubah'])->name('edit');
            Route::put('{motor}', [MotorController::class, 'perbarui'])->name('update');
            Route::delete('{motor}', [MotorController::class, 'hapus'])->name('destroy');
        });

        Route::prefix('kategori')->name('administrator.kategori.')->group(function () {
            Route::get('/', [KategoriController::class, 'indeks'])->name('index');
            Route::post('/', [KategoriController::class, 'simpan'])->name('store');
            Route::get('{kategori}/ubah', [KategoriController::class, 'ubah'])->name('edit');
            Route::put('{kategori}', [KategoriController::class, 'perbarui'])->name('update');
            Route::delete('{kategori}', [KategoriController::class, 'hapus'])->name('destroy');
        });

        Route::prefix('pelanggan')->group(function () {
            Route::get('/', [AdministratorPelangganController::class, 'indeks'])->name('administrator.pelanggan.index');
            Route::get('detail/{id}', [AdministratorPelangganController::class, 'tampilkan'])->name('administrator.pelanggan.show');
        });

        Route::prefix('transaksi')->name('administrator.transaksi.')->group(function () {
            Route::get('/', [TransaksiController::class, 'indeks'])->name('index');
            Route::get('{transaksi}', [TransaksiController::class, 'tampilkan'])->whereNumber('transaksi')->name('show');
            Route::post('{transaksi}/kembalikan', [TransaksiController::class, 'kembalikan'])->whereNumber('transaksi')->name('kembalikan');
        });

    Route::prefix('profil')->name('administrator.profil.')->group(function () {
    Route::get('edit', [ProfilController::class, 'edit'])->name('edit');
    Route::put('password', [ProfilController::class, 'ubahPassword'])->name('password');
});


        Route::prefix('laporan')->name('administrator.laporan.')->group(function () {
    Route::get('/', [LaporanController::class, 'indeks'])->name('index');
    Route::get('unduh', [LaporanController::class, 'unduh'])->name('unduh');
});


        Route::prefix('notifikasi')->name('administrator.notifikasi.')->group(function () {
            Route::get('/', [NotifikasiController::class, 'indeks'])->name('index');
            Route::post('baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('baca-semua');
            Route::post('{id}/baca', [NotifikasiController::class, 'baca'])->whereUuid('id')->name('baca');
        });

});
    });



/*
|--------------------------------------------------------------------------
| PELANGGAN
|--------------------------------------------------------------------------
*/
Route::prefix('/putriayurentbike')->group(function () {

    // Hanya untuk tamu (belum login)
    Route::middleware('guest')->group(function () {
        Route::get('/login', [PelangganController::class, 'login'])->name('pelanggan.auth.login');
        Route::post('/login', [PelangganAuthController::class, 'proses'])->name('pelanggan.auth.login.proses');
        Route::get('/register', [PelangganController::class, 'register'])->name('pelanggan.auth.register');
        Route::post('/register', [PelangganAuthController::class, 'simpan'])->name('pelanggan.auth.register.proses');
    });

    // Publik
    Route::get('/', [PelangganController::class, 'beranda'])->name('beranda');
    Route::get('/tentang', [PelangganController::class, 'tentang'])->name('tentang');
    Route::get('/kontak', [PelangganController::class, 'kontak'])->name('kontak');
    Route::view('syarat-ketentuan', 'pelanggan.syarat')->name('syarat');

    Route::get('/motor', [PelangganController::class, 'motor'])->name('pelanggan.motor');
    Route::get('/motor/{id}', [PelangganController::class, 'motorDetail'])->whereNumber('id')->name('pelanggan.motor.detail');

    // Wajib login pelanggan
    Route::middleware('auth')->group(function () {
        Route::get('/sewa/{motor}', [SewaController::class, 'create'])->whereNumber('motor')->name('sewa.create');
        Route::post('/sewa/{motor}', [SewaController::class, 'store'])->whereNumber('motor')->name('sewa.store');
        Route::get('sewa/{payment}/invoice', [SewaController::class, 'invoice'])->name('sewa.invoice');
        Route::get('sewa/{payment}/invoice/unduh', [SewaController::class, 'unduhInvoice'])->name('sewa.invoice.unduh');
        Route::get('/riwayat', [SewaController::class, 'riwayat'])->name('sewa.riwayat');

        Route::get('/profil', [PelangganProfilController::class, 'edit'])->name('pelanggan.profil.edit');
        Route::put('/profil', [PelangganProfilController::class, 'perbarui'])->name('pelanggan.profil.update');
        Route::put('/profil/password', [PelangganProfilController::class, 'ubahPassword'])->name('pelanggan.profil.password');

        Route::get('/notifikasi', [PelangganNotifikasiController::class, 'indeks'])->name('pelanggan.notifikasi');
        Route::post('/notifikasi/baca-semua', [PelangganNotifikasiController::class, 'bacaSemua'])->name('pelanggan.notifikasi.baca-semua');
        Route::post('/notifikasi/{id}/baca', [PelangganNotifikasiController::class, 'baca'])->whereUuid('id')->name('pelanggan.notifikasi.baca');
    });
});

Route::post('/logout', [PelangganAuthController::class, 'keluar'])
    ->middleware('auth')->name('pelanggan.auth.logout');

// Callback Xendit (tanpa login, dikecualikan dari CSRF di bootstrap/app.php)
Route::post('/xendit/webhook', [XenditWebhookController::class, 'handle'])->name('xendit.webhook');