<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $berita->judul_berita }} - Eventra</title>

    <link rel="stylesheet" href="{{ asset('css/00-variables.css') }}">
    <link rel="stylesheet" href="{{ asset('css/18-detail-berita.css') }}">
</head>

<body>

    <main class="detail-berita-container">

        {{-- TOMBOL KEMBALI --}}
        <a href="{{ url()->previous() }}" class="berita-back">
            <span>←</span> Kembali
        </a>

        {{-- BAGIAN UTAMA BERITA --}}
        <section class="detail-berita-hero">

            {{-- GAMBAR BERITA --}}
            <div class="detail-berita-gambar">

                @if ($berita->gambar_berita)
                    <img
                        src="{{ asset('storage/' . $berita->gambar_berita) }}"
                        alt="{{ $berita->judul_berita }}">
                @else
                    <div class="berita-no-image">
                        Gambar berita belum tersedia
                    </div>
                @endif

            </div>

            {{-- INFORMASI BERITA --}}
            <div class="detail-berita-summary">

                <span class="berita-category">
                    Berita Eventra
                </span>

                <h1>{{ $berita->judul_berita }}</h1>

                <div class="berita-info-list">

                    <div class="berita-info-item">

                        <span class="berita-info-icon">📅</span>

                        <div>
                            <small>Tanggal Publikasi</small>

                            <strong>
                                @if ($berita->tanggal_publikasi)
                                    {{ \Carbon\Carbon::parse($berita->tanggal_publikasi)->translatedFormat('d F Y') }}
                                @else
                                    Belum dipublikasikan
                                @endif
                            </strong>
                        </div>

                    </div>

                </div>

                <div class="berita-publikasi">
                    <span class="berita-status-dot"></span>
                    Telah dipublikasikan
                </div>

            </div>

        </section>


        {{-- ISI BERITA --}}
        <section class="detail-berita-content">

            <div class="detail-berita-content-card">

                <div class="berita-content-heading">
                    <span class="berita-content-line"></span>
                    <h2>Isi Berita</h2>
                </div>

                <div class="detail-berita-description">
                    {!! nl2br(e($berita->isi_berita)) !!}
                </div>

            </div>

        </section>

    </main>

</body>

</html>
