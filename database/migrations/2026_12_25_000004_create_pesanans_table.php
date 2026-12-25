<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();
            $table->string('nama_pelanggan', 100);
            $table->string('hp_pelanggan', 20);

            // Relasi ke tabel lain. restrictOnDelete: data yang masih dipakai pesanan tidak bisa dihapus.
            $table->foreignId('layanan_id')->constrained('layanans')->restrictOnDelete();
            $table->foreignId('driver_id')->constrained('drivers')->restrictOnDelete();
            $table->foreignId('jemput_id')->constrained('lokasis')->restrictOnDelete();
            $table->foreignId('tujuan_id')->nullable()->constrained('lokasis')->restrictOnDelete(); // kosong untuk sewa motor

            $table->text('rincian')->nullable(); // daftar makanan atau isi barang
            $table->string('catatan', 200)->nullable();
            $table->decimal('jarak_km', 5, 1)->nullable();
            $table->unsignedInteger('jumlah_tempat')->nullable();
            $table->unsignedInteger('durasi_jam')->nullable();
            $table->enum('metode_bayar', ['tunai', 'qris', 'transfer'])->default('tunai');
            $table->unsignedInteger('ongkos');
            $table->unsignedInteger('belanja')->nullable(); // harga makanan sesuai struk
            $table->enum('status', ['berjalan', 'selesai', 'dibatalkan'])->default('berjalan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
