@extends('layouts.admin')

@section('title', 'Laporan')

@section('content')
    <div class="kepala">
        <h1>Laporan pesanan</h1>
        <button class="tombol putih" type="button" onclick="window.print()">Cetak laporan</button>
    </div>

    <form class="saring" method="GET" action="{{ route('laporan.index') }}">
        <div class="isian"><label for="dari">Dari</label><input id="dari" type="date" name="dari" value="{{ $dari }}"></div>
        <div class="isian"><label for="sampai">Sampai</label><input id="sampai" type="date" name="sampai" value="{{ $sampai }}"></div>
        <button type="submit" class="tombol gelap">Tampilkan</button>
    </form>

    <dl class="ringkas">
        <div><dt>Semua pesanan</dt><dd>{{ $total }}</dd></div>
        <div><dt>Selesai</dt><dd>{{ $selesai }}</dd></div>
        <div><dt>Dibatalkan</dt><dd>{{ $dibatalkan }}</dd></div>
        <div><dt>Total ongkos</dt><dd>Rp{{ number_format($totalOngkos, 0, ',', '.') }}</dd></div>
    </dl>

    <h2>Per layanan</h2>
    <div class="kartu gulir">
        <table>
            <thead><tr><th scope="col">Layanan</th><th scope="col" class="angka">Pesanan selesai</th><th scope="col" class="angka">Ongkos</th></tr></thead>
            <tbody>
                @foreach ($perLayanan as $layanan)
                    <tr>
                        <td>{{ $layanan->nama }}</td>
                        <td class="angka">{{ $layanan->jumlah }}</td>
                        <td class="angka">Rp{{ number_format($layanan->total_ongkos ?? 0, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <h2>Per driver</h2>
    <div class="kartu gulir">
        <table>
            <thead><tr><th scope="col">Driver</th><th scope="col" class="angka">Pesanan selesai</th><th scope="col" class="angka">Ongkos</th></tr></thead>
            <tbody>
                @if ($perDriver->isEmpty())
                    <tr><td colspan="3">Belum ada driver.</td></tr>
                @endif
                @foreach ($perDriver as $driver)
                    <tr>
                        <td>{{ $driver->nama }}</td>
                        <td class="angka">{{ $driver->jumlah }}</td>
                        <td class="angka">Rp{{ number_format($driver->total_ongkos ?? 0, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
