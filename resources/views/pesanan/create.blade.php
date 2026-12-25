@extends('layouts.admin')

@section('title', 'Catat pesanan')

@section('content')
    <h1>Catat pesanan</h1>

    @if ($drivers->isEmpty())
        <p class="kabar gagal">Belum ada driver. <a href="{{ route('driver.index') }}">Tambah driver dulu</a>, baru pesanan bisa disimpan.</p>
    @endif

    <form method="POST" action="{{ route('pesanan.store') }}" class="kartu lebar-form" data-form-pesanan>
        @csrf

        <p>Kode otomatis: <span class="kode-chip">{{ $kodeBerikutnya }}</span></p>

        <div class="berdua">
            <div class="isian">
                <label for="nama_pelanggan">Nama pelanggan</label>
                <input id="nama_pelanggan" type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" maxlength="100" required>
            </div>
            <div class="isian">
                <label for="hp_pelanggan">Nomor WA</label>
                <input id="hp_pelanggan" type="tel" name="hp_pelanggan" value="{{ old('hp_pelanggan') }}" placeholder="08xxxxxxxxxx" required>
            </div>
        </div>

        {{-- Tarif dititipkan di atribut data-*, lalu dibaca public/js/garcep.js untuk menghitung saran ongkos --}}
        <fieldset class="pilih-layanan">
            <legend>Layanan</legend>
            @foreach ($layanans as $layanan)
                <label>
                    <input type="radio" name="layanan_id" value="{{ $layanan->id }}"
                           data-kode="{{ $layanan->kode }}"
                           data-tarif-dasar="{{ $layanan->tarif_dasar }}"
                           data-km-dasar="{{ $layanan->km_dasar }}"
                           data-tarif-per-km="{{ $layanan->tarif_per_km }}"
                           data-tarif-per-tempat="{{ $layanan->tarif_per_tempat }}"
                           data-tarif-per-jam="{{ $layanan->tarif_per_jam }}"
                           @checked(old('layanan_id', $layanans->first()->id) == $layanan->id)>
                    <span>@include('partials.ikon', ['nama' => $layanan->kode]) {{ $layanan->nama }}</span>
                </label>
            @endforeach
        </fieldset>

        {{-- data-untuk: isian hanya tampil untuk layanan yang disebut --}}
        <div class="berdua">
            <div class="isian">
                <label for="jemput_id">Dari</label>
                <select id="jemput_id" name="jemput_id" required>
                    <option value="">Pilih lokasi</option>
                    @foreach ($lokasis as $lokasi)
                        <option value="{{ $lokasi->id }}" data-jarak="{{ $lokasi->jarak_km }}" @selected(old('jemput_id') == $lokasi->id)>{{ $lokasi->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="isian" data-untuk="orang barang makanan">
                <label for="tujuan_id">Ke</label>
                <select id="tujuan_id" name="tujuan_id" required>
                    <option value="">Pilih lokasi</option>
                    @foreach ($lokasis as $lokasi)
                        <option value="{{ $lokasi->id }}" data-jarak="{{ $lokasi->jarak_km }}" @selected(old('tujuan_id') == $lokasi->id)>{{ $lokasi->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="isian" data-untuk="sewa">
                <label for="durasi_jam">Berapa jam?</label>
                <input id="durasi_jam" type="number" name="durasi_jam" value="{{ old('durasi_jam', 1) }}" min="1" max="24" required>
            </div>
        </div>

        <div class="isian" data-untuk="makanan">
            <label for="jumlah_tempat">Beli di berapa tempat?</label>
            <input id="jumlah_tempat" type="number" name="jumlah_tempat" value="{{ old('jumlah_tempat', 1) }}" min="1" max="5" required>
        </div>
        <div class="isian" data-untuk="barang makanan">
            <label for="rincian">Rincian barang atau makanan</label>
            <textarea id="rincian" name="rincian" rows="2" maxlength="1000" required>{{ old('rincian') }}</textarea>
        </div>
        <div class="isian">
            <label for="catatan">Detail alamat atau catatan (boleh kosong)</label>
            <input id="catatan" type="text" name="catatan" value="{{ old('catatan') }}" maxlength="200">
        </div>

        <fieldset class="pilih-bayar">
            <legend>Bayar pakai</legend>
            @foreach (['tunai' => 'Tunai', 'qris' => 'QRIS', 'transfer' => 'Transfer'] as $nilai => $teks)
                <label>
                    <input type="radio" name="metode_bayar" value="{{ $nilai }}" @checked(old('metode_bayar', 'tunai') === $nilai)>
                    <span>{{ $teks }}</span>
                </label>
            @endforeach
        </fieldset>

        <div class="berdua">
            <div class="isian">
                <label for="ongkos">Ongkos (Rp)</label>
                <input id="ongkos" type="number" name="ongkos" value="{{ old('ongkos') }}" min="0" required>
            </div>
            <div class="isian">
                <label for="driver_id">Driver</label>
                <select id="driver_id" name="driver_id" required>
                    <option value="">Pilih driver</option>
                    @foreach ($drivers as $driver)
                        <option value="{{ $driver->id }}" @selected(old('driver_id') == $driver->id)>{{ $driver->nama }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <p class="bantuan" data-info aria-live="polite">Saran ongkos muncul setelah lokasi dipilih.</p>

        <button type="submit" class="tombol gelap penuh">Simpan pesanan</button>
    </form>
@endsection
