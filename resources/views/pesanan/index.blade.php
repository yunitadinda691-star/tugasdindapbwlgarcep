@extends('layouts.admin')

@section('title', 'Pesanan')

@section('content')
    <div class="kepala">
        <h1>Pesanan</h1>
        <a class="tombol gelap" href="{{ route('pesanan.create') }}">Catat pesanan</a>
    </div>

    <form class="saring" method="GET" action="{{ route('pesanan.index') }}">
        <div class="isian">
            <label for="q">Kode atau nama pelanggan</label>
            <input id="q" type="search" name="q" value="{{ $q }}">
        </div>
        <div class="isian">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">Semua</option>
                @foreach (['berjalan', 'selesai', 'dibatalkan'] as $pilihan)
                    <option value="{{ $pilihan }}" @selected($status === $pilihan)>{{ ucfirst($pilihan) }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="tombol gelap">Cari</button>
    </form>

    @if ($pesanans->isEmpty())
        @if ($q !== '' || $status)
            <p>Tidak ada pesanan yang cocok. <a href="{{ route('pesanan.index') }}">Tampilkan semua</a>.</p>
        @else
            <div class="kartu kosong">
                @include('partials.ikon', ['nama' => 'daftar'])
                <div>
                    <h3>Belum ada pesanan</h3>
                    <p>Pesanan yang dicatat akan muncul di sini.</p>
                </div>
            </div>
        @endif
    @else
        @include('partials.tabel-pesanan')
        {{ $pesanans->links('partials.halaman') }}
    @endif
@endsection
