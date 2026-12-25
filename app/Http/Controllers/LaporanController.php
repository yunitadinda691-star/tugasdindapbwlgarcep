<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Layanan;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Rekap pesanan per layanan dan per driver pada rentang tanggal tertentu.
     */
    public function index(Request $request)
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        // Kalau tanggal kosong, tampilkan 30 hari terakhir
        $dari = $request->query('dari') ?: today()->subDays(29)->format('Y-m-d');
        $sampai = $request->query('sampai') ?: today()->format('Y-m-d');
        $rentang = [$dari.' 00:00:00', $sampai.' 23:59:59'];

        $total = Pesanan::whereBetween('created_at', $rentang)->count();
        $selesai = Pesanan::whereBetween('created_at', $rentang)->where('status', 'selesai')->count();
        $dibatalkan = Pesanan::whereBetween('created_at', $rentang)->where('status', 'dibatalkan')->count();
        $totalOngkos = Pesanan::whereBetween('created_at', $rentang)->where('status', 'selesai')->sum('ongkos');

        // Yang direkap hanya pesanan selesai di rentang tanggal tersebut
        $filter = fn ($query) => $query->whereBetween('created_at', $rentang)->where('status', 'selesai');

        $perLayanan = Layanan::withCount(['pesanans as jumlah' => $filter])
            ->withSum(['pesanans as total_ongkos' => $filter], 'ongkos')
            ->orderByDesc('jumlah')
            ->get();

        $perDriver = Driver::withCount(['pesanans as jumlah' => $filter])
            ->withSum(['pesanans as total_ongkos' => $filter], 'ongkos')
            ->orderByDesc('jumlah')
            ->get();

        return view('laporan.index', compact(
            'dari', 'sampai', 'total', 'selesai', 'dibatalkan', 'totalOngkos', 'perLayanan', 'perDriver'
        ));
    }
}
