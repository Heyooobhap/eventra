<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Keluar — Ventra</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/00-variables.css') }}">
    <link rel="stylesheet" href="{{ asset('css/12-logout-confirmation.css') }}">
</head>
<body class="logout-page">
    <main class="logout-card">
        <span class="logout-icon"><i class="bi bi-box-arrow-right"></i></span>
        <span class="logout-kicker">VENTRA / AKUN</span>
        <h1>Yakin ingin keluar?</h1>
        <p>Sesi akunmu akan diakhiri. Kamu bisa masuk kembali kapan saja.</p>
        <form action="{{ url('/logout') }}" method="POST" class="logout-actions">
            @csrf
            <a class="logout-cancel" href="{{ url('/profile') }}">Tidak, kembali</a>
            <button class="logout-confirm" type="submit">Ya, keluar <i class="bi bi-arrow-right"></i></button>
        </form>
    </main>
</body>
</html>