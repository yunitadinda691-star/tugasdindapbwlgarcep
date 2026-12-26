<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login admin - GarCep</title>
    <link rel="icon" type="image/png" href="{{ asset('img/ikon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/garcep.css') }}?v=2">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v=2">
</head>
<body class="login">
<section class="login-gambar" aria-hidden="true">
    <p>Semua pesanan, satu meja kendali.</p>
    <img src="{{ asset('img/maskot.webp') }}" alt="" width="932" height="809">
</section>
<main class="login-form">
    <form method="post" action="{{ route('login.proses') }}">
        @csrf
        <a href="{{ route('beranda') }}"><img src="{{ asset('img/logo.png') }}" alt="Kembali ke beranda GarCep" width="84" height="84"></a>
        <h1>Halo, Admin</h1>
        <p>Masukkan kata sandi untuk membuka panel GarCep.</p>
        <label for="password">Kata sandi</label>
        <div class="isian-sandi">
            @include('partials.ikon', ['nama' => 'kunci'])
            <input id="password" name="password" type="password" autocomplete="current-password" required autofocus>
            <button type="button" data-lihat-sandi aria-label="Tampilkan kata sandi" aria-pressed="false">@include('partials.ikon', ['nama' => 'mata'])</button>
        </div>
        @error('password')
            <p class="galat">{{ $message }}</p>
        @enderror
        <button class="tombol gelap penuh">Masuk</button>
    </form>
</main>
<script src="{{ asset('js/garcep.js') }}?v=2"></script>
</body>
</html>
