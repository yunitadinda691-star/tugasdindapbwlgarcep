<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Layanan extends Model
{
    protected $fillable = [
        'kode',
        'nama',
        'tarif_dasar',
        'km_dasar',
        'tarif_per_km',
        'tarif_per_tempat',
        'tarif_per_jam',
    ];

    /**
     * Satu layanan punya banyak pesanan (one to many).
     */
    public function pesanans(): HasMany
    {
        return $this->hasMany(Pesanan::class);
    }
}
