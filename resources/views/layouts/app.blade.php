<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - GarCep</title>
    <link rel="icon" type="image/png" href="{{ asset('img/ikon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/garcep.css') }}?v=2">
</head>
<body>
<header class="atas lengket">
    <div class="wadah atas-isi">
        <a class="logo" href="{{ route('beranda') }}"><img src="{{ asset('img/logo.png') }}" alt="GarCep" width="60" height="60"></a>
        <nav class="menu" aria-label="Menu utama">
                    @foreach (['beranda' => 'Beranda', 'layanan' => 'Layanan', 'jurus' => 'Jurus andalan', 'cara' => 'Cara pesan', 'lapor' => 'Lapor Bos', 'kontak' => 'Kontak'] as $id => $teks)<a href="{{ route('beranda') }}#{{ $id }}">{{ $teks }}</a>@endforeach
        </nav>
        <div class="akun">
            <a class="pintu-admin" href="{{ route('login') }}">@include('partials.ikon', ['nama' => 'kunci']) Login admin</a>
            <a class="tombol kecil" href="{{ route('beranda') }}#rakit">@include('partials.ikon', ['nama' => 'chat']) Pesan sekarang</a>
        </div>
    </div>
</header>
<main class="beranda">
    @yield('content')
</main>
<a class="tombol wa melayang" target="_blank" rel="noopener" href="https://wa.me/{{ $nomorAdmin }}?text={{ urlencode('Halo admin GarCep, saya mau tanya.') }}">@include('partials.ikon', ['nama' => 'chat']) Chat admin</a>
<script src="{{ asset('js/garcep.js') }}?v=2"></script>
</body>
</html>
