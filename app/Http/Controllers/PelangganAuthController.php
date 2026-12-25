<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class PelangganAuthController extends Controller
{
    public function proses(Request $request)
    {
        $data = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        // 1. Email belum terdaftar
        if (! Pelanggan::where('email', $data['email'])->exists()) {
            return back()
                ->withErrors(['email' => 'Email belum terdaftar. Silakan daftar terlebih dahulu.'])
                ->onlyInput('email');
        }

        // 2. Email dan kata sandi cocok
        if (Auth::guard('web')->attempt($data, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Kembali ke halaman tujuan awal (mis. halaman sewa), kalau tidak ada ke beranda
            $tujuan = $request->session()->pull('url.intended');

if ($tujuan && ! str_contains($tujuan, '/administrator')) {
    return redirect()->to($tujuan);
}

return redirect()->route('beranda');
        }

        // 3. Email terdaftar, tetapi kata sandi salah
        return back()
            ->withErrors(['password' => 'Kata sandi salah.'])
            ->onlyInput('email');
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'regex:/^[\pL\s.\'-]+$/u'],
            'email'    => ['required', 'email', 'max:100', 'unique:pelanggan,email'],
            'whatsapp' => ['required', 'regex:/^(\+?62|0)8[0-9]{8,12}$/'],
            'alamat'   => ['required', 'string', 'max:500'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'nama.regex' => 'Nama hanya boleh berisi huruf, spasi, titik, tanda petik, dan strip.',
            'email.unique'       => 'Email sudah terdaftar.',
            'whatsapp.regex'     => 'Nomor WhatsApp tidak valid (contoh: 081234567890).',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
        ]);

        // Simpan nomor dalam format 62xxxxxxxxxx
        $wa = preg_replace('/\D/', '', $data['whatsapp']);
        if (str_starts_with($wa, '0')) {
            $wa = '62' . substr($wa, 1);
        }

        Pelanggan::create([
            'nama'     => $data['nama'],
            'email'    => $data['email'],
            'whatsapp' => $wa,
            'alamat'   => $data['alamat'],
            'password' => $data['password'], // di-hash otomatis oleh cast
        ]);

        // Tidak login otomatis: arahkan ke halaman login.
        // Jangan regenerate session di sini agar URL tujuan awal (intended) tetap tersimpan.
        return redirect()->route('pelanggan.auth.login')
            ->with('sukses', 'Akun berhasil dibuat. Silakan masuk.');
    }

    public function keluar(Request $request)
{
    Auth::guard('web')->logout();

    if (Auth::guard('administrator')->check()) {
        // Admin masih login: jangan hapus isi session
        $request->session()->regenerate();
    } else {
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    return redirect()->route('beranda');
}
}