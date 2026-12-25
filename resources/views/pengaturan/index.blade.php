@extends('layouts.admin')

@section('title', 'Pengaturan')

@section('content')
    <h1>Pengaturan</h1>
    <p>Tarif ini dipakai untuk saran ongkos saat mencatat pesanan. Ongkos tiap pesanan tetap bisa diganti.</p>

    <div class="kisi">
        @foreach ($layanans as $layanan)
            <form class="kartu" method="POST" action="{{ route('pengaturan.tarif', $layanan) }}">
                @csrf
                @method('PUT')
                <h2>@include('partials.ikon', ['nama' => $layanan->kode]) {{ $layanan->nama }}</h2>

                @if ($layanan->kode === 'sewa')
                    <div class="isian"><label>Tarif per jam (Rp) <input type="number" name="tarif_per_jam" value="{{ $layanan->tarif_per_jam }}" min="0" required></label></div>
                @else
                    <div class="isian"><label>Tarif dasar (Rp) <input type="number" name="tarif_dasar" value="{{ $layanan->tarif_dasar }}" min="0" required></label></div>
                    <div class="isian"><label>Berlaku sampai (km) <input type="number" name="km_dasar" value="{{ $layanan->km_dasar }}" min="0" required></label></div>
                    <div class="isian"><label>Tambah per km (Rp) <input type="number" name="tarif_per_km" value="{{ $layanan->tarif_per_km }}" min="0" required></label></div>
                @endif

                @if ($layanan->kode === 'makanan')
                    <div class="isian"><label>Tambah per tempat (Rp) <input type="number" name="tarif_per_tempat" value="{{ $layanan->tarif_per_tempat }}" min="0" required></label></div>
                @endif

                <button type="submit" class="tombol">Simpan</button>
            </form>
        @endforeach
    </div>

    <h2>Ganti kata sandi</h2>
    <form class="kartu form-baris" method="POST" action="{{ route('pengaturan.sandi') }}">
        @csrf
        @method('PUT')
        <div class="isian"><label for="password">Kata sandi baru</label><input id="password" type="password" name="password" minlength="8" autocomplete="new-password" required></div>
        <div class="isian"><label for="password_confirmation">Ulangi kata sandi</label><input id="password_confirmation" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" required></div>
        <button type="submit" class="tombol gelap">Ganti kata sandi</button>
    </form>
@endsection
