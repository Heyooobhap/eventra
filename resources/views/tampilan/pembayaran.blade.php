<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Saya - Eventra</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <link href="{{ asset('css/00-variables.css') }}" rel="stylesheet">
    <link href="{{ asset('css/02-sidebar.css') }}" rel="stylesheet">
    <link href="{{ asset('css/03-tiket-saya.css') }}" rel="stylesheet">
</head>
<body>

@include('tampilan.sidebar')
     
@php
    $tiketBelumBayar = collect($tiket)->filter(fn ($t) => $t->status_pembayaran != 'berhasil');
    $tiketSudahBayar = collect($tiket)->filter(fn ($t) => $t->status_pembayaran == 'berhasil');

    $pesertaBelumBayar = collect($peserta)->filter(fn ($p) => $p->status_pembayaran != 'berhasil');
    $pesertaSudahBayar = collect($peserta)->filter(fn ($p) => $p->status_pembayaran == 'berhasil');
@endphp

<main class="isi-halaman halaman-tiket">

    <h1 class="judul-halaman">Pembayaran</h1>

    <div class="penunjuk-halaman">
        <span class="penunjuk-label">Kamu di sini</span>
        <span class="penunjuk-lokasi">Pembayaran</span>
    </div>

    {{-- Tab Utama --}}
<ul class="nav nav-tabs tab-tiket" role="tablist">

    <li class="nav-item" role="presentation">
        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-penonton"
                type="button" role="tab">
            Tiket Penonton
        </button>
    </li>

    <li class="nav-item" role="presentation">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-peserta"
                type="button" role="tab">
            Tiket Peserta
        </button>
    </li>

</ul>

<div class="tab-content pt-4">

    {{-- TAB TIKET PENONTON --}}
    <div class="tab-pane fade show active" id="tab-penonton" role="tabpanel">

        {{-- Tab Status Penonton --}}
        <ul class="nav nav-tabs tab-tiket" role="tablist">

            <li class="nav-item" role="presentation">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#penonton-belum"
                        type="button" role="tab">
                    Belum Bayar ({{ $tiketBelumBayar->count() }})
                </button>
            </li>

            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#penonton-sudah"
                        type="button" role="tab">
                    Sudah Bayar ({{ $tiketSudahBayar->count() }})
                </button>
            </li>

        </ul>

        <div class="tab-content">

            {{-- Penonton Belum Bayar --}}
            <div class="tab-pane fade show active" id="penonton-belum" role="tabpanel">

                @forelse ($tiketBelumBayar as $t)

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
                                @if($t->status_pembayaran == 'pending')
                                    <a href="/pembayaran_tiket/{{ $t->id_tiket }}" class="btn-lanjut-bayar">
                                        Lanjutkan Pembayaran
                                    </a>
                                @elseif($t->status_pembayaran == 'gagal')
                                    <span class="label-status">Pembayaran Gagal</span>
                                @endif

                            </div>

                        </div>
                    </div>

                @empty
                    <p>Belum ada tiket penonton yang belum dibayar.</p>
                @endforelse

            </div>

            {{-- Penonton Sudah Bayar --}}
            <div class="tab-pane fade" id="penonton-sudah" role="tabpanel">

                @forelse ($tiketSudahBayar as $t)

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
                    <p>Belum ada tiket penonton yang sudah dibayar.</p>
                @endforelse

            </div>

        </div>
    </div>


    {{-- TAB TIKET PESERTA --}}
    <div class="tab-pane fade" id="tab-peserta" role="tabpanel">

        {{-- Tab Status Peserta --}}
        <ul class="nav nav-tabs tab-tiket" role="tablist">

            <li class="nav-item" role="presentation">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#peserta-belum"
                        type="button" role="tab">
                    Belum Bayar ({{ $pesertaBelumBayar->count() }})
                </button>
            </li>

            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#peserta-sudah"
                        type="button" role="tab">
                    Sudah Bayar ({{ $pesertaSudahBayar->count() }})
                </button>
            </li>

        </ul>

        <div class="tab-content">

            {{-- Peserta Belum Bayar --}}
            <div class="tab-pane fade show active" id="peserta-belum" role="tabpanel">

                @forelse ($pesertaBelumBayar as $p)

                    <div class="kartu-tiket">
                        <div class="kartu-tiket-ikon"><i class="bi bi-calendar-event"></i></div>
                        <div class="kartu-tiket-isi">

                            <div class="d-flex justify-content-between align-items-start gap-3">
                                <div>
                                    <div class="kartu-tiket-nama mb-2">{{ $p->nama_event }}</div>
                                    <div class="kartu-tiket-nama">{{ $p->tanggal_event }}</div>
                                </div>

                                <span class="label-status">{{ $p->status_pembayaran }}</span>
                            </div>

                            <div class="kartu-tiket-info">
                                <span>Harga: <strong>{{ $p->harga }}</strong></span>
                                @if($p->status_pembayaran == 'pending')
                                    <a href="/transaksi/{{ $p->id_pembayaran }}" class="btn-lanjut-bayar">
                                        Lanjutkan Pembayaran
                                    </a>
                                @elseif($p->status_pembayaran == 'gagal')
                                    <span class="label-status">Pembayaran Gagal</span>
                                @endif
                            </div>

                        </div>
                    </div>

                @empty
                    <p>Belum ada pendaftaran peserta yang belum dibayar.</p>
                @endforelse

            </div>

            {{-- Peserta Sudah Bayar --}}
            <div class="tab-pane fade" id="peserta-sudah" role="tabpanel">

                @forelse ($pesertaSudahBayar as $p)

                    <div class="kartu-tiket">
                        <div class="kartu-tiket-ikon"><i class="bi bi-calendar-event"></i></div>
                        <div class="kartu-tiket-isi">

                            <div class="d-flex justify-content-between align-items-start gap-3">
                                <div>
                                    <div class="kartu-tiket-nama mb-2">{{ $p->nama_event }}</div>
                                    <div class="kartu-tiket-nama">{{ $p->tanggal_event }}</div>
                                </div>

                                <span class="label-status">{{ $p->status_pembayaran }}</span>
                            </div>

                            <div class="kartu-tiket-info">
                                <span>Harga: <strong>{{ $p->harga }}</strong></span>
                            </div>

                        </div>
                    </div>

                @empty
                    <p>Belum ada pendaftaran peserta yang sudah dibayar.</p>
                @endforelse

            </div>

        </div>
    </div>

</div>

</main>

    @include('tampilan.footer')

{{-- Bootstrap JS cukup dimuat SEKALI di sini --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>