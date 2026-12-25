<div class="kartu gulir">
    <table>
        <thead>
            <tr>
                <th scope="col">Kode</th>
                <th scope="col">Pelanggan</th>
                <th scope="col">Layanan</th>
                <th scope="col">Rute</th>
                <th scope="col">Driver</th>
                <th scope="col">Status</th>
                <th scope="col" class="angka">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pesanans as $pesanan)
                <tr>
                    <td><a href="{{ route('pesanan.show', $pesanan) }}">{{ $pesanan->kode }}</a><small>{{ $pesanan->created_at->translatedFormat('j M Y, H:i') }}</small></td>
                    <td>{{ $pesanan->nama_pelanggan }}</td>
                    <td>{{ $pesanan->layanan->nama }}</td>
                    <td>@include('partials.rute')</td>
                    <td>{{ $pesanan->driver->nama }}</td>
                    <td><span class="status s-{{ $pesanan->status }}">{{ ucfirst($pesanan->status) }}</span></td>
                    <td class="angka">Rp{{ number_format($pesanan->ongkos + $pesanan->belanja, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
