<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $event->nama_event }} - Eventra</title>

    <link rel="stylesheet" href="{{ asset('css/00-variables.css') }}">
    <link rel="stylesheet" href="{{ asset('css/13-detail-event.css') }}">
</head>

<body>

    <main class="detail-event-container">

        <a href="/events" class="detail-back">
            <span>←</span> Kembali ke Temukan Event
        </a>

        <section class="detail-event-hero">

            <div class="detail-event-poster">
                @if ($event->gambar)
                    <img
                        src="{{ asset('storage/' . $event->gambar) }}"
                        alt="{{ $event->nama_event }}">
                @else
                    <div class="detail-no-poster">
                        Poster event belum tersedia
                    </div>
                @endif
            </div>

            <div class="detail-event-summary">

                <span class="detail-category">
                    {{ $event->jenis_event }}
                </span>

                <h1>{{ $event->nama_event }}</h1>

                <div class="detail-info-list">

                    <div class="detail-info-item">
                        <span class="detail-info-icon">📅</span>
                        <div>
                            <small>Tanggal Event</small>
                            <strong>
                                @if ($event->tanggal_event)
                                    {{ \Carbon\Carbon::parse($event->tanggal_event)->translatedFormat('d F Y') }}
                                @else
                                    Belum ditentukan
                                @endif
                            </strong>
                        </div>
                    </div>

                    <div class="detail-info-item">
                        <span class="detail-info-icon">📍</span>
                        <div>
                            <small>Lokasi</small>
                            <strong>{{ $event->lokasi ?? 'Belum ditentukan' }}</strong>
                        </div>
                    </div>

                    <div class="detail-info-item">
                        <span class="detail-info-icon">🏆</span>
                        <div>
                            <small>Tingkat Event</small>
                            <strong>{{ $event->tingkat }}</strong>
                        </div>
                    </div>

                </div>

                <div class="detail-price-list">

                    <div class="detail-price-item">
                        <small>Harga Pendaftaran Peserta</small>
                        <strong>
                            @if ($event->harga == 0)
                                Gratis
                            @else
                                Rp{{ number_format($event->harga, 0, ',', '.') }}
                            @endif
                        </strong>
                    </div>

                    <div class="detail-price-item">
                        <small>Harga Tiket Penonton</small>
                        <strong>
                            @if ($event->htm == 0)
                                Gratis
                            @else
                                Rp{{ number_format($event->htm, 0, ',', '.') }}
                            @endif
                        </strong>
                    </div>

                </div>

                <div class="detail-event-actions">

                    @if (session('user_id') == $event->id_user)

                        <a href="/edit_event/{{ $event->id_event }}"
                           class="detail-btn detail-btn-edit">
                            Edit Event
                        </a>

                        <a href="/delete_event/{{ $event->id_event }}"
                           class="detail-btn detail-btn-delete">
                            Hapus Event
                        </a>

                    @endif

                    @if (session('user_id'))

                        <a href="/detail_tiket/{{ $event->id_event }}"
                           class="detail-btn detail-btn-primary">
                            Beli Tiket Penonton
                        </a>

                        <a href="/detail_peserta/{{ $event->id_event }}"
                           class="detail-btn detail-btn-outline">
                            Daftar sebagai Peserta
                        </a>

                    @else

                        <p class="detail-login-notice">
                            Silakan login untuk membeli tiket atau mendaftar sebagai peserta.
                        </p>

                    @endif

                </div>

            </div>

        </section>

        <section class="detail-content-section">

            <div class="detail-content-card">
                <h2>Deskripsi Event</h2>

                <div class="detail-description">
                    {!! nl2br(e($event->detail_deskripsi)) !!}
                </div>
            </div>

            <div class="detail-content-card">
                <h2>Syarat & Ketentuan</h2>

                <div class="detail-description">
                    {!! nl2br(e($event->syarat_ketentuan ?? 'Belum ada syarat dan ketentuan.')) !!}
                </div>
            </div>

        </section>

    </main>

</body>
</html>