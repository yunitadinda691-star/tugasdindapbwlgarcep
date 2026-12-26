# GarCep - Gerak Antar Cepat

Aplikasi web untuk usaha ojek dan jasa titip kampus **GarCep** di sekitar UINSU Tuntungan.
Pelanggan merakit pesanan di halaman depan lalu mengirimnya lewat WhatsApp. Admin mencatat pesanan, menentukan driver dan ongkos, lalu membuat laporan.


| | |
|---|---|
| Tugas | Tugas Akhir Mandiri |
| Mata kuliah | Pemrograman Berbasis Web Lanjutan |
| Dosen | Ardiansyah, M.Kom |
| Nama | Dinda Yunita |
| NIM | 0702242121 |
| Kelas | SI-5, Semester V |
| Program studi | Sistem Informasi, Fakultas Sains dan Teknologi |
| Universitas | Universitas Islam Negeri Sumatera Utara |

**Web:** https://garcep-uinsu.vercel.app

## Kenapa GarCep?

GarCep adalah usaha ojek kampus milik rekan saya. Usahanya sudah berjalan, tapi belum punya website, dan pesanannya masih dicatat secara manual. Dari situ saya memilih GarCep sebagai tema tugas akhir: usaha yang benar-benar ada, dengan kebutuhan yang nyata.

## Apa yang dibantu web ini?

Pelanggan cukup memilih layanan, lalu pesanannya tersusun otomatis dan diteruskan ke WhatsApp admin. Di sisi lain, admin punya satu tempat untuk mencatat pesanan, mengatur driver, menentukan ongkos, dan melihat laporan.

## Bagian paling menantang

Panel admin. Di sinilah semua data bertemu: pesanan, driver, lokasi, tarif, dan laporan harus saling terhubung.
## Tampilan

![Beranda](docs/beranda.jpg)
![Login admin](docs/login.jpg)
![Dashboard](docs/dashboard.jpg)

## Teknologi

Laravel 13, PHP 8.3 ke atas, Blade, Eloquent ORM, SQLite, CSS dan JavaScript tanpa framework tambahan.

## Cara menjalankan

    composer install
    cp .env.example .env
    php artisan key:generate
    php artisan migrate --seed
    php artisan serve

Kalau muncul pertanyaan untuk membuat file database SQLite, pilih **Yes**. Setelah itu buka http://127.0.0.1:8000.

Login admin ada di bagian atas beranda atau di alamat `/login`. Kata sandi awal setelah dipasang di komputer sendiri: `admincepgar12300`. Kata sandi web online berbeda.
Data driver dan pesanan awalnya kosong. Tambahkan driver dulu di menu Driver, lalu catat pesanan.

## Fitur

**Pelanggan (tanpa login):** memilih layanan, merakit pesanan ke WhatsApp admin, dan melapor lewat Lapor Bos.

**Admin (wajib login):**
- Dashboard dengan grafik pesanan 14 hari
- CRUD pesanan: catat, tampil, edit, hapus, cari, dan filter status
- Kode pesanan otomatis `GRC-YYYY-NNNN`, misalnya `GRC-2026-0001`, dan terkunci saat edit
- Saran ongkos otomatis yang tetap bisa diganti
- CRUD driver dan lokasi, ubah tarif dan kata sandi
- Laporan per tanggal, per layanan, dan per driver, siap cetak

## Materi yang diterapkan

| Materi | Letak di kode |
|---|---|
| Routing dan `Route::resource` | `routes/web.php` |
| Pola MVC | `app/Models`, `resources/views`, `app/Http/Controllers` |
| CRUD (index, store, update, destroy) | `PesananController`, `DriverController`, `LokasiController` |
| Kode otomatis | `PesananController::kodeBerikutnya()` |
| Validasi form | `$request->validate()` di setiap controller |
| Relasi `hasMany` dan `belongsTo` | `app/Models` |
| Eager loading, pencarian, filter, pagination | `PesananController::index()` |
| Migration dan foreign key | `database/migrations` |
| Seeder | `database/seeders` |
| Login, session, middleware `auth` | `AuthController`, `routes/web.php` |
| Blade: `@extends`, `@section`, `@include` | `resources/views` |
| JavaScript untuk form | `public/js/garcep.js` |
| Pengujian fitur | `tests/Feature/GarcepTest.php` |

### Cara kerja kode otomatis

1. Ambil prefix dari `config/garcep.php` (`GRC`) dan tahun berjalan.
2. Cari pesanan terakhir yang kodenya berawalan `GRC-2026-`.
3. Ambil 4 digit terakhir, lalu tambah 1. Kalau belum ada pesanan, mulai dari 1.
4. Susun kode baru dengan `sprintf('%s-%s-%04d', ...)`.

Kolom `kode` di tabel `pesanans` diberi `unique()`, dan kode tidak ikut diubah saat edit.

## Rancangan database

```mermaid
erDiagram
    DRIVERS ||--o{ PESANANS : mengantar
    LAYANANS ||--o{ PESANANS : dipilih
    LOKASIS ||--o{ PESANANS : "jemput dan tujuan"
    USERS {
        int id
        string name
        string email
        string password
    }
    DRIVERS {
        int id
        string nama
        string no_hp
        string kendaraan
        string plat
    }
    LAYANANS {
        int id
        string kode
        string nama
        int tarif_dasar
        int km_dasar
        int tarif_per_km
        int tarif_per_tempat
        int tarif_per_jam
    }
    LOKASIS {
        int id
        string nama
        decimal jarak_km
    }
    PESANANS {
        int id
        string kode
        string nama_pelanggan
        int driver_id
        int layanan_id
        int jemput_id
        int tujuan_id
        int ongkos
        enum metode_bayar
        enum status
    }
```

## Rumus ongkos

- **Antar jemput dan antar barang:** tarif dasar + (km setelah km dasar, dibulatkan ke atas) x tarif per km
- **Titip makanan:** rumus di atas + biaya tiap tempat beli kedua dan seterusnya
- **Sewa motor:** tarif per jam x lama sewa

Jarak rute diambil dari lokasi yang paling jauh dari kampus Tuntungan. Rumusnya ada di `public/js/garcep.js`, dan hasilnya hanya saran yang bisa diganti admin.

## Pengujian

    php artisan test
