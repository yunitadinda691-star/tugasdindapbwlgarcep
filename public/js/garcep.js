// 1. Form catat pesanan: tampilkan isian sesuai layanan dan hitung saran ongkos.
const formPesanan = document.querySelector('[data-form-pesanan]');

if (formPesanan) {
    const jemput = document.querySelector('#jemput_id');
    const tujuan = document.querySelector('#tujuan_id');
    const jumlahTempat = document.querySelector('#jumlah_tempat');
    const durasiJam = document.querySelector('#durasi_jam');
    const ongkos = document.querySelector('#ongkos');
    const info = document.querySelector('[data-info]');

    // Kalau admin sudah mengetik ongkos sendiri, jangan ditimpa
    let diisiManual = ongkos.value !== '';

    function layananTerpilih() {
        return formPesanan.querySelector('[name="layanan_id"]:checked').dataset;
    }

    function aturIsian() {
        const kode = layananTerpilih().kode;

        formPesanan.querySelectorAll('[data-untuk]').forEach((bagian) => {
            const tampil = bagian.dataset.untuk.split(' ').includes(kode);
            bagian.hidden = !tampil;

            // Isian yang disembunyikan dimatikan supaya tidak ikut terkirim
            bagian.querySelectorAll('input, select, textarea').forEach((isian) => {
                isian.disabled = !tampil;
            });
        });
    }

    // Rumus ongkos:
    // sewa    = tarif per jam x lama sewa
    // lainnya = tarif dasar + (km setelah km dasar, dibulatkan ke atas) x tarif per km
    // makanan = ditambah biaya untuk tempat beli ke-2 dan seterusnya
    function hitungOngkos() {
        const layanan = layananTerpilih();

        if (layanan.kode === 'sewa') {
            return Number(layanan.tarifPerJam) * Number(durasiJam.value);
        }

        if (jemput.value === '' || tujuan.value === '') {
            return null;
        }

        const jarak = Math.max(
            Number(jemput.selectedOptions[0].dataset.jarak),
            Number(tujuan.selectedOptions[0].dataset.jarak),
        );
        const kmLebih = Math.max(0, Math.ceil(jarak - Number(layanan.kmDasar)));
        let total = Number(layanan.tarifDasar) + kmLebih * Number(layanan.tarifPerKm);

        if (layanan.kode === 'makanan') {
            total += (Number(jumlahTempat.value) - 1) * Number(layanan.tarifPerTempat);
        }

        return total;
    }

    function perbarui() {
        aturIsian();

        const saran = hitungOngkos();

        if (saran === null) {
            info.textContent = 'Saran ongkos muncul setelah lokasi dipilih.';
            return;
        }

        info.textContent = 'Saran ongkos: Rp' + saran.toLocaleString('id-ID') + '. Boleh diganti.';

        if (!diisiManual) {
            ongkos.value = saran;
        }
    }

    ongkos.addEventListener('input', () => {
        diisiManual = ongkos.value !== '';
    });
    formPesanan.addEventListener('change', perbarui);
    perbarui();
}

// 2. Beranda: rakit teks pesanan, tampilkan pratinjaunya, lalu buka WhatsApp admin.
const bukaWa = (nomor, teks) => window.open('https://wa.me/' + nomor + '?text=' + encodeURIComponent(teks), '_blank', 'noopener');

const rakit = document.querySelector('[data-rakit]');
if (rakit) {
    const isian = rakit.elements;
    const pilihan = () => rakit.querySelector('[name=layanan]:checked');
    const bukanSewa = rakit.querySelector('[data-bukan-sewa]');

    const teks = () => {
        const sewa = pilihan().value === 'sewa';
        return ['Halo admin GarCep, saya mau pesan ' + pilihan().dataset.nama.toLowerCase() + '.',
            (sewa ? 'Antar motor ke: ' : 'Dari: ') + (isian.dari.value.trim() || '...'),
            sewa ? '' : 'Ke: ' + (isian.ke.value.trim() || '...'),
            isian.catatan.value.trim() && 'Catatan: ' + isian.catatan.value.trim(),
        ].filter(Boolean).join('\n');
    };
    const segarkan = () => {
        const jenis = pilihan().value;
        bukanSewa.hidden = isian.ke.disabled = jenis === 'sewa';
        rakit.querySelector('[data-label-dari]').textContent = { orang: 'Jemput di mana?', barang: 'Ambil di mana?', makanan: 'Beli di mana?', sewa: 'Motor diantar ke mana?' }[jenis];
        rakit.querySelector('[data-label-catatan]').textContent = { makanan: 'Mau beli apa aja?', barang: 'Barangnya apa?', sewa: 'Mulai jam berapa, berapa jam?' }[jenis] || 'Catatan (boleh kosong)';
        document.querySelector('[data-pratinjau]').textContent = teks();
    };

    rakit.addEventListener('input', segarkan);
    rakit.addEventListener('submit', (e) => { e.preventDefault(); bukaWa(rakit.dataset.rakit, teks()); });
    // Klik salah satu situasi: layanannya langsung terpilih di form.
    document.querySelectorAll('[data-pilih]').forEach((a) => a.addEventListener('click', () => {
        rakit.querySelector('[value="' + a.dataset.pilih + '"]').checked = true;
        segarkan();
    }));
    segarkan();
}

// 3. Lapor Bos: susun laporan, lalu buka WhatsApp admin.
const lapor = document.querySelector('[data-lapor]');
lapor?.addEventListener('submit', (e) => {
    e.preventDefault();
    const { soal, cerita } = lapor.elements;
    bukaWa(lapor.dataset.lapor, ['Lapor Bos!', 'Soal: ' + soal.value, 'Cerita: ' + cerita.value.trim()].join('\n'));
});

// 4. Halaman login: tampilkan atau sembunyikan kata sandi.
document.querySelector('[data-lihat-sandi]')?.addEventListener('click', (e) => {
    const isian = document.querySelector('#password');
    const tampil = isian.type === 'password';
    isian.type = tampil ? 'text' : 'password';
    e.currentTarget.setAttribute('aria-pressed', tampil);
});
