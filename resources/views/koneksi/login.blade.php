<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Ventra</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/00-variables.css') }}">
    <link rel="stylesheet" href="{{ asset('css/06-auth-register-login.css') }}">
</head>
<body class="ventra-login-page">
    <main class="register-shell">
        <section class="register-story login-story">
            <a href="/register" class="register-brand" aria-label="Ventra">
                <span class="register-brand-mark">E</span>
                <span>Ventra<span class="register-brand-star">★</span></span>
            </a>
            <div class="register-story-copy">
                <span class="register-overline"><span></span> SELAMAT DATANG  </span>
                <h1>Cari Event <br> Bersama <em>Ventra.</em></h1>
            </div>
            <span class="register-side-caption">VENTRA / Event & Experience</span>
        </section>
        <section class="register-form-panel">
            <div class="register-form-card">
                <h2>Masuk ke Ventra</h2>
                <p class="register-intro">Gunakan email dan password akunmu untuk melanjutkan.</p>
                @if ($errors->any())
                    <div class="register-errors" role="alert">
                        @foreach ($errors->all() as $error)
                            <p><i class="bi bi-exclamation-circle"></i> {{ $error }}</p>
                        @endforeach
                    </div>
                @endif
                <form action="{{ url('/login') }}" method="POST" class="register-form">
                    @csrf
                    <label for="email">Email</label>
                    <div class="register-input-wrap">
                        <i class="bi bi-envelope"></i>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required>
                    </div>
                    <label for="password">Password</label>
                    <div class="register-input-wrap">
                        <i class="bi bi-lock"></i>
                        <input id="password" type="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required>
                    </div>
                    <button class="register-submit" type="submit">Masuk <i class="bi bi-arrow-up-right"></i></button>
                </form>
                <p class="register-login-prompt">Belum punya akun? <a href="{{ url('/register') }}">Daftar di sini</a></p>
                <p class="register-footnote"><i class="bi bi-shield-check"></i> Login aman, perjalananmu lanjut.</p>
            </div>
            <span class="register-copyright">© {{ date('Y') }} Ventra. Temukan eventmu.</span>
        </section>
    </main>
</body>
</html>