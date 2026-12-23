<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class PelangganProfilController extends Controller
{
    public function edit(Request $request)
    {
        return view('pelanggan.profil.edit', ['pelanggan' => $request->user()]);
    }

    public function perbarui(Request $request)
    {
        $pelanggan = $request->user();
        $emailBerubah = strtolower((string) $request->input('email')) !== strtolower($pelanggan->email);

        $data = $request->validate([
            'email'             => ['required', 'email', 'max:255', Rule::unique('pelanggan', 'email')->ignore($pelanggan->id)],
            'password_sekarang' => $emailBerubah ? ['required', 'current_password'] : ['nullable'],
            'nama'              => ['required', 'string', 'max:100'],
            'whatsapp'          => ['required', 'regex:/^(\+?62|0)8[0-9]{8,12}$/'],
            'alamat'            => ['required', 'string', 'max:500'],
        ], [
            'email.required'                     => 'Email wajib diisi.',
            'email.email'                        => 'Format email tidak valid.',
            'email.unique'                       => 'Email sudah dipakai akun lain.',
            'password_sekarang.required'         => 'Isi kata sandi untuk mengganti email.',
            'password_sekarang.current_password' => 'Kata sandi salah.',
            'nama.required'                      => 'Nama wajib diisi.',
            'whatsapp.required'                  => 'Nomor WhatsApp wajib diisi.',
            'whatsapp.regex'                     => 'Nomor WhatsApp tidak valid (contoh: 081234567890).',
            'alamat.required'                    => 'Alamat wajib diisi.',
        ]);

        // Simpan dalam format 62xxxxxxxxxx
        $wa = preg_replace('/\D/', '', $data['whatsapp']);
        if (str_starts_with($wa, '0')) {
            $wa = '62' . substr($wa, 1);
        }

        $pelanggan->update([
            'email'    => $data['email'],
            'nama'     => $data['nama'],
            'whatsapp' => $wa,
            'alamat'   => $data['alamat'],
        ]);

        return redirect()->route('pelanggan.profil.edit')->with('sukses', 'Profil berhasil diperbarui.');
    }

    public function ubahPassword(Request $request)
    {
        $request->validate([
            'password_lama' => ['required', 'current_password'],
            'password'      => ['required', 'confirmed', Password::min(8)],
        ], [
            'password_lama.required'         => 'Kata sandi lama wajib diisi.',
            'password_lama.current_password' => 'Kata sandi lama salah.',
            'password.required'              => 'Kata sandi baru wajib diisi.',
            'password.confirmed'             => 'Konfirmasi kata sandi tidak sama.',
        ]);

        $request->user()->update(['password' => $request->password]); // di-hash otomatis oleh cast

        return redirect()->route('pelanggan.profil.edit')->with('sukses', 'Kata sandi berhasil diubah.');
    }
}