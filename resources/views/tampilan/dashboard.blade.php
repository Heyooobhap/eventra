<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ventra — Temukan Event Favoritmu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/00-variables.css') }}">
    <link rel="stylesheet" href="{{ asset('css/01-navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/05-dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/07-dashboard-notifikasi-carousel.css') }}">
</head>
<body id="top" class="ventra-page">
    @include('tampilan.navbar')
    <main>
        @php
            $featuredEvents = $rekomendasi->take(3)->values();
            $tingkatSections = [
                ['title' => 'Sedang tren'],
                ['title' => 'Internasional'],
                ['title' => 'Nasional'],
                ['title' => 'Daerah'],
                ['title' => 'Kampus'],
            ];
        @endphp
        <section class="ventra-carousel" aria-label="Sorotan event Ventra">
            <div class="container carousel-shell">
                <div class="featured-layout">
                    <div class="featured-carousel">
                        @for ($index = 0; $index < 3; $index++)
                            <input class="carousel-choice" type="radio" name="featured-carousel" id="featured-carousel-{{ $index + 1 }}" aria-label="Tampilkan gambar {{ $index + 1 }}" @if ($index === 0) checked @endif>
                        @endfor
                        <div class="carousel-stage">
                            <div class="carousel-track">
                                @for ($index = 0; $index < 5; $index++)
                                    @php
                                        $slideNumber = (($index + 2) % 3) + 1;
                                        $event = $rekomendasi->get($slideNumber - 1);
                                    @endphp
                                    <a class="carousel-slide {{ $event ? '' : 'is-placeholder carousel-placeholder-' . $slideNumber }}" href="{{ $event ? '/detail_event/' . $event->id_event : '/events' }}" aria-label="{{ $event ? 'Lihat event ' . $event->nama_event : 'Gambar ' . $slideNumber }}" @if ($index === 0 || $index === 4) aria-hidden="true" tabindex="-1" @endif>
                                        @if ($event && $event->gambar)
                                            <img class="carousel-banner-image"
                                                src="{{ asset('storage/' . $event->gambar) }}"
                                                alt="{{ $event->nama_event }}">
                                        @else
                                            <span class="carousel-placeholder-art" aria-hidden="true">
                                                <span class="placeholder-outline"></span>
                                                <span class="placeholder-word">Templatenya mas krisna</span>
                                            </span>
                                        @endif
                                        <span class="carousel-banner-shade" aria-hidden="true"></span>
                                    </a>
                                @endfor
                            </div>
                            <div class="carousel-control-states">
                                @for ($index = 0; $index < 3; $index++)
                                    @php
                                        $previousSlide = $index === 0 ? 3 : $index;
                                        $nextSlide = $index === 2 ? 1 : $index + 2;
                                    @endphp
                                    <div class="carousel-control-state carousel-control-state-{{ $index + 1 }}">
                                        <label for="featured-carousel-{{ $previousSlide }}" class="carousel-arrow" aria-label="Gambar sebelumnya"><i class="bi bi-arrow-left"></i></label>
                                        <label for="featured-carousel-{{ $nextSlide }}" class="carousel-arrow" aria-label="Gambar berikutnya"><i class="bi bi-arrow-right"></i></label>
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </div>
                    <aside class="featured-event-panel" aria-label="Deskripsi event pilihan">
                        <div class="featured-event-track">
                            @for ($index = 0; $index < 5; $index++)
                                @php
                                    $slideNumber = (($index + 2) % 3) + 1;
                                    $event = $featuredEvents->get($slideNumber - 1);
                                @endphp
                                <article class="featured-event-info" data-event-info="{{ $index }}" aria-hidden="{{ $index === 1 ? 'false' : 'true' }}">
                                    @if ($event)
                                        <span class="featured-event-kicker"><i class="bi bi-stars"></i> EVENT PILIHAN</span>
                                        <span class="featured-event-category">{{ $event->tingkat }} · {{ $event->jenis_event }}</span>
                                        <h2>{{ $event->nama_event }}</h2>
                                        <p>{{ \Illuminate\Support\Str::limit(strip_tags($event->deskripsi), 220) }}</p>
                                        <div class="featured-event-meta">
                                            <span><i class="bi bi-calendar3"></i> {{ $event->tanggal_event ? \Carbon\Carbon::parse($event->tanggal_event)->translatedFormat('d M Y') : 'Tanggal belum tersedia' }}</span>
                                            <strong>{{ $event->harga == 0 ? 'Gratis' : 'Rp' . number_format($event->harga, 0, ',', '.') }}</strong>
                                        </div>
                                        <a class="featured-event-link" href="/detail_event/{{ $event->id_event }}">Lihat detail event <i class="bi bi-arrow-right"></i></a>
                                    @else
                                        <span class="featured-event-kicker"><i class="bi bi-stars"></i> EVENT PILIHAN</span>
                                        <h2>Jelajahi event Ventra</h2>
                                        <p>Temukan pengalaman menarik dari berbagai kategori event.</p>
                                        <a class="featured-event-link" href="/events">Lihat semua event <i class="bi bi-arrow-right"></i></a>
                                    @endif
                                </article>
                            @endfor
                        </div>
                    </aside>
                </div>
            </div>
            <div class="carousel-bottom-rule" aria-hidden="true"></div>
        </section>
        <section class="container ventra-content">  
        @php
            $tingkatSections = [
                ['title' => 'Sedang tren', 'events' => $eventSedangTren],
                ['title' => 'Internasional', 'events' => $eventInternasional],
                ['title' => 'Nasional', 'events' => $eventNasional],
                ['title' => 'Daerah', 'events' => $eventDaerah],
                ['title' => 'Kampus', 'events' => $eventKampus],
            ];
        @endphp

        @foreach ($tingkatSections as $section)
            <section class="events-section dashboard-level-section">

                <div class="section-heading">
                    <div>
                        <h2>{{ $section['title'] }}</h2>
                    </div>
                </div>

                <div class="dashboard-event-scroll">
                    <div class="dashboard-event-track">

                        @forelse ($section['events'] as $event)

                            <a href="/detail_event/{{ $event->id_event }}"
                            class="dashboard-event-card">

                                <div class="dashboard-event-image-wrap">

                                    @if ($event->gambar)
                                        <img
                                            src="{{ asset('storage/' . $event->gambar) }}"
                                            alt="{{ $event->nama_event }}"
                                        >
                                    @else
                                        <div class="dashboard-event-no-image">
                                            <i class="bi bi-image"></i>
                                        </div>
                                    @endif

                                    <span class="dashboard-event-type">
                                        {{ $event->jenis_event }}
                                    </span>

                                </div>

                                <div class="dashboard-event-card-body">

                                    <div class="dashboard-event-meta">
                                        <span>
                                            <i class="bi bi-globe"></i>
                                            {{ $event->tingkat }}
                                        </span>

                                        <span>
                                            <i class="bi bi-calendar"></i>
                                            {{ $event->tanggal_event
                                                ? \Carbon\Carbon::parse($event->tanggal_event)->translatedFormat('d M Y')
                                                : 'Tanggal belum tersedia' }}
                                        </span>
                                    </div>

                                    <h3>{{ $event->nama_event }}</h3>

                                    <p>
                                        {{ \Illuminate\Support\Str::limit(strip_tags($event->deskripsi), 90) }}
                                    </p>

                                    <div class="dashboard-event-price">
                                        <small>Biaya pendaftaran</small>

                                        <strong>
                                            {{ $event->harga == 0
                                                ? 'Gratis'
                                                : 'Rp ' . number_format($event->harga, 0, ',', '.') }}
                                        </strong>
                                    </div>

                                </div>

                            </a>

                        @empty

                            <div class="dashboard-events-empty">
                                Belum ada event tersedia.
                            </div>

                        @endforelse

                        <a class="dashboard-event-see-all"
                        href="{{ $section['title'] === 'Sedang tren'
                                ? '/events'
                                : '/events?tingkat=' . urlencode($section['title']) }}">

                            <span class="dashboard-event-see-all-icon">
                                <i class="bi bi-arrow-right"></i>
                            </span>

                            <strong>Lihat semua</strong>

                            <span>
                                Jelajahi event {{ strtolower($section['title']) }}
                            </span>

                        </a>

                    </div>
                </div>

            </section>
        @endforeach
            <section class="events-section dashboard-news-section">
                <div class="section-heading">
                    <div><h2>Berita</h2></div>
                </div>
                <div class="dashboard-news-grid">
                    @foreach($berita as $item)
                        <article class="dashboard-news-card">

                            <div class="news-image">
                                <img src="{{ asset('storage/' . $item->gambar_berita) }}"
                                    alt="{{ $item->judul_berita }}">
                            </div>

                            <div class="news-content">
                                <span class="news-label">BERITA TERBARU</span>

                                <h3>{{ $item->judul_berita }}</h3>

                                <a href="/berita/{{ $item->id_berita }}">
                                    Baca selengkapnya →
                                </a>
                            </div>

                        </article>
                        
                    @endforeach
                </div>
            </section>
        </section>
    </main>
    <footer class="ventra-footer">
        <div class="container">
            <a href="/dashboard" class="footer-brand"><span class="footer-mark">E</span> Ventra<span class="footer-star">★</span></a>
        </div>
    </footer>
    <script src="{{ asset('js/dashboard-carousel.js') }}" defer></script>
</body>
</html>
