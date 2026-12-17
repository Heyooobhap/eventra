<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Peserta — {{ $event->nama_event }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/00-variables.css') }}">
    <link rel="stylesheet" href="{{ asset('css/15-checkout-event.css') }}">
</head>
<body>
    <main class="checkout-shell">
        <a class="checkout-back" href="/detail_event/{{ $event->id_event }}">
            <i class="bi bi-arrow-left"></i>
            Kembali ke detail event
        </a>
        <header class="checkout-heading">
            <span class="checkout-eyebrow">VENTRA / PENDAFTARAN PESERTA</span>
            <h1>Jadilah bagian dari event</h1>
            <p>Periksa informasi event sebelum melanjutkan pendaftaran.</p>
        </header>
        <div class="checkout-grid">
            <section class="checkout-event-card" aria-label="Informasi event">
                <div class="checkout-cover">
                    @if ($event->gambar)
                        <img src="{{ asset('storage/' . $event->gambar) }}" alt="{{ $event->nama_event }}">
                    @else
                        <div class="checkout-cover-empty">
                            <i class="bi bi-image"></i>
                            <span>Poster event belum tersedia</span>
                        </div>
                    @endif
                </div>
                <div class="checkout-event-content">
                    <span class="checkout-category">{{ $event->jenis_event }}</span>
                    <h2>{{ $event->nama_event }}</h2>
                    <div class="checkout-facts">
                        <div class="checkout-fact">
                            <i class="bi bi-calendar-event"></i>
                            <span>
                                <small>Tanggal</small>
                                <strong>
                                    {{ $event->tanggal_event ? \Carbon\Carbon::parse($event->tanggal_event)->translatedFormat('d F Y') : 'Belum ditentukan' }}
                                </strong>
                            </span>
                        </div>
                        <div class="checkout-fact">
                            <i class="bi bi-geo-alt"></i>
                            <span>
                                <small>Lokasi</small>
                                <strong>{{ $event->lokasi ?? 'Belum ditentukan' }}</strong>
                            </span>
                        </div>
                    </div>
                    @if ($event->deskripsi)
                        <p class="checkout-description">{{ $event->deskripsi }}</p>
                    @endif
                    @if ($event->syarat_ketentuan)
                        <div class="checkout-terms">
                            <strong><i class="bi bi-info-circle"></i> Syarat dan ketentuan</strong>
                            <p>{{ $event->syarat_ketentuan }}</p>
                        </div>
                    @endif
                </div>
            </section>
            <aside class="checkout-form-card">
                <div class="checkout-form-icon checkout-form-icon-participant"><i class="bi bi-person-check-fill"></i></div>
                <span class="checkout-eyebrow">PENDAFTARAN</span>
                <h2>Daftar sebagai peserta</h2>
                <p class="checkout-form-intro">Siap mengikuti event ini? Lanjutkan untuk mendaftarkan dirimu.</p>
                <div class="checkout-price">
                    <span>Biaya pendaftaran</span>
                    <strong>
                        @if ($event->harga == 0)
                            Gratis
                        @else
                            Rp{{ number_format($event->harga, 0, ',', '.') }}
                        @endif
                    </strong>
                </div>
                <form action="/detail_peserta/{{ $event->id_event }}" method="POST" class="checkout-form">
                    @csrf
                    <button class="checkout-submit" type="submit">
                        Daftar sebagai peserta
                        <i class="bi bi-arrow-right"></i>
                    </button>
                </form>
                <p class="checkout-secure-note"><i class="bi bi-shield-check"></i> Pastikan informasi event sudah sesuai sebelum mendaftar.</p>
            </aside>
        </div>
    </main>
</body>
</html>
