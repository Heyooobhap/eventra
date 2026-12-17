<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Temukan Event - Eventify</title>

    <link rel="stylesheet" href="{{ asset('css/00-variables.css') }}">
    <link rel="stylesheet" href="{{ asset('css/04-events.css') }}">
</head>

<body>

    @include('tampilan.navbar')

    <main class="halaman-events">

        {{-- HEADER HALAMAN --}}
        <section class="events-header">
            <div>
                <span class="events-label">EXPLORE YOUR NEXT EXPERIENCE WITH EVENTRA</span>
                <h1>Temukan Event Seru Favoritmu</h1>
            </div>
        </section>


        {{-- KATEGORI EVENT --}}
        <section class="tingkat-events">

            <div class="tingkat-scroll">

                <a href="/events"
                    class="tingkat-event-item {{ request('tingkat') ? '' : 'aktif' }}">

                    <span class="tingkat-event-icon">🎫</span>
                    <span>Semua Tingkat</span>
                </a>

                @foreach ($tingkat as $t)
                @php
                $namatingkat = strtolower($t->tingkat);

                $icontingkat = match(true) {
                str_contains($namatingkat, 'internasional') => '🎓',
                str_contains($namatingkat, 'nasional') => '⚽',
                str_contains($namatingkat, 'daerah') => '✨',
                str_contains($namatingkat, 'kampus') => '💼',
                default => '✨'
                };
                @endphp

                <a href="/events?tingkat={{ urlencode($t->tingkat) }} "
                    class="tingkat-event-item {{ request('tingkat') == $t->tingkat ? 'aktif' : '' }}">

                    <span class="tingkat-event-icon">
                        {{ $icontingkat }}
                    </span>

                    <span>{{ $t->tingkat }}</span>
                </a>
                @endforeach

            </div>

        </section>


        {{-- FILTER DAN JUMLAH EVENT --}}
        <section class="events-filter">

            <div class="filter-kiri">
                <span class="filter-label">
                    <i class="bi bi-funnel"></i>
                    Tingkat:
                </span>

                <span class="filter-terpilih">
                    {{ request('tingkat') ?? 'Semua Tingkat' }}
                </span>
            </div>

            <div class="jumlah-events">
                <i class="bi bi-calendar-event"></i>
                {{ count($event) }} Event ditemukan
            </div>

        </section>


        {{-- DAFTAR EVENT --}}
        <section class="daftar-events">

            <div class="judul-daftar-events">
                <div>
                    <h2>
                        {{ request('tingkat') ? request('tingkat') : 'Event Pilihan' }}
                    </h2>

                    <p>
                        Pilih event yang menarik dan jangan sampai terlewat!
                    </p>
                </div>
            </div>


            <div class="events-grid">

                @forelse ($event as $item)

                <article class="event-card">

                    {{-- GAMBAR EVENT --}}
                    <a href="/detail_event/{{ $item->id_event }}"
                        class="event-card-gambar">

                        @if ($item->gambar)
                        <img
                            src="{{ asset('storage/' . $item->gambar) }}"
                            alt="{{ $item->nama_event }}"
                            loading="lazy">
                        @else
                        <div class="event-no-image">
                            <i class="bi bi-image"></i>
                            <span>Gambar Event</span>
                        </div>
                        @endif

                        <span class="event-badge">
                            {{ $item->jenis_event }}
                        </span>

                    </a>


                    {{-- INFORMASI EVENT --}}
                    <div class="event-card-body">

                        <div class="event-card-date">
                            <i class="bi bi-calendar3"></i>

                            @if ($item->tanggal_event)
                            {{ \Carbon\Carbon::parse($item->tanggal_event)->translatedFormat('d M Y') }}
                            @else
                            Tanggal belum tersedia
                            @endif
                        </div>

                        <h3>
                            <a href="/detail_event/{{ $item->id_event }}">
                                {{ $item->nama_event }}
                            </a>
                        </h3>

                        <div class="event-card-info">
                            <span>
                                <i class="bi bi-award"></i>
                                {{ $item->tingkat }}
                            </span>
                        </div>

                        <div class="event-card-footer">

                            <div class="event-harga">
                                <small>Harga Event</small>

                                @if ($item->harga == 0)
                                <strong class="harga-gratis">Gratis</strong>
                                @else
                                <strong>
                                    Rp{{ number_format($item->harga, 0, ',', '.') }}
                                </strong>
                                @endif
                            </div>

                            <div class="event-harga">
                                <small>Harga tiket penonton</small>

                                @if ($item->htm == 0)
                                <strong class="harga-gratis">Gratis</strong>
                                @else
                                <strong>
                                    Rp{{ number_format($item->htm, 0, ',', '.') }}
                                </strong>
                                @endif
                            </div>

                            <a href="/detail_event/{{ $item->id_event }}"
                                class="btn-detail-event"
                                aria-label="Lihat detail {{ $item->nama_event }}">
                                <i class="bi bi-arrow-up-right"></i>
                            </a>

                        </div>

                    </div>

                </article>

                @empty

                <div class="events-kosong">
                    <div class="events-kosong-icon">
                        <i class="bi bi-calendar2-x"></i>
                    </div>

                    <h3>Belum Ada Event</h3>

                    <p>
                        Saat ini belum ada event dalam kategori ini.
                        Coba lihat kategori lainnya.
                    </p>

                    <a href="/events" class="btn-kembali-events">
                        Lihat Semua Event
                    </a>
                </div>

                @endforelse

            </div>

        </section>

    </main>

    @include('tampilan.footer')

</body>

</html>