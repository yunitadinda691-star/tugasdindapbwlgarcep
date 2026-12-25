<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Hapus pesanan dan driver contoh dari versi sebelumnya. Data asli tidak ikut terhapus.
     */
    public function up(): void
    {
        DB::table('pesanans')
            ->whereIn('nama_pelanggan', ['Rani Contoh', 'Fajar Contoh', 'Salsa Contoh'])
            ->delete();

        DB::table('drivers')
            ->whereIn('nama', ['Bagas Contoh', 'Dimas Contoh', 'Yoga Contoh'])
            ->whereNotIn('id', DB::table('pesanans')->select('driver_id'))
            ->delete();
    }

    /**
     * Data contoh tidak dikembalikan.
     */
    public function down(): void
    {
        //
    }
};
