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
        Schema::create('layanans', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique(); // orang, barang, makanan, sewa
            $table->string('nama', 60);
            $table->unsignedInteger('tarif_dasar')->default(0);
            $table->unsignedInteger('km_dasar')->default(0); // km yang sudah termasuk tarif dasar
            $table->unsignedInteger('tarif_per_km')->default(0);
            $table->unsignedInteger('tarif_per_tempat')->default(0); // khusus titip makanan
            $table->unsignedInteger('tarif_per_jam')->default(0); // khusus sewa motor
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('layanans');
    }
};
