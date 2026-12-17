<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beli Tiket Penonton — {{ $event->nama_event }}</title>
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
            <span class="checkout-eyebrow">VENTRA / TIKET PENONTON</span>
            <h1>Amankan tempatmu</h1>
            <p>Pilih jumlah tiket untuk event yang ingin kamu hadiri.</p>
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
                </div>
            </section>
            <aside class="checkout-form-card">
                <div class="checkout-form-icon"><i class="bi bi-ticket-perforated-fill"></i></div>
                <span class="checkout-eyebrow">PESAN TIKET</span>
                <h2>Tiket penonton</h2>
                <p class="checkout-form-intro">Tentukan berapa tiket yang ingin dibeli.</p>
                <div class="checkout-price">
                    <span>Harga per tiket</span>
                    <strong>
                        @if ($event->htm == 0)
                            Gratis
                        @else
                            Rp{{ number_format($event->htm, 0, ',', '.') }}
                        @endif
                    </strong>
                </div>
                <form action="/detail_tiket/{{ $event->id_event }}" method="POST" class="checkout-form">
                    @csrf
                    <label for="jumlah">Jumlah tiket</label>
                    <div class="checkout-input-wrap">
                        <i class="bi bi-people"></i>
                        <input
                            id="jumlah"
                            type="number"
                            name="jumlah"
                            value="{{ old('jumlah', 1) }}"
                            min="1"
                            step="1"
                            placeholder="Masukkan jumlah tiket"
                            required>
                        <span>tiket</span>
                    </div>
                    @error('jumlah')
                        <p class="checkout-error" role="alert">{{ $message }}</p>
                    @enderror
                    <button class="checkout-submit" type="submit">
                        Lanjutkan pembelian
                        <i class="bi bi-arrow-right"></i>
                    </button>
                </form>
                <p class="checkout-secure-note"><i class="bi bi-shield-check"></i> Detail pesanan akan ditampilkan sebelum pembayaran.</p>
            </aside>
        </div>
    </main>
</body>
</html>
