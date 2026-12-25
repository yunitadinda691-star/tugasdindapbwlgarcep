@extends('layouts.admin')

@section('title', $pesanan->kode)

@section('content')
    <div class="kepala">
        <h1>{{ $pesanan->kode }}</h1>
        <span class="status s-{{ $pesanan->status }}">{{ ucfirst($pesanan->status) }}</span>
    </div>

    <div class="dua-kolom">
        <div class="kartu">
            <p class="kode">@include('partials.ikon', ['nama' => $pesanan->layanan->kode]) {{ $pesanan->layanan->nama }} <span>{{ $pesanan->created_at->translatedFormat('j F Y, H:i') }}</span></p>
            @include('partials.rute')

            <dl class="rinci">
                <div><dt>Pelanggan</dt><dd>{{ $pesanan->nama_pelanggan }}<br><a target="_blank" rel="noopener" href="https://wa.me/62{{ substr($pesanan->hp_pelanggan, 1) }}">{{ $pesanan->hp_pelanggan }}</a></dd></div>
                <div><dt>Driver</dt><dd>{{ $pesanan->driver->nama }}, {{ $pesanan->driver->plat }}<br><a target="_blank" rel="noopener" href="https://wa.me/62{{ substr($pesanan->driver->no_hp, 1) }}">{{ $pesanan->driver->no_hp }}</a></dd></div>
                @if ($pesanan->rincian)
                    <div><dt>Rincian</dt><dd class="baris-baru">{{ $pesanan->rincian }}</dd></div>
                @endif
                @if ($pesanan->catatan)
                    <div><dt>Catatan</dt><dd>{{ $pesanan->catatan }}</dd></div>
                @endif
                @if ($pesanan->jarak_km)
                    <div><dt>Jarak</dt><dd>{{ $pesanan->jarak_km }} km</dd></div>
                @endif
                @if ($pesanan->jumlah_tempat)
                    <div><dt>Tempat beli</dt><dd>{{ $pesanan->jumlah_tempat }}</dd></div>
                @endif
                @if ($pesanan->durasi_jam)
                    <div><dt>Lama sewa</dt><dd>{{ $pesanan->durasi_jam }} jam</dd></div>
                @endif
                <div><dt>Ongkos</dt><dd>Rp{{ number_format($pesanan->ongkos, 0, ',', '.') }}</dd></div>
                @if ($pesanan->belanja)
                    <div><dt>Harga makanan</dt><dd>Rp{{ number_format($pesanan->belanja, 0, ',', '.') }}</dd></div>
                @endif
            </dl>
            <p class="hasil-tarif"><span>Total, {{ $pesanan->metode_bayar === 'qris' ? 'QRIS' : ucfirst($pesanan->metode_bayar) }}</span> <strong>Rp{{ number_format($pesanan->ongkos + $pesanan->belanja, 0, ',', '.') }}</strong></p>
        </div>

        <div>
            @if ($pesanan->status === 'berjalan')
                <form class="kartu" method="POST" action="{{ route('pesanan.status', $pesanan) }}">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="selesai">
                    @if ($pesanan->layanan->kode === 'makanan')
                        <div class="isian">
                            <label for="belanja">Total belanja sesuai struk (Rp)</label>
                            <input id="belanja" type="number" name="belanja" value="{{ old('belanja') }}" min="1000" required>
                        </div>
                    @endif
                    <button type="submit" class="tombol gelap penuh">Tandai selesai dan sudah dibayar</button>
                </form>

                <form class="kartu" method="POST" action="{{ route('pesanan.update', $pesanan) }}">
                    @csrf
                    @method('PUT')
                    <h2>Edit pesanan</h2>
                    <div class="isian">
                        <label for="kode">Kode (terkunci)</label>
                        <input id="kode" type="text" value="{{ $pesanan->kode }}" readonly>
                    </div>
                    <div class="berdua">
                        <div class="isian">
                            <label for="ongkos">Ongkos (Rp)</label>
                            <input id="ongkos" type="number" name="ongkos" value="{{ old('ongkos', $pesanan->ongkos) }}" min="0" required>
                        </div>
                        <div class="isian">
                            <label for="driver_id">Driver</label>
                            <select id="driver_id" name="driver_id" required>
                                @foreach ($drivers as $driver)
                                    <option value="{{ $driver->id }}" @selected(old('driver_id', $pesanan->driver_id) == $driver->id)>{{ $driver->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="tombol">Simpan perubahan</button>
                </form>
            @endif

            <div class="aksi bawah">
                <a class="tombol putih" href="{{ route('pesanan.index') }}">Semua pesanan</a>
                @if ($pesanan->status === 'berjalan')
                    <form method="POST" action="{{ route('pesanan.status', $pesanan) }}" onsubmit="return confirm('Batalkan pesanan ini?');">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="dibatalkan">
                        <button type="submit" class="tautan">Batalkan</button>
                    </form>
                @endif
                <form method="POST" action="{{ route('pesanan.destroy', $pesanan) }}" onsubmit="return confirm('Hapus pesanan ini? Data yang dihapus tidak bisa dikembalikan.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="tautan hapus">Hapus</button>
                </form>
            </div>
        </div>
    </div>
@endsection
