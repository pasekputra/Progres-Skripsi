<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Motor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MotorSeeder extends Seeder
{
    /**
     * Mengisi data contoh motor.
     * Pastikan KategoriSeeder dijalankan lebih dulu.
     */
    public function run(): void
    {
        $kategori = Kategori::pluck('id', 'nama');

        // [kategori, nama, merk, cc, tahun, harga_per_hari, status, deskripsi]
        $daftarMotor = [
            // ---------- Matic ----------
            ['Matic', 'Honda BeAT', 'Honda', 110, 2023, 70000, 'tersedia', 'Matic ringan dan irit untuk keliling kota.'],
            ['Matic', 'Honda BeAT Street', 'Honda', 110, 2022, 75000, 'tersedia', 'Matic lincah dengan tampilan sporty.'],
            ['Matic', 'Honda Genio', 'Honda', 110, 2022, 75000, 'tersedia', 'Matic ringkas dan mudah dikendarai.'],
            ['Matic', 'Honda Scoopy', 'Honda', 110, 2023, 85000, 'disewa', 'Matic bergaya retro, favorit wisatawan.'],
            ['Matic', 'Honda Vario 125', 'Honda', 125, 2022, 90000, 'tersedia', 'Matic irit dengan bagasi lega.'],
            ['Matic', 'Honda Vario 160', 'Honda', 160, 2023, 110000, 'tersedia', 'Matic bertenaga untuk harian maupun jarak jauh.'],
            ['Matic', 'Honda Stylo 160', 'Honda', 160, 2024, 125000, 'tersedia', 'Matic klasik modern dengan mesin 160cc.'],
            ['Matic', 'Yamaha Fazzio', 'Yamaha', 125, 2023, 85000, 'tersedia', 'Matic stylish dan nyaman untuk santai.'],
            ['Matic', 'Yamaha Grand Filano', 'Yamaha', 125, 2023, 100000, 'tersedia', 'Matic elegan dengan bagasi luas.'],
            ['Matic', 'Yamaha Aerox 155', 'Yamaha', 155, 2023, 130000, 'disewa', 'Matic sporty dengan akselerasi responsif.'],
            ['Matic', 'Yamaha NMAX 155', 'Yamaha', 155, 2023, 150000, 'tersedia', 'Skutik besar, nyaman untuk berboncengan.'],
            ['Matic', 'Honda PCX 160', 'Honda', 160, 2023, 150000, 'tersedia', 'Matic premium yang nyaman untuk perjalanan jauh.'],
            ['Matic', 'Honda ADV 160', 'Honda', 160, 2023, 175000, 'tersedia', 'Skutik bergaya petualang.'],
            ['Matic', 'Yamaha XMAX 250', 'Yamaha', 250, 2023, 300000, 'tersedia', 'Skutik 250cc untuk touring.'],
            ['Matic', 'Honda Forza 250', 'Honda', 250, 2022, 350000, 'tersedia', 'Skutik premium 250cc yang nyaman.'],

         

            // ---------- Sport ----------
            ['Sport', 'Honda CBR150R', 'Honda', 150, 2022, 250000, 'tersedia', 'Motor sport dengan tampilan agresif.'],

            // ---------- Trail ----------
            ['Trail', 'Honda CRF150L', 'Honda', 150, 2022, 220000, 'tersedia', 'Motor trail untuk jalur menanjak.'],
            ['Trail', 'Kawasaki KLX 150', 'Kawasaki', 150, 2022, 220000, 'tersedia', 'Motor trail ringan untuk medan kurang rata.'],
        ];

        foreach ($daftarMotor as $i => [$kat, $nama, $merk, $cc, $tahun, $harga, $status, $deskripsi]) {
            Motor::updateOrCreate(
                ['plat_nomor' => 'DK ' . (1001 + $i) . ' XX'],
                [
                    'kategori_id'    => $kategori[$kat],
                    'nama'           => $nama,
                    'merk'           => $merk,
                    'cc'             => $cc,
                    'tahun_produksi' => $tahun,
                    'harga_per_hari' => $harga,
                    'gambar'         => Str::slug($nama) . '.jpg',
                    'deskripsi'      => $deskripsi,
                    'status'         => $status,
                ]
            );
        }
    }
}