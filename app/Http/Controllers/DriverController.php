<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DriverController extends Controller
{
    /**
     * Daftar driver + jumlah pesanan yang pernah diantar.
     */
    public function index()
    {
        $drivers = Driver::withCount('pesanans')->orderBy('nama')->get();

        return view('driver.index', compact('drivers'));
    }

    /**
     * Simpan driver baru.
     */
    public function store(Request $request)
    {
        $driver = Driver::create($this->validasi($request));

        return redirect()->route('driver.index')->with('sukses', "Driver {$driver->nama} ditambahkan.");
    }

    /**
     * Perbarui data driver.
     */
    public function update(Request $request, Driver $driver)
    {
        $driver->update($this->validasi($request, $driver));

        return redirect()->route('driver.index')->with('sukses', "Data {$driver->nama} diperbarui.");
    }

    /**
     * Hapus driver. Driver yang masih tercatat di pesanan tidak boleh dihapus.
     */
    public function destroy(Driver $driver)
    {
        if ($driver->pesanans()->count() > 0) {
            return back()->with('gagal', "{$driver->nama} tidak bisa dihapus karena masih tercatat di data pesanan.");
        }

        $driver->delete();

        return redirect()->route('driver.index')->with('sukses', "Driver {$driver->nama} dihapus.");
    }

    /**
     * Aturan validasi bersama store/update.
     */
    private function validasi(Request $request, ?Driver $driver = null): array
    {
        $request->merge([
            'no_hp' => $this->rapikanHp($request->no_hp),
            'plat' => strtoupper((string) $request->plat),
        ]);

        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'regex:/^0[0-9]{9,13}$/'],
            'kendaraan' => ['required', 'string', 'max:60'],
            'plat' => ['required', 'string', 'max:15', Rule::unique('drivers', 'plat')->ignore($driver?->id)],
        ]);
    }
}
