<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title') - Admin GarCep</title>
    <link rel="icon" type="image/png" href="{{ asset('img/ikon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/garcep.css') }}?v=2">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v=2">
</head>
<body class="panel">
<aside class="samping">
    <a class="merek" href="{{ route('dashboard') }}"><img src="{{ asset('img/logo.png') }}" alt="" width="52" height="52"><span>GarCep<small>Panel admin</small></span></a>
    <nav aria-label="Menu admin">
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'is-active' : '' }}">@include('partials.ikon', ['nama' => 'dashboard']) Dashboard</a>
        <a href="{{ route('pesanan.index') }}" class="{{ request()->routeIs('pesanan.*') ? 'is-active' : '' }}">@include('partials.ikon', ['nama' => 'daftar']) Pesanan</a>
        <a href="{{ route('driver.index') }}" class="{{ request()->routeIs('driver.*') ? 'is-active' : '' }}">@include('partials.ikon', ['nama' => 'orang']) Driver</a>
        <a href="{{ route('lokasi.index') }}" class="{{ request()->routeIs('lokasi.*') ? 'is-active' : '' }}">@include('partials.ikon', ['nama' => 'lokasi']) Lokasi</a>
        <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'is-active' : '' }}">@include('partials.ikon', ['nama' => 'laporan']) Laporan</a>
        <a href="{{ route('pengaturan.index') }}" class="{{ request()->routeIs('pengaturan.*') ? 'is-active' : '' }}">@include('partials.ikon', ['nama' => 'atur']) Pengaturan</a>
    </nav>
    <form method="post" action="{{ route('logout') }}">@csrf<button>@include('partials.ikon', ['nama' => 'keluar'])Keluar</button></form>
</aside>
<main class="ruang">
    @if (session('sukses'))
        <p class="kabar sukses" role="status">{{ session('sukses') }}</p>
    @endif
    @if (session('gagal'))
        <p class="kabar gagal" role="alert">{{ session('gagal') }}</p>
    @endif
    @if ($errors->any())
        <div class="kabar gagal" role="alert">
            @foreach ($errors->all() as $pesan)
                <div>{{ $pesan }}</div>
            @endforeach
        </div>
    @endif

    @yield('content')
</main>
<script src="{{ asset('js/garcep.js') }}?v=2"></script>
</body>
</html>
