@extends('layouts.admin')

@section('title', 'Lokasi')

@section('content')
    <h1>Lokasi</h1>
    <p>Isi jarak dari kampus Tuntungan sesuai Google Maps. Angka ini dipakai untuk menghitung saran ongkos.</p>

    <form class="kartu form-baris" method="POST" action="{{ route('lokasi.store') }}">
        @csrf
        <div class="isian"><label for="nama">Nama lokasi</label><input id="nama" type="text" name="nama" maxlength="60" required></div>
        <div class="isian"><label for="jarak_km">Jarak (km)</label><input id="jarak_km" type="number" name="jarak_km" step="0.1" min="0" max="200" required></div>
        <button type="submit" class="tombol gelap">Tambah lokasi</button>
    </form>

    <div class="kartu gulir">
        <table class="tabel-ubah">
            <thead>
                <tr>
                    <th scope="col">Nama lokasi</th>
                    <th scope="col">Jarak (km)</th>
                    <th scope="col"><span class="tersembunyi">Aksi</span></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($lokasis as $lokasi)
                    <tr>
                        <td><input form="edit-{{ $lokasi->id }}" type="text" name="nama" value="{{ $lokasi->nama }}" aria-label="Nama lokasi" required></td>
                        <td><input form="edit-{{ $lokasi->id }}" type="number" name="jarak_km" value="{{ $lokasi->jarak_km }}" step="0.1" min="0" max="200" aria-label="Jarak" required></td>
                        <td>
                            <div class="tombol-baris">
                                <form id="edit-{{ $lokasi->id }}" method="POST" action="{{ route('lokasi.update', $lokasi) }}">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="tombol kecil">Simpan</button>
                                </form>
                                <form method="POST" action="{{ route('lokasi.destroy', $lokasi) }}" onsubmit="return confirm('Hapus lokasi ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="tautan hapus">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
