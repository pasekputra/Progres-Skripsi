<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Motor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MotorController extends Controller
{
    public function indeks(Request $request)
    {
        $motor = Motor::with('kategori')
            ->when($request->q, fn ($query, $q) => $query->where(function ($w) use ($q) {
                $w->where('nama', 'like', "%{$q}%")
                  ->orWhere('merk', 'like', "%{$q}%")
                  ->orWhere('plat_nomor', 'like', "%{$q}%");
            }))
            ->when($request->kategori_id, fn ($query, $id) => $query->where('kategori_id', $id))
            ->when($request->status, fn ($query, $s) => $query->where('status', $s))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $kategori = Kategori::orderBy('nama')->get();

        return view('administrator.motor.index', compact('motor', 'kategori'));
    }

    public function buat()
    {
        $kategori = Kategori::orderBy('nama')->get();

        return view('administrator.motor.create', compact('kategori'));
    }

    public function simpan(Request $request)
    {
        $this->rapikanPlat($request);
        $data = $request->validate($this->aturan(), $this->pesan());

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('motor', 'public');
        }

        // status tidak diisi administrator: default 'tersedia' dari migration,
        // selanjutnya berubah otomatis oleh pembayaran & tombol "Tandai Dikembalikan".
        Motor::create($data);

        return redirect()->route('administrator.motor.index')
            ->with('sukses', 'Motor berhasil ditambahkan.');
    }

    public function ubah(Motor $motor)
    {
        $kategori = Kategori::orderBy('nama')->get();

        return view('administrator.motor.edit', compact('motor', 'kategori'));
    }

    public function perbarui(Request $request, Motor $motor)
    {
        $this->rapikanPlat($request);
        $data = $request->validate($this->aturan($motor), $this->pesan());

        if ($request->hasFile('gambar')) {
            if ($motor->gambar) {
                Storage::disk('public')->delete($motor->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('motor', 'public');
        } else {
            unset($data['gambar']); // jangan menimpa gambar lama dengan null
        }

        $motor->update($data);

        return redirect()->route('administrator.motor.index')
            ->with('sukses', 'Data motor berhasil diperbarui.');
    }

    public function hapus(Motor $motor)
    {
        // FK payments.motor_id memakai restrictOnDelete.
        if ($motor->payments()->exists()) {
            return back()->with('gagal', 'Motor tidak bisa dihapus karena sudah memiliki riwayat transaksi.');
        }

        if ($motor->gambar) {
            Storage::disk('public')->delete($motor->gambar);
        }
        $motor->delete();

        return redirect()->route('administrator.motor.index')
            ->with('sukses', 'Motor berhasil dihapus.');
    }

    /** Plat nomor disimpan huruf besar dengan spasi tunggal: "dk 1234 ab" -> "DK 1234 AB". */
    private function rapikanPlat(Request $request): void
    {
        if ($request->filled('plat_nomor')) {
            $request->merge([
                'plat_nomor' => strtoupper(trim(preg_replace('/\s+/', ' ', $request->plat_nomor))),
            ]);
        }
    }

    private function aturan(?Motor $motor = null): array
    {
        return [
            'kategori_id'    => ['required', 'exists:kategori,id'],
            'nama'           => ['required', 'string', 'max:100'],
            'plat_nomor'     => ['required', 'string', 'max:15', Rule::unique('motor', 'plat_nomor')->ignore($motor?->id)],
            'merk'           => ['required', 'string', 'max:50'],
            'cc'             => ['nullable', 'integer', 'min:1', 'max:65535'],
            'tahun_produksi' => ['required', 'integer', 'between:1990,' . (date('Y') + 1)],
            'harga_per_hari' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'deskripsi'      => ['nullable', 'string', 'max:2000'],
            'gambar'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function pesan(): array
    {
        return [
            'required'          => ':attribute wajib diisi.',
            'max'               => ':attribute terlalu panjang / besar.',
            'image'             => 'File harus berupa gambar.',
            'mimes'             => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max'        => 'Ukuran gambar maksimal 2 MB.',
            'between'           => 'Tahun produksi tidak valid.',
            'numeric'           => ':attribute harus berupa angka.',
            'cc.integer'        => 'Kapasitas mesin harus berupa angka.',
            'cc.min'            => 'Kapasitas mesin tidak valid.',
            'cc.max'            => 'Kapasitas mesin terlalu besar.',
            'plat_nomor.unique' => 'Plat nomor ini sudah terdaftar pada unit lain.',
        ];
    }
}