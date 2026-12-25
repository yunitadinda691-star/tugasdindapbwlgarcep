<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    /**
     * Halaman pengaturan tarif dan kata sandi.
     */
    public function index()
    {
        $layanans = Layanan::orderBy('id')->get();

        return view('pengaturan.index', compact('layanans'));
    }

    /**
     * Perbarui tarif satu layanan. Pesanan yang sudah dibuat tidak ikut berubah.
     */
    public function updateTarif(Request $request, Layanan $layanan)
    {
        $data = $request->validate([
            'tarif_dasar' => ['sometimes', 'required', 'integer', 'min:0', 'max:1000000'],
            'km_dasar' => ['sometimes', 'required', 'integer', 'min:0', 'max:100'],
            'tarif_per_km' => ['sometimes', 'required', 'integer', 'min:0', 'max:1000000'],
            'tarif_per_tempat' => ['sometimes', 'required', 'integer', 'min:0', 'max:1000000'],
            'tarif_per_jam' => ['sometimes', 'required', 'integer', 'min:0', 'max:1000000'],
        ]);

        $layanan->update($data);

        return redirect()->route('pengaturan.index')->with('sukses', "Tarif {$layanan->nama} diperbarui.");
    }

    /**
     * Ganti kata sandi admin.
     */
    public function updateSandi(Request $request)
    {
        $data = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Kata sandi otomatis di-hash oleh casts di model User
        $request->user()->update($data);

        return redirect()->route('pengaturan.index')->with('sukses', 'Kata sandi diganti.');
    }
}
