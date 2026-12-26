@extends('layouts.app')
@section('title', 'Gerak Antar Cepat')
@php
    // Situasi sehari-hari mahasiswa, masing-masing memilihkan layanan di form "Rakit pesanan".
    $situasi = [
        'orang' => ['Kelas lima menit lagi, kamu masih di kos', 'Dijemput di depan pagar, turun di depan fakultas.', 'Jemput aku'],
        'makanan' => ['Lapar, tapi hujan dan mager', 'Bilang mau makan apa. Kami yang antre, kamu terima di kamar.', 'Belikan makan'],
        'barang' => ['Laporan ketinggalan, dosen sudah nunggu', 'Kami ambil di kos dan antar ke tanganmu.', 'Antarkan barang'],
        'sewa' => ['Banyak urusan, motor nggak ada', 'Pakai motor kami beberapa jam, bayar sesuai lamanya.', 'Pinjam motor'],
    ];
    $jurus = [
        ['chat', 'Chat jadi sendiri', 'Isi form, kalimat pesanannya kami susunkan. Kamu tinggal kirim.'],
        ['akun', 'Ongkos di depan', 'Admin kabari harganya dulu. Cocok, baru jalan.'],
        ['makanan', 'Sekali titip, banyak tempat', 'Geprek di sini, es teh di sana. Sekalian jalan.'],
        ['admin', 'Bayar sesukamu', 'Lagi pegang tunai, QRIS, atau transfer, semuanya jadi.'],
    ];
@endphp
@section('content')
<section class="hero" id="beranda"><div class="wadah hero-isi">
    <div class="hero-kata">
        <h1>Kamu santai, urusan biar GarCep yang urusin.</h1>
        <p class="hero-teks">Dijemput, dibelikan, diantarkan, sampai dipinjamkan motor. Sekali chat, langsung ada yang gerak.</p>
        <div class="aksi"><a class="tombol gelap" href="#rakit">Pesan sekarang</a><a class="tombol putih" target="_blank" rel="noopener" href="https://wa.me/{{ $nomorAdmin }}?text={{ urlencode('Halo admin GarCep, saya mau tanya.') }}">Chat admin</a></div>
        <p class="hero-jam">@include('partials.ikon', ['nama' => 'jam']) Ready setiap hari pukul 07.00-24.00</p>
    </div>
    <img class="maskot" src="{{ asset('img/maskot.webp') }}" alt="Driver GarCep mengacungkan jempol di atas motor kuning" width="932" height="809">
</div></section>
<div class="aspal" aria-hidden="true"></div>

<section class="wadah bagian" id="layanan">
    <h2>Lagi di situasi yang mana?</h2>
    <ul class="situasi">
    @foreach ($situasi as $k => [$judul, $isi, $ajakan])
        @continue(! $layanans->contains('kode', $k))
        <li><a href="#rakit" data-pilih="{{ $k }}">@include('partials.ikon', ['nama' => $k])<span><strong>{{ $judul }}</strong>{{ $isi }}</span><em>{{ $ajakan }}</em></a></li>
    @endforeach
    </ul>
</section>

<section class="rakit" id="rakit"><div class="wadah bagian rakit-isi">
    <div>
        <h2>Rakit pesananmu, tinggal kirim</h2>
        <p>Nggak usah bingung mau ngetik apa. Isi di sini, pesannya jadi sendiri, lalu lempar ke WhatsApp admin.</p>
        <div class="chat pratinjau"><p class="aku" data-pratinjau aria-live="polite">Halo admin GarCep, saya mau pesan.</p></div>
    </div>
    <form class="kartu" data-rakit="{{ $nomorAdmin }}">
        <fieldset class="pilih-layanan"><legend>Mau apa?</legend>
            @foreach ($layanans as $l)<label><input type="radio" name="layanan" value="{{ $l->kode }}" data-nama="{{ $l->nama }}" @checked($loop->first)><span>@include('partials.ikon', ['nama' => $l->kode]){{ $l->nama }}</span></label>@endforeach
        </fieldset>
        <div class="berdua">
            <div class="isian"><label for="dari" data-label-dari>Jemput di mana?</label><input id="dari" name="dari" list="tempat" maxlength="80" placeholder="Contoh: Kos Melati"></div>
            <div class="isian" data-bukan-sewa><label for="ke">Antar ke mana?</label><input id="ke" name="ke" list="tempat" maxlength="80" placeholder="Contoh: Fakultas Saintek"></div>
        </div>
        <datalist id="tempat">@foreach ($lokasis as $l)<option value="{{ $l->nama }}">@endforeach</datalist>
        <div class="isian"><label for="pesan-catatan" data-label-catatan>Catatan (boleh kosong)</label><textarea id="pesan-catatan" name="catatan" rows="2" maxlength="300"></textarea></div>
        <button type="submit" class="tombol wa penuh">@include('partials.ikon', ['nama' => 'chat']) Kirim ke WhatsApp admin</button>
    </form>
</div></section>

<section class="wadah bagian" id="jurus">
    <h2>Jurus andalan GarCep</h2>
    <ul class="jurus">@foreach ($jurus as [$ikon, $judul, $isi])<li>@include('partials.ikon', ['nama' => $ikon])<h3>{{ $judul }}</h3><p>{{ $isi }}</p></li>@endforeach</ul>
</section>

<section class="cara" id="cara"><div class="wadah bagian">
    <h2>Dari chat sampai depan pintu</h2>
    <ol class="rute-cara">
        <li><h3>Kamu chat</h3><p>Lewat form tadi, atau langsung japri admin.</p></li>
        <li><h3>Admin gerak</h3><p>Ongkos dikabari, driver dicarikan.</p></li>
        <li><h3>Driver meluncur</h3><p>Dijemput atau diantar sampai tujuan.</p></li>
        <li><h3>Beres, baru bayar</h3><p>Tunai, QRIS, atau transfer.</p></li>
    </ol>
</div></section>

<section class="lapor" id="lapor"><div class="wadah bagian rakit-isi">
    <div><h2>Ada yang nggak beres? Lapor Bos!</h2>
        <p>Kelamaan nunggu, pesanan kurang, atau dilayani setengah hati, ceritakan apa adanya. Laporanmu masuk langsung ke WhatsApp admin.</p></div>
    <form class="kartu" data-lapor="{{ $nomorAdmin }}">
        <div class="isian"><label for="soal">Soal apa, nih?</label><select id="soal" name="soal"><option>Driver kelamaan</option><option>Sikap driver</option><option>Barang atau makanan bermasalah</option><option>Hal lain</option></select></div>
        <div class="isian"><label for="cerita">Ceritain ke Bos</label><textarea id="cerita" name="cerita" rows="3" maxlength="600" placeholder="Kapan kejadiannya, dan apa yang salah?"></textarea></div>
        <button type="submit" class="tombol gelap penuh">Kirim laporan lewat WhatsApp</button>
    </form>
</div></section>

{{-- Pita berjalan. Isinya diulang dua kali supaya sambungannya tidak kelihatan --}}
<div class="pita" aria-hidden="true"><div>
    @for ($i = 0; $i < 4; $i++)
        <span>Antar jemput</span>@include('partials.ikon', ['nama' => 'orang'])<span>Titip makan</span>@include('partials.ikon', ['nama' => 'makanan'])<span>Antar barang</span>@include('partials.ikon', ['nama' => 'barang'])<span>Sewa motor</span>@include('partials.ikon', ['nama' => 'sewa'])
    @endfor
</div></div>

<section class="komunitas" id="kontak"><div class="wadah">
    <div class="ajakan">
        <div class="ajakan-kata">
            <h2>Grupnya rame, driver-nya gercep</h2>
            <p>Lebih dari 800 orang sudah gabung di grup WhatsApp GarCep. Driver kasih kabar kalau lagi ready atau buka titipan, kamu tinggal japri.</p>
            <a class="tombol gelap besar" target="_blank" rel="noopener" href="{{ config('garcep.grup_wa') }}">@include('partials.ikon', ['nama' => 'grup']) Gabung grup GarCep</a>
        </div>
        <figure class="ponsel">
            <figcaption><img src="{{ asset('img/logo.png') }}" alt="" width="44" height="44"><span><strong>Komunitas GarCep</strong>Contoh kabar di grup</span></figcaption>
            <p>Ready antar jemput: stasiun, Amplas, sekitaran Medan. Japri aja ya</p>
            <p>Otw Simpang Tuntungan, ada yang mau nitip makan?</p>
            <p class="aku">Bang, titip geprek 2 ke kos bisa?</p>
            <p>Gas! Share lokasinya</p>
        </figure>
    </div>

    <ul class="kanal">
        <li><a target="_blank" rel="noopener" href="https://wa.me/{{ $nomorAdmin }}?text={{ urlencode('Halo admin GarCep, saya mau tanya.') }}">@include('partials.ikon', ['nama' => 'chat'])<span>Chat admin<strong>{{ config('garcep.admin_hp') }}</strong></span></a></li>
        <li><a target="_blank" rel="noopener" href="https://instagram.com/{{ config('garcep.instagram') }}">@include('partials.ikon', ['nama' => 'kamera'])<span>Instagram<strong>{{ '@'.config('garcep.instagram') }}</strong></span></a></li>
        <li><a href="#lapor">@include('partials.ikon', ['nama' => 'lapor'])<span>Ada masalah?<strong>Lapor Bos</strong></span></a></li>
    </ul>
</div></section>

<footer class="kaki"><div class="wadah">
    <div class="kaki-isi">
        <div class="kaki-merek">
            <img src="{{ asset('img/logo.png') }}" alt="GarCep" width="92" height="92">
            <p>Ojek dan jasa titip anak Tuntungan. Dijemput, dibelikan, diantarkan.</p>
        </div>
        <nav aria-label="Layanan">
            <h3>Layanan</h3>
            @foreach ($layanans as $layanan)
                <a href="#rakit" data-pilih="{{ $layanan->kode }}">{{ $layanan->nama }}</a>
            @endforeach
        </nav>
        <nav aria-label="Jelajah">
            <h3>Jelajah</h3>
            <a href="#jurus">Jurus andalan</a>
            <a href="#cara">Cara pesan</a>
            <a href="#rakit">Rakit pesanan</a>
            <a target="_blank" rel="noopener" href="{{ config('garcep.grup_wa') }}">Grup komunitas</a>
        </nav>
        <div>
            <h3>Jam jalan</h3>
            <p>Ready setiap hari<br><strong class="jam-besar">07.00-24.00</strong></p>
            <ul class="bayar"><li>Tunai</li><li>QRIS</li><li>Transfer</li></ul>
        </div>
    </div>
    <p class="kaki-besar" aria-hidden="true">Gerak Antar Cepat</p>
    <p class="kaki-bawah">&copy; {{ date('Y') }} GarCep, Tuntungan</p>
</div></footer>
@endsection
