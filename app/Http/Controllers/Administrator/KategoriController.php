<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    public function indeks()
    {
        $kategori = Kategori::withCount('motor')->orderBy('nama')->get();

        return view('administrator.kategori.index', compact('kategori'));
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:50', 'unique:kategori,nama'],
        ], $this->pesan());

        Kategori::create($data);

        return redirect()->route('administrator.kategori.index')
            ->with('sukses', 'Kategori berhasil ditambahkan.');
    }

    public function ubah(Kategori $kategori)
    {
        return view('administrator.kategori.edit', compact('kategori'));
    }

    public function perbarui(Request $request, Kategori $kategori)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:50', Rule::unique('kategori', 'nama')->ignore($kategori->id)],
        ], $this->pesan());

        $kategori->update($data);

        return redirect()->route('administrator.kategori.index')
            ->with('sukses', 'Kategori berhasil diperbarui.');
    }

    public function hapus(Kategori $kategori)
    {
        // FK motor.kategori_id memakai restrictOnDelete, jadi cek dulu agar tidak error SQL.
        if ($kategori->motor()->exists()) {
            return back()->with('gagal', 'Kategori tidak bisa dihapus karena masih dipakai oleh data motor.');
        }

        $kategori->delete();

        return redirect()->route('administrator.kategori.index')
            ->with('sukses', 'Kategori berhasil dihapus.');
    }

    private function pesan(): array
    {
        return [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.max'      => 'Nama kategori maksimal 50 karakter.',
            'nama.unique'   => 'Nama kategori sudah ada.',
        ];
    }
}