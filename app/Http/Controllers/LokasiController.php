<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LokasiController extends Controller
{
    /**
     * Daftar lokasi.
     */
    public function index()
    {
        $lokasis = Lokasi::orderBy('jarak_km')->get();

        return view('lokasi.index', compact('lokasis'));
    }

    /**
     * Simpan lokasi baru.
     */
    public function store(Request $request)
    {
        $lokasi = Lokasi::create($this->validasi($request));

        return redirect()->route('lokasi.index')->with('sukses', "Lokasi {$lokasi->nama} ditambahkan.");
    }

    /**
     * Perbarui nama atau jarak lokasi.
     */
    public function update(Request $request, Lokasi $lokasi)
    {
        $lokasi->update($this->validasi($request, $lokasi));

        return redirect()->route('lokasi.index')->with('sukses', "Lokasi {$lokasi->nama} diperbarui.");
    }

    /**
     * Hapus lokasi. Lokasi yang masih tercatat di pesanan tidak boleh dihapus.
     */
    public function destroy(Lokasi $lokasi)
    {
        if ($lokasi->pesananJemput()->count() > 0 || $lokasi->pesananTujuan()->count() > 0) {
            return back()->with('gagal', "{$lokasi->nama} tidak bisa dihapus karena masih tercatat di data pesanan.");
        }

        $lokasi->delete();

        return redirect()->route('lokasi.index')->with('sukses', "Lokasi {$lokasi->nama} dihapus.");
    }

    /**
     * Aturan validasi bersama store/update.
     */
    private function validasi(Request $request, ?Lokasi $lokasi = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:60', Rule::unique('lokasis', 'nama')->ignore($lokasi?->id)],
            'jarak_km' => ['required', 'numeric', 'min:0', 'max:200'],
        ]);
    }
}
