<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Tiket - Eventra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <link href="{{ asset('css/00-variables.css') }}" rel="stylesheet">
    <link href="{{ asset('css/03-tiket-saya.css') }}?v={{ filemtime(public_path('css/03-tiket-saya.css')) }}" rel="stylesheet">
</head>
<body>
@include('tampilan.sidebar')     
@php
    $riwayattiket = collect($tiket);
    $riwayatpeserta = collect($peserta);
@endphp 
<main class="isi-halaman halaman-tiket halaman-riwayat">
    <header class="riwayat-header">
        <div class="riwayat-header-copy">
            <span class="riwayat-header-icon"><i class="bi bi-clock-history" aria-hidden="true"></i></span>
            <div>
                <h1 class="judul-halaman">Riwayat Tiket</h1>
                <p>Lihat tiket penonton dan pendaftaran event Anda.</p>
            </div>
        </div>
        <a class="riwayat-action" href="/events">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>
            Jelajahi Event
        </a>
    </header>
    <div class="penunjuk-halaman">
        <span class="penunjuk-label">Kamu di sini</span>
        <span class="penunjuk-lokasi">Riwayat Tiket</span>
    </div>
    {{-- Tab --}}
    <ul class="nav nav-tabs tab-tiket" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="tab-penonton-trigger" data-bs-toggle="tab" data-bs-target="#tab-penonton"
                    type="button" role="tab" aria-controls="tab-penonton" aria-selected="true">
                Riwayat Tiket Penonton <span class="jumlah-tiket">{{ $riwayattiket->count() }}</span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-event-trigger" data-bs-toggle="tab" data-bs-target="#tab-event"
                    type="button" role="tab" aria-controls="tab-event" aria-selected="false">
                Riwayat Tiket Event <span class="jumlah-tiket">{{ $riwayatpeserta->count() }}</span>
            </button>
        </li>
    </ul>
    <div class="tab-content pt-4">
        {{-- Tiket Penonton --}}
        <div class="tab-pane fade show active" id="tab-penonton" role="tabpanel" aria-labelledby="tab-penonton-trigger">
            @if ($riwayattiket->isNotEmpty())
                <div class="riwayat-tabel-wrap">
                    <table class="riwayat-tabel" aria-label="Riwayat tiket penonton">
                        <thead>
                            <tr>
                                <th scope="col">ID Tiket</th>
                                <th scope="col">Nama Event</th>
                                <th scope="col">Jumlah Tiket</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($riwayattiket as $t)
                                <tr>
                                    <td><span class="riwayat-id">#{{ $t->id_tiket }}</span></td>
                                    <td>{{ $t->nama_event }}</td>
                                    <td>{{ $t->jumlah }} tiket</td>
                                    <td><span class="riwayat-status">{{ ucfirst($t->status_pembayaran ?? 'menunggu pembayaran') }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="tiket-kosong">
                    <div class="tiket-kosong-ikon"><i class="bi bi-ticket-perforated-fill"></i></div>
                    <p class="mb-1">Anda belum punya tiket, silakan membeli tiket terlebih dahulu.</p>
                    <a href="/events">Cari Event Sekarang</a>
                </div>
            @endif
        </div>
        {{-- Tiket Event --}}
        <div class="tab-pane fade" id="tab-event" role="tabpanel" aria-labelledby="tab-event-trigger">
            @if ($riwayatpeserta->isNotEmpty())
                <div class="riwayat-tabel-wrap">
                    <table class="riwayat-tabel" aria-label="Riwayat tiket event">
                        <thead>
                            <tr>
                                <th scope="col">ID Tiket Peserta</th>
                                <th scope="col">Nama Peserta</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($riwayatpeserta as $p)
                                <tr>
                                    <td><span class="riwayat-id">#{{ $p->id_peserta }}</span></td>
                                    <td>{{ $p->nama_peserta }}</td>
                                    <td><span class="riwayat-status">{{ ucfirst($p->status_pembayaran ?? 'menunggu pembayaran') }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="tiket-kosong">
                    <div class="tiket-kosong-ikon"><i class="bi bi-ticket-perforated-fill"></i></div>
                    <p class="mb-1">Anda belum memiliki tiket event.</p>
                    <a href="/events">Cari Event Sekarang</a>
                </div>
            @endif
        </div>
    </div>
</main>
{{-- Bootstrap JS cukup dimuat SEKALI di sini --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>