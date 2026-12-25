<ol class="rute {{ $pesanan->tujuan ? '' : 'tunggal' }}">
    <li>{{ $pesanan->jemput->nama }}</li>
    @if ($pesanan->tujuan)
        <li>{{ $pesanan->tujuan->nama }}</li>
    @endif
</ol>
