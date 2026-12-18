<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lanjutkan Pembayaran Peserta — Ventra</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/00-variables.css') }}">
    <link rel="stylesheet" href="{{ asset('css/16-payment-next-step.css') }}">
</head>
<body>
    <header class="payment-topbar">
        <a class="payment-logo" href="/dashboard">Eventra<span>.</span></a>
        <span class="payment-secure"><i class="bi bi-shield-check"></i> Pembayaran aman</span>
    </header>
    <main class="payment-shell">
        <nav class="payment-steps" aria-label="Tahapan pendaftaran">
            <span class="payment-step payment-step-done"><i class="bi bi-check-lg"></i> Pendaftaran</span>
            <span class="payment-step-line"></span>
            <span class="payment-step payment-step-current"><i class="bi bi-credit-card"></i> Pembayaran</span>
            <span class="payment-step-line"></span>
            <span class="payment-step"><i class="bi bi-check-lg"></i> Selesai</span>
        </nav>
        <section class="payment-intro">
            <span class="payment-success-icon payment-success-icon-participant"><i class="bi bi-check-lg"></i></span>
            <div>
                <span class="payment-eyebrow">PENDAFTARAN BERHASIL DIBUAT</span>
                <h1>Pendaftaranmu tercatat, {{ $user->nama }}.</h1>
                <p>Lanjutkan pembayaran untuk menyelesaikan pendaftaran sebagai peserta.</p>
            </div>
        </section>
        <div class="payment-content">
            <section class="payment-order-card">
                <div class="payment-order-body">
                    <span class="payment-type payment-type-participant"><i class="bi bi-person-check-fill"></i> Peserta event</span>
                    <h2>Ringkasan pendaftaran</h2>
                    <div class="payment-order-details">
                        <div><span>ID Peserta</span><strong>#{{ $peserta->id_peserta }}</strong></div>
                        <div><span>ID Event</span><strong>#{{ $peserta->id_event }}</strong></div>
                        <div><span>Nama peserta</span><strong>{{ $user->nama }}</strong></div>
                        <div><span>Status pendaftaran</span><strong>{{ ucfirst($peserta->status_pendaftaran) }}</strong></div>
                    </div>
                </div>
            </section>
            <aside class="payment-action-card">
                <span class="payment-eyebrow">LANGKAH BERIKUTNYA</span>
                <h2>Status pesanan</h2>
                <span class="payment-pending-status"><i class="bi bi-clock-fill"></i> Menunggu pembayaran</span>
                <p class="payment-action-copy">Selesaikan pembayaran untuk menuntaskan pendaftaran event.</p>
                <a class="payment-primary-button" href="/pembayaran_tiket_peserta/{{ $peserta->id_peserta }}">
                    Lanjut ke pembayaran <i class="bi bi-arrow-right"></i>
                </a>
                <a class="payment-secondary-button" href="/tiket_saya/{{ session('user_id') }}">
                    Lihat event saya
                </a>
                <p class="payment-security-note"><i class="bi bi-lock-fill"></i> Pembayaran diproses dengan aman.</p>
            </aside>
        </div>
    </main>
</body>
</html>
