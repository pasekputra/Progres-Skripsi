<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MotorController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\NotifikasiController;
use App\Http\Controllers\SewaController;
use App\Http\Controllers\XenditWebhookController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\UserProfilController;
use App\Http\Controllers\UserNotifikasiController;
use Illuminate\Support\Facades\Route;


// Redirect 'login' ke admin login (untuk Laravel auth middleware)
Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::prefix('putriayurentbike/admin')->group(function () {

    // Tanpa login
    Route::get('/login', [AuthController::class, 'login'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'proseslogin'])->name('admin.login.proses');
    // Route::get('/register', [AuthController::class, 'daftar'])->name('admin.register');

    // Wajib login admin
    Route::middleware(['auth:admin'])->group(function () {

        Route::get('/logout', [AuthController::class, 'logout'])->name('admin.logout');
        Route::get('/dashboard', [DashboardController::class, 'tampilkan'])->name('admin.dashboard');

        Route::prefix('motor')->name('admin.motor.')->group(function () {
            Route::get('/', [MotorController::class, 'indeks'])->name('index');
            Route::get('buat', [MotorController::class, 'buat'])->name('create');
            Route::post('/', [MotorController::class, 'simpan'])->name('store');
            Route::get('{motor}/ubah', [MotorController::class, 'ubah'])->name('edit');
            Route::put('{motor}', [MotorController::class, 'perbarui'])->name('update');
            Route::delete('{motor}', [MotorController::class, 'hapus'])->name('destroy');
        });

        Route::prefix('kategori')->name('admin.kategori.')->group(function () {
            Route::get('/', [KategoriController::class, 'indeks'])->name('index');
            Route::post('/', [KategoriController::class, 'simpan'])->name('store');
            Route::get('{kategori}/ubah', [KategoriController::class, 'ubah'])->name('edit');
            Route::put('{kategori}', [KategoriController::class, 'perbarui'])->name('update');
            Route::delete('{kategori}', [KategoriController::class, 'hapus'])->name('destroy');
        });

        Route::prefix('pelanggan')->group(function () {
            Route::get('/', [PelangganController::class, 'indeks'])->name('admin.pelanggan.index');
            Route::get('detail/{id}', [PelangganController::class, 'tampilkan'])->name('admin.pelanggan.show');
        });

        Route::prefix('transaksi')->name('admin.transaksi.')->group(function () {
            Route::get('/', [TransaksiController::class, 'indeks'])->name('index');
            Route::get('{transaksi}', [TransaksiController::class, 'tampilkan'])->whereNumber('transaksi')->name('show');
            Route::post('{transaksi}/kembalikan', [TransaksiController::class, 'kembalikan'])->whereNumber('transaksi')->name('kembalikan');
        });

    Route::prefix('profil')->name('admin.profil.')->group(function () {
    Route::get('edit', [ProfilController::class, 'edit'])->name('edit');
    Route::put('password', [ProfilController::class, 'ubahPassword'])->name('password');
});


        Route::prefix('laporan')->name('admin.laporan.')->group(function () {
    Route::get('/', [LaporanController::class, 'indeks'])->name('index');
    Route::get('unduh', [LaporanController::class, 'unduh'])->name('unduh');
});


        Route::prefix('notifikasi')->name('admin.notifikasi.')->group(function () {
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
        Route::get('/login', [UserController::class, 'login'])->name('user.auth.login');
        Route::post('/login', [UserAuthController::class, 'proses'])->name('user.auth.login.proses');
        Route::get('/register', [UserController::class, 'register'])->name('user.auth.register');
        Route::post('/register', [UserAuthController::class, 'simpan'])->name('user.auth.register.proses');
    });

    // Publik
    Route::get('/', [UserController::class, 'beranda'])->name('beranda');
    Route::get('/tentang', [UserController::class, 'tentang'])->name('tentang');
    Route::get('/kontak', [UserController::class, 'kontak'])->name('kontak');

    Route::get('/motor', [UserController::class, 'motor'])->name('user.motor');
    Route::get('/motor/{id}', [UserController::class, 'motorDetail'])->whereNumber('id')->name('user.motor.detail');

    // Wajib login pelanggan
    Route::middleware('auth')->group(function () {
        Route::get('/sewa/{motor}', [SewaController::class, 'create'])->whereNumber('motor')->name('sewa.create');
        Route::post('/sewa/{motor}', [SewaController::class, 'store'])->whereNumber('motor')->name('sewa.store');
        Route::get('/riwayat', [SewaController::class, 'riwayat'])->name('sewa.riwayat');

        Route::get('/profil', [UserProfilController::class, 'edit'])->name('user.profil.edit');
        Route::put('/profil', [UserProfilController::class, 'perbarui'])->name('user.profil.update');
        Route::put('/profil/password', [UserProfilController::class, 'ubahPassword'])->name('user.profil.password');

        Route::get('/notifikasi', [UserNotifikasiController::class, 'indeks'])->name('user.notifikasi');
        Route::post('/notifikasi/baca-semua', [UserNotifikasiController::class, 'bacaSemua'])->name('user.notifikasi.baca-semua');
        Route::post('/notifikasi/{id}/baca', [UserNotifikasiController::class, 'baca'])->whereUuid('id')->name('user.notifikasi.baca');
    });
});

Route::post('/logout', [UserAuthController::class, 'keluar'])
    ->middleware('auth')->name('user.auth.logout');

// Callback Xendit (tanpa login, dikecualikan dari CSRF di bootstrap/app.php)
Route::post('/xendit/webhook', [XenditWebhookController::class, 'handle'])->name('xendit.webhook');