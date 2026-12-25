@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <section class="sambutan">
        <div>
            <p>{{ now()->translatedFormat('l, j F Y') }}</p>
            <h1>Halo, Admin</h1>
            <p>{{ $berjalan->count() }} pesanan sedang berjalan.</p>
        </div>
        <a class="tombol" href="{{ route('pesanan.create') }}">@include('partials.ikon', ['nama' => 'tambah']) Catat pesanan</a>
    </section>

    <dl class="angka-utama">
        <div class="emas">@include('partials.ikon', ['nama' => 'uang'])<dt>Ongkos masuk hari ini</dt><dd>Rp{{ number_format($ongkosHariIni, 0, ',', '.') }}</dd></div>
        <div>@include('partials.ikon', ['nama' => 'daftar'])<dt>Pesanan hari ini</dt><dd>{{ $pesananHariIni }}</dd></div>
        <div>@include('partials.ikon', ['nama' => 'orang'])<dt>Jumlah driver</dt><dd>{{ $jumlahDriver }}</dd></div>
    </dl>

    @if ($berjalan->isNotEmpty())
        <h2>Sedang berjalan</h2>
        @include('partials.tabel-pesanan', ['pesanans' => $berjalan])
    @endif

    <h2>Pesanan 14 hari terakhir</h2>
    @if (array_sum(array_column($grafik, 'jumlah')) === 0)
        <div class="kartu kosong">
            @include('partials.ikon', ['nama' => 'daftar'])
            <div>
                <h3>Belum ada pesanan</h3>
                @if ($jumlahDriver === 0)
                    <p>Tambahkan driver dulu, setelah itu pesanan bisa dicatat.</p>
                    <a class="tombol" href="{{ route('driver.index') }}">Tambah driver</a>
                @else
                    <p>Grafiknya muncul setelah pesanan pertama dicatat.</p>
                @endif
            </div>
        </div>
    @else
    <ol class="kartu grafik">
        @foreach ($grafik as $data)
            <li>
                <span class="nilai-batang">{{ $data['jumlah'] }}</span>
                <span class="batang" style="height: {{ min($data['jumlah'] * 40, 200) }}px"></span>
                <span class="tgl">{{ $data['tanggal'] }}</span>
            </li>
        @endforeach
    </ol>
    @endif
@endsection
