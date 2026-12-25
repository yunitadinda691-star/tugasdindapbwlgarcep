<?php

namespace Database\Seeders;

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
        // Kalau sudah pernah diisi, jangan diisi dua kali
        if (User::count() > 0) {
            return;
        }

        User::create([
            'name' => 'Admin GarCep',
            'email' => config('garcep.admin_email'),
            'password' => 'admincepgar12300',
        ]);

        $this->call([
            LokasiSeeder::class,
            LayananSeeder::class,
        ]);
    }
}
