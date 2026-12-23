<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

/**
 * Kontrol profil administrator: lihat informasi akun dan ubah password sendiri.
 */
class ProfilController extends Controller
{
    public function edit(Request $request)
    {
        return view('administrator.profil.edit', ['administrator' => $request->user('administrator')]);
    }

    public function ubahPassword(Request $request)
    {
        $request->validate([
            'password_lama' => ['required', 'current_password:administrator'],
            'password'      => ['required', 'confirmed', Password::min(8), 'different:password_lama'],
        ], [
            'password_lama.required'         => 'Password lama wajib diisi.',
            'password_lama.current_password' => 'Password lama salah.',
            'password.required'              => 'Password baru wajib diisi.',
            'password.confirmed'             => 'Konfirmasi password tidak sama.',
            'password.min'                   => 'Password baru minimal 8 karakter.',
            'password.different'             => 'Password baru harus berbeda dari password lama.',
        ]);

        $administrator = $request->user('administrator');

        // forceFill + nama kolom dari model: tidak bergantung pada $fillable.
        $administrator->forceFill([
            $administrator->getAuthPasswordName() => Hash::make($request->password),
        ])->save();

        return redirect()->route('administrator.profil.edit')
            ->with('sukses', 'Password berhasil diubah.');
    }
}