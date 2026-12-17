<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Saya - Eventra</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>

@include('tampilan.sidebar')     
@php
    $riwayattiket   = collect($tiket)->filter(fn ($t) => $t != null && $t->id_event == null);
    $riwayatpeserta = collect($peserta)->filter(fn ($p) => $p != null && $p->id_event == null);
@endphp 

<main class="isi-halaman halaman-tiket">

    <h1 class="judul-halaman">Tiket Saya</h1>

    <div class="penunjuk-halaman">
        <span class="penunjuk-label">Kamu di sini</span>
        <span class="penunjuk-lokasi">Tiket Saya</span>
    </div>

    {{-- Tab --}}
    <ul class="nav nav-tabs tab-tiket" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-penonton"
                    type="button" role="tab">
                Riwayat Tiket Penonton <span class="jumlah-tiket">{{ $riwayattiket->count() }}</span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-event"
                    type="button" role="tab">
                Riwayat Tiket Event <span class="jumlah-tiket">{{ $riwayatpeserta->count() }}</span>
            </button>
        </li>
    </ul>

    <div class="tab-content pt-4">

        {{-- Tiket Penonton --}}
        <div class="tab-pane fade show active" id="tab-penonton" role="tabpanel">

            @forelse ($riwayattiket as $t)
                <div class="kartu-tiket">
                    <div class="kartu-tiket-ikon"><i class="bi bi-ticket-perforated"></i></div>
                    <div class="kartu-tiket-isi">
                        <div class="d-flex justify-content-between align-items-start gap-3">
                            <div>
                                <div class="kartu-tiket-nomor">{{ $t->nomor_tiket }}</div>
                                <div class="kartu-tiket-nama">{{ $t->nama_event }}</div>
                                <div class="kartu-tiket-nama">{{ $t->tanggal_event }}</div>

                            </div>
                            <span class="label-status">{{ $t->status_pembayaran }}</span>
                        </div>
                        <div class="kartu-tiket-info">
                            <span>Harga: <strong>{{ $t->htm }}</strong></span>
                            <span>Jumlah: <strong>{{ $t->jumlah }}</strong></span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="tiket-kosong">
                    <div class="tiket-kosong-ikon"><i class="bi bi-ticket-perforated-fill"></i></div>
                    <p class="mb-1">Anda belum punya tiket, silakan membeli tiket terlebih dahulu.</p>
                    <a href="/events">Cari Event Sekarang</a>
                </div>
            @endforelse

        </div>

        {{-- Tiket Event --}}
        <div class="tab-pane fade" id="tab-event" role="tabpanel">

            @forelse ($riwayatpeserta as $p)
                <div class="kartu-tiket">
                    <div class="kartu-tiket-ikon"><i class="bi bi-calendar-event"></i></div>
                    <div class="kartu-tiket-isi">
                        <div class="d-flex justify-content-between align-items-start gap-3">
                            <div class="kartu-tiket-nama mb-2">{{ $p->nama_event }}</div>
                            <span class="label-status">{{ $p->status_pembayaran }}</span>
                        </div>
                            <div class="kartu-tiket-nama">{{ $p->tanggal_event }}</div>

                        <div class="kartu-tiket-info">
                            <span>Harga: <strong>{{ $p->harga }}</strong></span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="tiket-kosong">
                    <div class="tiket-kosong-ikon"><i class="bi bi-ticket-perforated-fill"></i></div>
                    <p class="mb-1">Anda belum punya tiket, silakan membeli tiket terlebih dahulu.</p>
                    <a href="/events">Cari Event Sekarang</a>
                </div>
            @endforelse

        </div>

    </div>

</main>

{{-- Bootstrap JS cukup dimuat SEKALI di sini --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>