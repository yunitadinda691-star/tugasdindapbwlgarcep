<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lokasi extends Model
{
    protected $fillable = [
        'nama',
        'jarak_km',
    ];

    protected $casts = [
        'jarak_km' => 'float',
    ];

    /**
     * Pesanan yang dijemput dari lokasi ini.
     */
    public function pesananJemput(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'jemput_id');
    }

    /**
     * Pesanan yang diantar ke lokasi ini.
     */
    public function pesananTujuan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'tujuan_id');
    }
}
