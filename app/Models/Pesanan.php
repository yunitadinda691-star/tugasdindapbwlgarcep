<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pesanan extends Model
{
    protected $fillable = [
        'kode',
        'nama_pelanggan',
        'hp_pelanggan',
        'layanan_id',
        'driver_id',
        'jemput_id',
        'tujuan_id',
        'rincian',
        'catatan',
        'jarak_km',
        'jumlah_tempat',
        'durasi_jam',
        'metode_bayar',
        'ongkos',
        'belanja',
        'status',
    ];

    protected $casts = [
        'jarak_km' => 'float',
        'ongkos' => 'integer',
        'belanja' => 'integer',
    ];

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    /**
     * Lokasi jemput dan tujuan sama-sama mengambil data dari tabel lokasis.
     */
    public function jemput(): BelongsTo
    {
        return $this->belongsTo(Lokasi::class, 'jemput_id');
    }

    public function tujuan(): BelongsTo
    {
        return $this->belongsTo(Lokasi::class, 'tujuan_id');
    }
}
