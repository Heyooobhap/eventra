<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Transaksi - Eventra</title>

    <link rel="stylesheet" href="{{ asset('css/00-variables.css') }}">
    <link rel="stylesheet" href="{{ asset('css/10-transaksi.css') }}">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="halaman-transaksi">

    <!-- Navbar -->

    <nav class="navbar">

        <a href="/dashboard" class="logo">Eventra.</a>

        <div class="aman">
            <i class="bi bi-shield-check"></i>
            Pembayaran Aman
        </div>

    </nav>

    <main class="wadah">

        @if ($transaksi != null)

            <!-- Tahapan Pembayaran -->

            <div class="tahapan">

                <div class="tahap selesai">
                    <span>
                        <i class="bi bi-check-lg"></i>
                    </span>
                    <p>Pemesanan</p>
                </div>

                <div class="garis garis-selesai"></div>

                <div class="tahap {{ $transaksi->status_pembayaran == 'berhasil' ? 'selesai' : 'aktif' }}">
                    <span>
                        @if ($transaksi->status_pembayaran == 'berhasil')
                            <i class="bi bi-check-lg"></i>
                        @else
                            2
                        @endif
                    </span>
                    <p>Pembayaran</p>
                </div>

                <div class="garis {{ $transaksi->status_pembayaran == 'berhasil' ? 'garis-selesai' : '' }}"></div>

                <div class="tahap {{ $transaksi->status_pembayaran == 'berhasil' ? 'selesai' : '' }}">
                    <span>
                        @if ($transaksi->status_pembayaran == 'berhasil')
                            <i class="bi bi-check-lg"></i>
                        @else
                            3
                        @endif
                    </span>
                    <p>Selesai</p>
                </div>

            </div>

        @endif

        <!-- Tombol Kembali -->

        <a href="/tiket_saya/{{session('user_id') }}"
           class="kembali">

            <i class="bi bi-arrow-left"></i>
            Kembali

        </a>

        <!-- Judul -->

        <div class="judul">
            <h1>Transaksi</h1>
            <p>Detail pembayaran pesanan kamu.</p>
        </div>

        @if ($transaksi != null)

            <div class="isi-transaksi">

                <!-- Detail Transaksi -->

                <section class="kartu-transaksi">

                    <h2>Detail Transaksi</h2>

                    <div class="pesanan">

                        <div class="ikon-pesanan">
                            <i class="bi bi-ticket-perforated"></i>
                        </div>

                        <div>

                            <h3>
                                @if ($transaksi->id_tiket != null)
                                    Pembelian Tiket
                                @elseif ($transaksi->id_peserta != null)
                                    Pendaftaran Event
                                @else
                                    Pesanan
                                @endif
                            </h3>

                            <p>
                                Pesanan #{{ $transaksi->id_pembayaran }}
                            </p>

                        </div>

                    </div>

                    <div class="detail">

                        <p>ID Pembayaran</p>

                        <h4>
                            #{{ $transaksi->id_pembayaran }}
                        </h4>

                    </div>

                    @if ($transaksi->id_tiket != null)

                        <div class="detail">

                            <p>ID Tiket</p>

                            <h4>
                                #{{ $transaksi->id_tiket }}
                            </h4>

                        </div>

                    @elseif ($transaksi->id_peserta != null)

                        <div class="detail">

                            <p>ID Peserta</p>

                            <h4>
                                #{{ $transaksi->id_peserta }}
                            </h4>

                        </div>

                    @endif

                    <div class="detail detail-akhir">

                        <p>Status Pembayaran</p>

                        @if ($transaksi->status_pembayaran == 'berhasil')

                            <span class="status berhasil">
                                <i class="bi bi-check-circle"></i>
                                Berhasil
                            </span>

                        @elseif ($transaksi->status_pembayaran == 'gagal')

                            <span class="status gagal">
                                <i class="bi bi-x-circle"></i>
                                Gagal
                            </span>

                        @else

                            <span class="status menunggu">
                                <i class="bi bi-clock"></i>

                                @if (in_array($transaksi->status_pembayaran, ['pending', 'menunggu']))
                                    Menunggu Pembayaran
                                @else
                                    {{ ucfirst($transaksi->status_pembayaran) }}
                                @endif

                            </span>

                        @endif

                    </div>

                </section>

                <!-- Pembayaran -->

                <section class="kartu-bayar">

                    <div class="judul-bayar">

                        <p>Pembayaran</p>

                        <h2>
                            #{{ $transaksi->id_pembayaran }}
                        </h2>

                        <span>Nomor Transaksi</span>

                    </div>

                    <div class="isi-bayar">

                        <h3>Metode Pembayaran</h3>

                        <div class="metode-bayar">

                            <div class="ikon-bayar">
                                <i class="bi bi-credit-card"></i>
                            </div>

                            <div>
                                <h4>Midtrans</h4>
                                <p>Pilih metode pembayaran</p>
                            </div>

                            <i class="bi bi-check-circle-fill ikon-centang"></i>

                        </div>

                        <div class="pilihan-bayar">
                            <span>Bank Transfer</span>
                            <span>E-Wallet</span>
                            <span>QRIS</span>
                        </div>

                        <hr>

                        <div id="notifikasi"
                             class="notifikasi"
                             role="status">
                        </div>

                        @if ($transaksi->status_pembayaran == 'berhasil')

                            <div class="pesan-berhasil">

                                <i class="bi bi-check-circle-fill"></i>

                                <p>Pembayaran berhasil.</p>

                            </div>

                            <a href="{{ url('/tiket_saya/' . session('user_id')) }}"
                               class="tombol-bayar">

                                Lihat Tiket Saya

                                <i class="bi bi-arrow-right"></i>

                            </a>

                        @elseif ($transaksi->id_tiket != null || $transaksi->id_peserta != null)

                            <button type="button"
                                    id="bayar"
                                    class="tombol-bayar">

                                Bayar Sekarang

                                <i class="bi bi-arrow-right"></i>

                            </button>

                        @endif

                        <div class="teks-aman">

                            <i class="bi bi-lock-fill"></i>

                            Pembayaran melalui Midtrans

                        </div>

                    </div>

                </section>

            </div>

            <!-- Catatan -->

            <div class="informasi">

                <i class="bi bi-info-circle"></i>

                <div>
                    <h4>Catatan</h4>

                    <p>
                        Tiket tersedia setelah pembayaran berhasil
                        dikonfirmasi.
                    </p>
                </div>

            </div>

        @else

            <!-- Transaksi Kosong -->

            <div class="kosong">

                <i class="bi bi-receipt"></i>

                <h2>Transaksi Tidak Ditemukan</h2>

                <p>Data transaksi tidak tersedia.</p>

            </div>

        @endif

    </main>

    <!-- Footer -->

    <footer>
        &copy; {{ date('Y') }} Eventra.
    </footer>

    <!-- Midtrans -->

    @if ($transaksi != null && $transaksi->status_pembayaran != 'berhasil')

        <script
            src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="{{ config('midtrans.client_key') }}">
        </script>

        <script>

            const bayar = document.getElementById('bayar');

            function tampilPesan(pesan) {

                const notifikasi = document.getElementById('notifikasi');

                notifikasi.textContent = pesan;
                notifikasi.style.display = 'block';

            }

            if (bayar) {

                const teksAwal = bayar.innerHTML;

                function resetTombol() {

                    bayar.disabled = false;
                    bayar.innerHTML = teksAwal;

                }

                bayar.addEventListener('click', async function () {

                    bayar.disabled = true;
                    bayar.innerHTML = 'Memproses...';

                    try {

                        const response = await fetch(
                            '/buat-snap-token/{{ $transaksi->id_pembayaran }}',
                            {
                                method: 'POST',

                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json'
                                }
                            }
                        );

                        if (!response.ok) {
                            throw new Error('Gagal menghubungi server.');
                        }

                        const data = await response.json();

                        if (!data.snap_token) {
                            throw new Error('Snap Token gagal dibuat.');
                        }

                        snap.pay(data.snap_token, {

                            language: 'id',

                            onSuccess: function (result) {

                                tampilPesan(
                                    'Pembayaran selesai. Menunggu konfirmasi.'
                                );

                                bayar.innerHTML = 'Pembayaran Diproses';

                                console.log(result);

                                setTimeout(function () {

                                    window.location.reload();

                                }, 3000);

                            },

                            onPending: function (result) {

                                tampilPesan(
                                    'Pembayaran masih menunggu penyelesaian.'
                                );

                                console.log(result);

                                resetTombol();

                            },

                            onError: function (result) {

                                tampilPesan(
                                    'Pembayaran gagal. Silakan coba lagi.'
                                );

                                console.log(result);

                                resetTombol();

                            },

                            onClose: function () {

                                tampilPesan(
                                    'Jendela pembayaran ditutup.'
                                );

                                resetTombol();

                            }

                        });

                    } catch (error) {

                        tampilPesan(error.message);

                        console.error(error);

                        resetTombol();

                    }

                });

            }

        </script>

    @endif

</body>
</html>