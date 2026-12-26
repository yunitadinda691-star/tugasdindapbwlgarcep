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

// 2. Beranda: rakit teks pesanan, tampilkan pratinjaunya, lalu pindah ke WhatsApp admin.
function bukaWa(nomor, teks) {
    window.location.href = 'https://wa.me/' + nomor + '?text=' + encodeURIComponent(teks);
}

const formRakit = document.querySelector('[data-rakit]');

if (formRakit) {
    const dari = document.querySelector('#dari');
    const ke = document.querySelector('#ke');
    const catatan = document.querySelector('#pesan-catatan');
    const labelDari = {
        orang: 'Jemput di mana?',
        barang: 'Ambil di mana?',
        makanan: 'Beli di mana?',
        sewa: 'Motor diantar ke mana?',
    };
    const labelCatatan = {
        orang: 'Catatan (boleh kosong)',
        barang: 'Barangnya apa?',
        makanan: 'Mau beli apa aja?',
        sewa: 'Mulai jam berapa, berapa jam?',
    };

    function layananDipilih() {
        const pilihan = formRakit.querySelector('[name="layanan"]:checked');

        // Kalau daftar layanan kosong, anggap antar jemput supaya tombol tetap jalan
        if (!pilihan) {
            return { kode: 'orang', nama: 'antar jemput' };
        }

        return { kode: pilihan.value, nama: pilihan.dataset.nama.toLowerCase() };
    }

    function susunPesan() {
        const layanan = layananDipilih();
        const baris = ['Halo admin GarCep, saya mau pesan ' + layanan.nama + '.'];

        if (layanan.kode === 'sewa') {
            baris.push('Antar motor ke: ' + (dari.value.trim() || '...'));
        } else {
            baris.push('Dari: ' + (dari.value.trim() || '...'));
            baris.push('Ke: ' + (ke.value.trim() || '...'));
        }

        if (catatan.value.trim() !== '') {
            baris.push('Catatan: ' + catatan.value.trim());
        }

        return baris.join('\n');
    }

    function segarkan() {
        const kode = layananDipilih().kode;

        document.querySelector('[data-bukan-sewa]').hidden = kode === 'sewa';
        document.querySelector('[data-label-dari]').textContent = labelDari[kode];
        document.querySelector('[data-label-catatan]').textContent = labelCatatan[kode];
        document.querySelector('[data-pratinjau]').textContent = susunPesan();
    }

    formRakit.addEventListener('input', segarkan);
    formRakit.addEventListener('submit', (event) => {
        event.preventDefault();
        bukaWa(formRakit.dataset.rakit, susunPesan());
    });

    // Klik salah satu situasi: layanannya langsung terpilih di form
    document.querySelectorAll('[data-pilih]').forEach((tautan) => {
        tautan.addEventListener('click', () => {
            const pilihan = formRakit.querySelector('[value="' + tautan.dataset.pilih + '"]');

            if (pilihan) {
                pilihan.checked = true;
                segarkan();
            }
        });
    });

    segarkan();
}

// 3. Lapor Bos: susun laporan, lalu pindah ke WhatsApp admin.
const formLapor = document.querySelector('[data-lapor]');

if (formLapor) {
    formLapor.addEventListener('submit', (event) => {
        event.preventDefault();

        const soal = document.querySelector('#soal').value;
        const cerita = document.querySelector('#cerita').value.trim() || '...';

        bukaWa(formLapor.dataset.lapor, 'Lapor Bos!\nSoal: ' + soal + '\nCerita: ' + cerita);
    });
}

// 4. Halaman login: tampilkan atau sembunyikan kata sandi.
document.querySelector('[data-lihat-sandi]')?.addEventListener('click', (e) => {
    const isian = document.querySelector('#password');
    const tampil = isian.type === 'password';
    isian.type = tampil ? 'text' : 'password';
    e.currentTarget.setAttribute('aria-pressed', tampil);
});
