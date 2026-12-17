<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat akun — Ventra</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/00-variables.css') }}">
    <link rel="stylesheet" href="{{ asset('css/06-auth-register-login.css') }}">
</head>
<body class="ventra-register-page">
    <main class="register-shell">
        <section class="register-story">
            <a href="/register" class="register-brand" aria-label="Ventra">
                <span class="register-brand-mark">E</span>
                <span>Ventra<span class="register-brand-star">★</span></span>
            </a>
            <div class="register-story-copy">
                <span class="register-overline"><span></span> MULAI DARI SINI</span>
                <h1>Tempat hal seru<br>berikutnya <em>dimulai.</em></h1>
                <p>Kompetisi, komunitas, dan pengalaman baru—temukan yang cocok buat ceritamu.</p>
            </div>
            <div class="register-story-note">
                <span class="note-ticket"><i class="bi bi-ticket-perforated-fill"></i></span>
                <span><strong>Satu akun, banyak cerita.</strong><br>Event pilihanmu menunggu.</span>
                <span class="note-star">✳</span>
            </div>
            <span class="register-side-caption">VENTRA / EVENT & ACHIEVEMENT</span>
        </section>
        <section class="register-form-panel">
            <div class="register-form-card">
                <span class="register-form-kicker">AKUN BARU</span>
                <h2>Gabung ke Ventra</h2>
                <p class="register-intro">Buat akun untuk mulai menjelajah dan ikut event pilihanmu.</p>
                @if (session('registration_success'))
                    <div class="registration-message-shell">
                        <input class="toast-dismiss-toggle" type="checkbox" id="registration-toast-dismiss">
                        <div class="registration-toast" role="status">
                            <span class="toast-check"><i class="bi bi-check-lg"></i></span>
                            <span>{{ session('registration_success') }}</span>
                            <label for="registration-toast-dismiss" class="toast-dismiss" aria-label="Tutup notifikasi">&times;</label>
                        </div>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="register-errors" role="alert">
                        @foreach ($errors->all() as $error)
                            <p><i class="bi bi-exclamation-circle"></i> {{ $error }}</p>
                        @endforeach
                    </div>
                @endif
                <form action="{{ url('/register') }}" method="POST" class="register-form">
                    @csrf
                    <label for="nama">Nama lengkap</label>
                    <div class="register-input-wrap">
                        <i class="bi bi-person"></i>
                        <input id="nama" type="text" name="nama" value="{{ old('nama') }}" placeholder="Nama yang ingin ditampilkan" autocomplete="name" required>
                    </div>
                    <label for="email">Email</label>
                    <div class="register-input-wrap">
                        <i class="bi bi-envelope"></i>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required>
                    </div>
                    <label for="password">Password</label>
                    <div class="register-input-wrap">
                        <i class="bi bi-lock"></i>
                        <input id="password" type="password" name="password" placeholder="Buat password" autocomplete="new-password" required>
                    </div>
                    <button class="register-submit" type="submit">Buat akun <i class="bi bi-arrow-up-right"></i></button>
                </form>
                <p class="register-login-prompt">Sudah punya akun? <a href="{{ url('/login') }}">Masuk di sini</a></p>
                <p class="register-footnote"><i class="bi bi-shield-check"></i> Data akunmu tersimpan dengan aman.</p>
            </div>
            <span class="register-copyright">© {{ date('Y') }} Ventra. Temukan eventmu.</span>
        </section>
    </main>
</body>
</html>