<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Driver extends Model
{
    protected $fillable = [
        'nama',
        'no_hp',
        'kendaraan',
        'plat',
    ];

    /**
     * Satu driver punya banyak pesanan (one to many).
     */
    public function pesanans(): HasMany
    {
        return $this->hasMany(Pesanan::class);
    }
}
