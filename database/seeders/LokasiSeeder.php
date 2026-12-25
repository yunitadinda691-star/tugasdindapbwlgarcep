<?php

namespace Database\Seeders;

use App\Models\Lokasi;
use Illuminate\Database\Seeder;

class LokasiSeeder extends Seeder
{
    /**
     * Lokasi dan jaraknya dari kampus Tuntungan (km). Jaraknya masih perkiraan.
     */
    public function run(): void
    {
        $items = [
            ['nama' => 'Fakultas Saintek', 'jarak_km' => 0.5],
            ['nama' => 'FIS', 'jarak_km' => 0.5],
            ['nama' => 'FEBI', 'jarak_km' => 0.5],
            ['nama' => 'Kos sekitar kampus', 'jarak_km' => 1],
            ['nama' => 'Simpang Tuntungan', 'jarak_km' => 5],
            ['nama' => 'Terminal bus Fly Over', 'jarak_km' => 10],
            ['nama' => 'Stasiun Kereta Api', 'jarak_km' => 18],
            ['nama' => 'Terminal bus Amplas', 'jarak_km' => 18],
            ['nama' => 'Pancing', 'jarak_km' => 22],
        ];

        foreach ($items as $item) {
            Lokasi::create($item);
        }
    }
}
