<?php

namespace Database\Seeders;

use App\Models\Layanan;
use App\Models\Lokasi;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Isi data awal: akun admin, daftar lokasi, dan tarif layanan.
     * Driver dan pesanan sengaja kosong karena ditambahkan admin lewat web.
     */
    public function run(): void
    {
        // Tiap tabel hanya diisi kalau masih kosong, jadi aman dijalankan berkali-kali
        if (User::count() === 0) {
            User::create([
                'name' => 'Admin GarCep',
                'email' => config('garcep.admin_email'),
                'password' => 'admincepgar12300',
            ]);
        }

        if (Lokasi::count() === 0) {
            $this->call(LokasiSeeder::class);
        }

        if (Layanan::count() === 0) {
            $this->call(LayananSeeder::class);
        }
    }
}
