<?php

namespace Tests\Feature;

use App\Models\Driver;
use App\Models\Layanan;
use App\Models\Lokasi;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GarcepTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Isi database dengan seeder sebelum setiap pengujian.
     */
    protected bool $seed = true;

    private Driver $driverSatu;

    private Driver $driverDua;

    /**
     * Data awal tidak berisi driver, jadi buat dua driver khusus pengujian.
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->driverSatu = Driver::create(['nama' => 'Driver Satu', 'no_hp' => '080000000011', 'kendaraan' => 'Beat', 'plat' => 'BK 1 AA']);
        $this->driverDua = Driver::create(['nama' => 'Driver Dua', 'no_hp' => '080000000012', 'kendaraan' => 'Mio', 'plat' => 'BK 2 AA']);
    }

    private function login(): void
    {
        $this->actingAs(User::first());
    }

    /**
     * Data form pesanan antar jemput yang benar.
     */
    private function dataPesanan(array $ubah = []): array
    {
        return array_merge([
            'nama_pelanggan' => 'Pelanggan Uji',
            'hp_pelanggan' => '+62 800-0000-0055',
            'layanan_id' => 1,
            'driver_id' => $this->driverSatu->id,
            'jemput_id' => 4,
            'tujuan_id' => 7,
            'metode_bayar' => 'qris',
            'ongkos' => 31000,
        ], $ubah);
    }

    public function test_beranda_bisa_dibuka_tanpa_login_dan_tanpa_harga(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('wa.me/6283846365641');
        $response->assertDontSee('Rp');
    }

    public function test_data_awal_kosong_dan_semua_halaman_tetap_terbuka(): void
    {
        Driver::query()->delete();
        $this->assertDatabaseCount('pesanans', 0);
        $this->login();

        $this->get('/admin')->assertSee('Belum ada pesanan');
        $this->get('/admin/driver')->assertSee('Belum ada driver');
        $this->get('/admin/pesanan')->assertSee('Belum ada pesanan');
        $this->get('/admin/pesanan/create')->assertSee('Tambah driver dulu');
        $this->get('/admin/laporan')->assertStatus(200);
    }

    public function test_layanan_yang_kosong_terisi_lagi_oleh_seeder(): void
    {
        Layanan::query()->delete();
        $this->get('/')->assertStatus(200);

        $this->seed();

        $this->assertDatabaseCount('layanans', 4);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_halaman_admin_wajib_login(): void
    {
        $halaman = ['/admin', '/admin/pesanan', '/admin/pesanan/create', '/admin/driver', '/admin/lokasi', '/admin/laporan', '/admin/pengaturan'];

        foreach ($halaman as $url) {
            $this->get($url)->assertRedirect('/login');
        }

        $this->login();

        foreach ($halaman as $url) {
            $this->get($url)->assertStatus(200);
        }
    }

    public function test_login_dengan_kata_sandi_dan_ganti_sandi(): void
    {
        $this->post('/login', ['password' => 'salah'])->assertSessionHasErrors('password');
        $this->assertGuest();

        $this->post('/login', ['password' => 'admincepgar12300'])->assertRedirect('/admin');
        $this->put('/admin/pengaturan/sandi', ['password' => 'sandibaru1', 'password_confirmation' => 'sandibaru1'])->assertSessionHas('sukses');
        $this->post('/logout')->assertRedirect('/');

        $this->post('/login', ['password' => 'sandibaru1'])->assertRedirect('/admin');
    }

    public function test_kode_otomatis_lanjut_dari_kode_terakhir(): void
    {
        $this->login();
        $tahun = date('Y');

        // Pesanan pertama mulai dari 0001
        $this->get('/admin/pesanan/create')->assertSee("GRC-{$tahun}-0001");
        $this->post('/admin/pesanan', $this->dataPesanan())->assertSessionHas('sukses');
        $this->post('/admin/pesanan', $this->dataPesanan())->assertSessionHas('sukses');

        $this->assertDatabaseHas('pesanans', [
            'kode' => "GRC-{$tahun}-0002",
            'hp_pelanggan' => '080000000055',
            'jarak_km' => 18,
            'status' => 'berjalan',
        ]);
    }

    public function test_kode_tidak_bisa_diubah_saat_edit(): void
    {
        $this->login();
        $this->post('/admin/pesanan', $this->dataPesanan());
        $pesanan = Pesanan::orderByDesc('id')->first();

        $this->put("/admin/pesanan/{$pesanan->id}", ['kode' => 'GRC-0000-0000', 'ongkos' => 25000, 'driver_id' => $this->driverDua->id])->assertSessionHas('sukses');

        $this->assertDatabaseHas('pesanans', ['id' => $pesanan->id, 'kode' => $pesanan->kode, 'ongkos' => 25000, 'driver_id' => $this->driverDua->id]);
        $this->get("/admin/pesanan/{$pesanan->id}")->assertStatus(200)->assertSee($pesanan->kode);
    }

    public function test_pesanan_selesai_tidak_bisa_diubah_lagi_tapi_bisa_dihapus(): void
    {
        $this->login();
        $this->post('/admin/pesanan', $this->dataPesanan());
        $pesanan = Pesanan::orderByDesc('id')->first();

        $this->put("/admin/pesanan/{$pesanan->id}/status", ['status' => 'selesai'])->assertSessionHas('sukses');
        $this->put("/admin/pesanan/{$pesanan->id}", ['ongkos' => 1, 'driver_id' => $this->driverSatu->id])->assertSessionHas('gagal');
        $this->put("/admin/pesanan/{$pesanan->id}/status", ['status' => 'dibatalkan'])->assertSessionHas('gagal');

        $this->delete("/admin/pesanan/{$pesanan->id}")->assertRedirect('/admin/pesanan');
        $this->assertDatabaseMissing('pesanans', ['id' => $pesanan->id]);
    }

    public function test_titip_makanan_wajib_isi_struk(): void
    {
        $this->login();
        $this->post('/admin/pesanan', $this->dataPesanan(['layanan_id' => 3]))->assertSessionHasErrors(['rincian', 'jumlah_tempat']);
        $this->post('/admin/pesanan', $this->dataPesanan(['layanan_id' => 3, 'rincian' => 'Mi ayam 2', 'jumlah_tempat' => 2]))->assertSessionHas('sukses');
        $pesanan = Pesanan::orderByDesc('id')->first();

        $this->put("/admin/pesanan/{$pesanan->id}/status", ['status' => 'selesai'])->assertSessionHasErrors('belanja');
        $this->put("/admin/pesanan/{$pesanan->id}/status", ['status' => 'selesai', 'belanja' => 30000])->assertSessionHas('sukses');
        $this->assertDatabaseHas('pesanans', ['id' => $pesanan->id, 'status' => 'selesai', 'belanja' => 30000]);
    }

    public function test_sewa_motor_tidak_butuh_tujuan(): void
    {
        $this->login();
        $data = $this->dataPesanan(['layanan_id' => 4, 'durasi_jam' => 3, 'ongkos' => 45000]);
        unset($data['tujuan_id']);

        $this->post('/admin/pesanan', $data)->assertSessionHas('sukses');
        $this->assertDatabaseHas('pesanans', ['durasi_jam' => 3, 'tujuan_id' => null, 'ongkos' => 45000]);
    }

    public function test_cari_dan_filter_pesanan(): void
    {
        $this->login();

        $this->post('/admin/pesanan', $this->dataPesanan(['nama_pelanggan' => 'Ayu Uji']));
        $this->post('/admin/pesanan', $this->dataPesanan(['nama_pelanggan' => 'Budi Uji']));

        $this->get('/admin/pesanan?q=Ayu')->assertSee('Ayu Uji')->assertDontSee('Budi Uji');
        $this->get('/admin/pesanan?q=tidakada')->assertSee('Tidak ada pesanan yang cocok');
        $this->get('/admin/pesanan?status=dibatalkan')->assertStatus(200);
    }

    public function test_crud_driver(): void
    {
        $this->login();
        $data = ['nama' => 'Driver Baru', 'no_hp' => '0800 0000 0044', 'kendaraan' => 'Beat', 'plat' => 'bk 9 xx'];

        $this->post('/admin/driver', $data)->assertSessionHas('sukses');
        $this->assertDatabaseHas('drivers', ['nama' => 'Driver Baru', 'no_hp' => '080000000044', 'plat' => 'BK 9 XX']);
        $driver = Driver::where('plat', 'BK 9 XX')->first();

        $this->post('/admin/driver', $data)->assertSessionHasErrors('plat'); // plat tidak boleh kembar
        $this->put("/admin/driver/{$driver->id}", array_merge($data, ['nama' => 'Ganti Nama']))->assertSessionHas('sukses');
        $this->assertDatabaseHas('drivers', ['id' => $driver->id, 'nama' => 'Ganti Nama']);

        $this->delete("/admin/driver/{$driver->id}")->assertSessionHas('sukses');
        $this->assertDatabaseMissing('drivers', ['id' => $driver->id]);

        // Driver yang masih punya pesanan tidak bisa dihapus
        $this->post('/admin/pesanan', $this->dataPesanan());
        $this->delete("/admin/driver/{$this->driverSatu->id}")->assertSessionHas('gagal');
        $this->assertDatabaseHas('drivers', ['id' => $this->driverSatu->id]);
    }

    public function test_crud_lokasi_dan_tarif(): void
    {
        $this->login();

        $this->post('/admin/lokasi', ['nama' => 'Aula', 'jarak_km' => 1.5])->assertSessionHas('sukses');
        $aula = Lokasi::where('nama', 'Aula')->first();
        $this->put("/admin/lokasi/{$aula->id}", ['nama' => 'Aula Kampus', 'jarak_km' => 2])->assertSessionHas('sukses');
        $this->assertDatabaseHas('lokasis', ['nama' => 'Aula Kampus', 'jarak_km' => 2]);
        $this->delete("/admin/lokasi/{$aula->id}")->assertSessionHas('sukses');

        // Lokasi yang masih dipakai pesanan tidak bisa dihapus
        $this->post('/admin/pesanan', $this->dataPesanan());
        $this->delete('/admin/lokasi/4')->assertSessionHas('gagal');

        $this->put('/admin/pengaturan/tarif/4', ['tarif_per_jam' => 20000])->assertSessionHas('sukses');
        $this->assertDatabaseHas('layanans', ['kode' => 'sewa', 'tarif_per_jam' => 20000]);
    }
}
