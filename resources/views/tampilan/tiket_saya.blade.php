<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tiket Saya - Eventra</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">

    {{-- CSS Eventra --}}
    <link href="{{ asset('css/00-variables.css') }}" rel="stylesheet">
    <link href="{{ asset('css/02-sidebar.css') }}" rel="stylesheet">
    <link href="{{ asset('css/03-tiket-saya.css') }}" rel="stylesheet">

</head>
<body>

@include('tampilan.sidebar')

@php
    $tiketBerhasil = collect($tiket)->filter(
        fn ($t) => $t != null && $t->status_pembayaran == 'berhasil'
    );

    $pesertaBerhasil = collect($peserta)->filter(
        fn ($p) => $p != null && $p->status_pembayaran == 'berhasil'
    );
@endphp

<main class="isi-halaman halaman-tiket">

    {{-- JUDUL HALAMAN --}}
    <h1 class="judul-halaman">Tiket Saya</h1>

    {{-- PENUNJUK HALAMAN --}}
    <div class="penunjuk-halaman">
        <span class="penunjuk-label">Kamu di sini</span>
        <span class="penunjuk-lokasi">Tiket Saya</span>
    </div>


    {{-- TAB TIKET --}}
    <ul class="nav nav-tabs tab-tiket" role="tablist">

        <li class="nav-item" role="presentation">
            <button
                class="nav-link active"
                data-bs-toggle="tab"
                data-bs-target="#tab-penonton"
                type="button"
                role="tab">

                Tiket Penonton

                <span class="jumlah-tiket">
                    {{ $tiketBerhasil->count() }}
                </span>

            </button>
        </li>

        <li class="nav-item" role="presentation">
            <button
                class="nav-link"
                data-bs-toggle="tab"
                data-bs-target="#tab-event"
                type="button"
                role="tab">

                Tiket Event

                <span class="jumlah-tiket">
                    {{ $pesertaBerhasil->count() }}
                </span>

            </button>
        </li>

    </ul>


    <div class="tab-content pt-4">

        {{-- =====================================
             TIKET PENONTON
        ====================================== --}}
        <div
            class="tab-pane fade show active"
            id="tab-penonton"
            role="tabpanel">

            @forelse ($tiketBerhasil as $t)

                <div class="kartu-tiket">

                    {{-- IKON TIKET --}}
                    <div class="kartu-tiket-ikon">
                        <i class="bi bi-ticket-perforated"></i>
                    </div>


                    {{-- INFORMASI TIKET --}}
                    <div class="kartu-tiket-isi">

                        <div class="kartu-tiket-konten">

                            <div class="kartu-tiket-detail">

                                {{-- NOMOR TIKET --}}
                                <div class="kartu-tiket-nomor">
                                    {{ $t->nomor_tiket }}
                                </div>

                                {{-- STATUS --}}
                                <span class="label-status">
                                    {{ ucfirst($t->status_pembayaran) }}
                                </span>

                                {{-- NAMA EVENT --}}
                                <div class="kartu-tiket-nama">
                                    {{ $t->nama_event }}
                                </div>

                                {{-- TANGGAL EVENT --}}
                                <div class="kartu-tiket-tanggal">
                                    <i class="bi bi-calendar-event"></i>
                                    {{ $t->tanggal_event }}
                                </div>

                                {{-- HARGA DAN JUMLAH --}}
                                <div class="kartu-tiket-info">

                                    <span>
                                        Harga:
                                        <strong>{{ $t->htm }}</strong>
                                    </span>

                                    <span>
                                        Jumlah:
                                        <strong>{{ $t->jumlah }}</strong>
                                    </span>

                                </div>

                            </div>


                            {{-- QR CODE --}}
                            <div class="qr-area">

                                <div
                                    class="qr-code"
                                    data-qr="{{ 'EVENTRA:TIKET:' . $t->nomor_tiket }}">
                                </div>

                                <span class="qr-caption">
                                    QR Code Tiket
                                </span>

                                <span class="qr-hint">
                                    Tunjukkan saat masuk
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="tiket-kosong">

                    <div class="tiket-kosong-ikon">
                        <i class="bi bi-ticket-perforated-fill"></i>
                    </div>

                    <p class="mb-1">
                        Anda belum punya tiket, silakan membeli tiket terlebih dahulu.
                    </p>

                    <a href="/events">
                        Cari Event Sekarang
                    </a>

                </div>

            @endforelse

        </div>



        {{-- =====================================
             TIKET EVENT / PESERTA
        ====================================== --}}
        <div
            class="tab-pane fade"
            id="tab-event"
            role="tabpanel">

            @forelse ($pesertaBerhasil as $p)

                <div class="kartu-tiket">

                    {{-- IKON EVENT --}}
                    <div class="kartu-tiket-ikon">
                        <i class="bi bi-calendar-event"></i>
                    </div>


                    {{-- INFORMASI PESERTA --}}
                    <div class="kartu-tiket-isi">

                        <div class="kartu-tiket-konten">

                            <div class="kartu-tiket-detail">

                                {{-- ID PESERTA --}}
                                <div class="kartu-tiket-nomor">
                                    ID Peserta: {{ $p->id_peserta }}
                                </div>

                                {{-- STATUS --}}
                                <span class="label-status">
                                    {{ ucfirst($p->status_pembayaran) }}
                                </span>

                                {{-- NAMA EVENT --}}
                                <div class="kartu-tiket-nama">
                                    {{ $p->nama_event }}
                                </div>

                                {{-- TANGGAL EVENT --}}
                                <div class="kartu-tiket-tanggal">
                                    <i class="bi bi-calendar-event"></i>
                                    {{ $p->tanggal_event }}
                                </div>

                                {{-- HARGA --}}
                                <div class="kartu-tiket-info">

                                    <span>
                                        Harga:
                                        <strong>{{ $p->harga }}</strong>
                                    </span>

                                </div>

                            </div>


                            {{-- QR CODE PESERTA --}}
                            <div class="qr-area">

                                <div
                                    class="qr-code"
                                    data-qr="{{ 'EVENTRA:PESERTA:' . $p->id_peserta }}">
                                </div>

                                <span class="qr-caption">
                                    QR Code Peserta
                                </span>

                                <span class="qr-hint">
                                    Tunjukkan saat masuk
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="tiket-kosong">

                    <div class="tiket-kosong-ikon">
                        <i class="bi bi-calendar-event"></i>
                    </div>

                    <p class="mb-1">
                        Anda belum memiliki pendaftaran event yang sudah dibayar.
                    </p>

                    <a href="/events">
                        Cari Event Sekarang
                    </a>

                </div>

            @endforelse

        </div>

    </div>

</main>

    @include('tampilan.footer')


{{-- BOOTSTRAP JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/js/bootstrap.bundle.min.js"></script>

{{-- LIBRARY QR CODE --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

{{-- GENERATE QR CODE --}}
<script>
    document.querySelectorAll('.qr-code[data-qr]').forEach(function (element) {

        new QRCode(element, {
            text: element.dataset.qr,
            width: 105,
            height: 105,
            colorDark: '#171717',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.M
        });

    });
</script>

</body>
</html>