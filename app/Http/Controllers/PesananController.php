<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Layanan;
use App\Models\Lokasi;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    /**
     * Kode otomatis: <PREFIX>-<tahun>-<urut 4 digit>, contoh GRC-2026-0001.
     * Nomor urut melanjutkan kode terakhir di tahun yang sama.
     */
    public static function kodeBerikutnya(): string
    {
        $prefix = config('garcep.kode_prefix');
        $tahun = date('Y');

        // Cari pesanan terakhir yang kodenya berawalan sama
        $terakhir = Pesanan::where('kode', 'like', "{$prefix}-{$tahun}-%")
            ->orderByDesc('kode')
            ->first();

        if (! $terakhir) {
            $urut = 1;
        } else {
            // Ambil 4 digit terakhir, lalu tambah 1
            $urut = (int) substr($terakhir->kode, -4) + 1;
        }

        return sprintf('%s-%s-%04d', $prefix, $tahun, $urut);
    }

    /**
     * Daftar pesanan, dengan pencarian kode/nama dan filter status.
     */
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $status = $request->query('status');

        $pesanans = Pesanan::with(['layanan', 'driver', 'jemput', 'tujuan'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('kode', 'like', "%{$q}%")
                        ->orWhere('nama_pelanggan', 'like', "%{$q}%");
                });
            })
            ->when($status, fn ($query) => $query->where('status', $status))
            ->orderByDesc('kode')
            ->paginate(10)
            ->withQueryString();

        return view('pesanan.index', compact('pesanans', 'q', 'status'));
    }

    /**
     * Form catat pesanan baru.
     */
    public function create()
    {
        return view('pesanan.create', [
            'kodeBerikutnya' => self::kodeBerikutnya(),
            'layanans' => Layanan::orderBy('id')->get(),
            'lokasis' => Lokasi::orderBy('jarak_km')->get(),
            'drivers' => Driver::orderBy('nama')->get(),
        ]);
    }

    /**
     * Simpan pesanan baru; kode dibuat otomatis di sini.
     */
    public function store(Request $request)
    {
        $data = $this->validasi($request);

        // Jarak rute = jarak lokasi yang paling jauh dari kampus
        if (isset($data['tujuan_id'])) {
            $jemput = Lokasi::find($data['jemput_id']);
            $tujuan = Lokasi::find($data['tujuan_id']);
            $data['jarak_km'] = max($jemput->jarak_km, $tujuan->jarak_km);
        }

        $data['kode'] = self::kodeBerikutnya();
        $data['status'] = 'berjalan';

        $pesanan = Pesanan::create($data);

        return redirect()
            ->route('pesanan.show', $pesanan)
            ->with('sukses', "Pesanan tersimpan dengan kode {$pesanan->kode}.");
    }

    /**
     * Detail satu pesanan.
     */
    public function show(Pesanan $pesanan)
    {
        $drivers = Driver::orderBy('nama')->get();

        return view('pesanan.show', compact('pesanan', 'drivers'));
    }

    /**
     * Ganti ongkos atau driver. Kode sengaja tidak ikut diubah.
     */
    public function update(Request $request, Pesanan $pesanan)
    {
        if ($pesanan->status !== 'berjalan') {
            return back()->with('gagal', 'Pesanan ini sudah tuntas, jadi tidak bisa diubah.');
        }

        $data = $request->validate([
            'ongkos' => ['required', 'integer', 'min:0', 'max:5000000'],
            'driver_id' => ['required', 'exists:drivers,id'],
        ]);

        $pesanan->update($data);

        return back()->with('sukses', "Pesanan {$pesanan->kode} diperbarui.");
    }

    /**
     * Tandai pesanan selesai atau dibatalkan.
     */
    public function ubahStatus(Request $request, Pesanan $pesanan)
    {
        if ($pesanan->status !== 'berjalan') {
            return back()->with('gagal', 'Pesanan ini sudah tuntas, jadi tidak bisa diubah.');
        }

        $data = $request->validate([
            'status' => ['required', 'in:selesai,dibatalkan'],
        ]);

        // Titip makanan: total struk wajib diisi sebelum selesai
        if ($data['status'] === 'selesai' && $pesanan->layanan->kode === 'makanan') {
            $struk = $request->validate([
                'belanja' => ['required', 'integer', 'min:1000', 'max:5000000'],
            ]);
            $data['belanja'] = $struk['belanja'];
        }

        $pesanan->update($data);

        return back()->with('sukses', "Pesanan {$pesanan->kode} {$pesanan->status}.");
    }

    /**
     * Hapus pesanan.
     */
    public function destroy(Pesanan $pesanan)
    {
        $kode = $pesanan->kode;
        $pesanan->delete();

        return redirect()
            ->route('pesanan.index')
            ->with('sukses', "Pesanan {$kode} dihapus.");
    }

    /**
     * Aturan validasi form catat pesanan. Isian wajibnya berbeda tiap layanan.
     */
    private function validasi(Request $request): array
    {
        $request->merge(['hp_pelanggan' => $this->rapikanHp($request->hp_pelanggan)]);

        $aturan = [
            'nama_pelanggan' => ['required', 'string', 'max:100'],
            'hp_pelanggan' => ['required', 'regex:/^0[0-9]{9,13}$/'],
            'layanan_id' => ['required', 'exists:layanans,id'],
            'driver_id' => ['required', 'exists:drivers,id'],
            'jemput_id' => ['required', 'exists:lokasis,id'],
            'catatan' => ['nullable', 'string', 'max:200'],
            'metode_bayar' => ['required', 'in:tunai,qris,transfer'],
            'ongkos' => ['required', 'integer', 'min:0', 'max:5000000'],
        ];

        $kodeLayanan = Layanan::where('id', $request->layanan_id)->value('kode');

        if ($kodeLayanan === 'sewa') {
            $aturan['durasi_jam'] = ['required', 'integer', 'min:1', 'max:24'];
        } else {
            $aturan['tujuan_id'] = ['required', 'exists:lokasis,id', 'different:jemput_id'];
        }

        if ($kodeLayanan === 'makanan') {
            $aturan['jumlah_tempat'] = ['required', 'integer', 'min:1', 'max:5'];
        }

        if ($kodeLayanan === 'makanan' || $kodeLayanan === 'barang') {
            $aturan['rincian'] = ['required', 'string', 'max:1000'];
        }

        return $request->validate($aturan);
    }
}
