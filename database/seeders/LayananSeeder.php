<?php

namespace Database\Seeders;

use App\Models\Layanan;
use Illuminate\Database\Seeder;

class LayananSeeder extends Seeder
{
    /**
     * Jenis layanan dan tarif awal. Tarif bisa diubah di halaman Pengaturan.
     */
    public function run(): void
    {
        $items = [
            ['kode' => 'orang', 'nama' => 'Antar jemput', 'tarif_dasar' => 5000, 'km_dasar' => 5, 'tarif_per_km' => 2000],
            ['kode' => 'barang', 'nama' => 'Antar barang', 'tarif_dasar' => 5000, 'km_dasar' => 5, 'tarif_per_km' => 2000],
            ['kode' => 'makanan', 'nama' => 'Titip beli makanan', 'tarif_dasar' => 5000, 'km_dasar' => 5, 'tarif_per_km' => 2000, 'tarif_per_tempat' => 3000],
            ['kode' => 'sewa', 'nama' => 'Sewa motor', 'tarif_per_jam' => 15000],
        ];

        foreach ($items as $item) {
            Layanan::create($item);
        }
    }
}
