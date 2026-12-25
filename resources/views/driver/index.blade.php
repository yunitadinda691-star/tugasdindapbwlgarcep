@extends('layouts.admin')

@section('title', 'Driver')

@section('content')
    <h1>Driver</h1>

    <form class="kartu form-baris" method="POST" action="{{ route('driver.store') }}">
        @csrf
        <div class="isian"><label for="nama">Nama</label><input id="nama" type="text" name="nama" maxlength="100" required></div>
        <div class="isian"><label for="no_hp">Nomor WA</label><input id="no_hp" type="tel" name="no_hp" required></div>
        <div class="isian"><label for="kendaraan">Motor</label><input id="kendaraan" type="text" name="kendaraan" maxlength="60" required></div>
        <div class="isian"><label for="plat">Plat</label><input id="plat" type="text" name="plat" maxlength="15" required></div>
        <button type="submit" class="tombol gelap">Tambah driver</button>
    </form>

    @if ($drivers->isEmpty())
        <div class="kartu kosong">
            @include('partials.ikon', ['nama' => 'orang'])
            <div>
                <h3>Belum ada driver</h3>
                <p>Isi form di atas untuk menambahkan driver pertama.</p>
            </div>
        </div>
    @else
    <div class="kartu gulir">
        <table class="tabel-ubah">
            <thead>
                <tr>
                    <th scope="col">Nama</th>
                    <th scope="col">Nomor WA</th>
                    <th scope="col">Motor</th>
                    <th scope="col">Plat</th>
                    <th scope="col">Pesanan</th>
                    <th scope="col"><span class="tersembunyi">Aksi</span></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($drivers as $driver)
                    {{-- Atribut form="..." menghubungkan input di tiap kolom dengan form edit milik baris ini --}}
                    <tr>
                        <td><input form="edit-{{ $driver->id }}" type="text" name="nama" value="{{ $driver->nama }}" aria-label="Nama" required></td>
                        <td><input form="edit-{{ $driver->id }}" type="tel" name="no_hp" value="{{ $driver->no_hp }}" aria-label="Nomor WA" required></td>
                        <td><input form="edit-{{ $driver->id }}" type="text" name="kendaraan" value="{{ $driver->kendaraan }}" aria-label="Motor" required></td>
                        <td><input form="edit-{{ $driver->id }}" type="text" name="plat" value="{{ $driver->plat }}" aria-label="Plat" required></td>
                        <td>{{ $driver->pesanans_count }}</td>
                        <td>
                            <div class="tombol-baris">
                                <form id="edit-{{ $driver->id }}" method="POST" action="{{ route('driver.update', $driver) }}">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="tombol kecil">Simpan</button>
                                </form>
                                <form method="POST" action="{{ route('driver.destroy', $driver) }}" onsubmit="return confirm('Hapus driver ini?');">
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
    @endif
@endsection
