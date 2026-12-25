<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Lokasi;

class BerandaController extends Controller
{
    /**
     * Halaman depan untuk pelanggan, tidak perlu login.
     */
    public function index()
    {
        $layanans = Layanan::orderBy('id')->get();
        $lokasis = Lokasi::orderBy('jarak_km')->get();

        // Nomor admin dalam format WhatsApp, contoh: 6283846365641
        $nomorAdmin = '62'.substr($this->rapikanHp(config('garcep.admin_hp')), 1);

        return view('beranda', compact('layanans', 'lokasis', 'nomorAdmin'));
    }
}
