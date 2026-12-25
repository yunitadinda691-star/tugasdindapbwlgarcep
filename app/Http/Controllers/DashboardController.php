<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Pesanan;

class DashboardController extends Controller
{
    /**
     * Ringkasan: pesanan hari ini, ongkos masuk, jumlah driver, dan grafik 14 hari.
     */
    public function index()
    {
        $pesananHariIni = Pesanan::whereDate('created_at', today())->count();
        $ongkosHariIni = Pesanan::whereDate('created_at', today())->where('status', 'selesai')->sum('ongkos');
        $jumlahDriver = Driver::count();

        $berjalan = Pesanan::with(['layanan', 'driver', 'jemput', 'tujuan'])
            ->where('status', 'berjalan')
            ->orderBy('id')
            ->get();

        // Data grafik: hitung jumlah pesanan tiap hari, dari 13 hari lalu sampai hari ini
        $grafik = [];
        for ($i = 13; $i >= 0; $i--) {
            $tanggal = today()->subDays($i);

            $grafik[] = [
                'tanggal' => $tanggal->format('j/n'),
                'jumlah' => Pesanan::whereDate('created_at', $tanggal)->count(),
            ];
        }

        return view('dashboard', compact('pesananHariIni', 'ongkosHariIni', 'jumlahDriver', 'berjalan', 'grafik'));
    }
}
