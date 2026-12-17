
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin - Eventra</title>

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">

    <link href="{{ asset('css/css_admin/sidebar.css') }}" rel="stylesheet">
    <link href="{{ asset('css/css_admin/dashboard.css') }}" rel="stylesheet">
</head>

<body>

    <!-- Sidebar -->
    @include('admin.sidebar')

    <!-- Konten Utama -->
    <main class="konten-admin">

        <!-- Navbar -->
        <header class="navbar-admin">

            <div class="judul-navbar">
                <h5>Dashboard</h5>
                <p>Halaman utama administrator</p>
            </div>

            <div class="profil-navbar">

                <div class="avatar-navbar">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div class="nama-navbar">
                    <h6>Administrator</h6>
                    <p>Admin Eventra</p>
                </div>

            </div>

        </header>

        <!-- Isi Dashboard -->
        <div class="isi-dashboard">

            <!-- Banner -->
            <section class="banner-dashboard">

                <div class="teks-banner">

                    <span class="label-banner">
                        EVENTRA ADMIN PANEL
                    </span>

                    <h1>Selamat datang, Admin!</h1>

                    <p>
                        Kelola rekomendasi, berita, dan event
                        dengan mudah melalui dashboard Eventra.
                    </p>

                    <div class="tanggal-banner">
                        <i class="bi bi-calendar3"></i>
                        {{ date('d/m/Y') }}
                    </div>

                </div>

                <div class="ikon-banner">
                    <i class="bi bi-calendar2-event"></i>
                </div>

            </section>

            <!-- Ringkasan Statistik -->
            <section class="bagian-statistik">

                <div class="judul-bagian">
                    <h4>Ringkasan Statistik</h4>
                    <p>Informasi aktivitas platform Eventra.</p>
                </div>

                <div class="row g-3">

                    <!-- Total Rekomendasi -->
                    <div class="col-12 col-md-4">

                        <div class="kartu-statistik">

                            <div class="kepala-statistik">

                                <div class="ikon-statistik ungu">
                                    <i class="bi bi-star"></i>
                                </div>

                                <span class="label-statistik">
                                    Rekomendasi
                                </span>

                            </div>

                            <h2>{{$jrekomendasi}}</h2>

                            <p>Total Rekomendasi</p>

                            <div class="keterangan-statistik">
                                Event yang direkomendasikan
                            </div>

                        </div>

                    </div>

                    <!-- Total Berita -->
                    <div class="col-12 col-md-4">

                        <div class="kartu-statistik">

                            <div class="kepala-statistik">

                                <div class="ikon-statistik biru">
                                    <i class="bi bi-newspaper"></i>
                                </div>

                                <span class="label-statistik">
                                    Berita
                                </span>

                            </div>

                            <h2>{{$jberita}}</h2>

                            <p>Total Berita</p>

                            <div class="keterangan-statistik">
                                Seluruh berita Eventra
                            </div>

                        </div>

                    </div>

                    <!-- Total Event -->
                    <div class="col-12 col-md-4">

                        <div class="kartu-statistik">

                            <div class="kepala-statistik">

                                <div class="ikon-statistik hijau">
                                    <i class="bi bi-calendar-check"></i>
                                </div>

                                <span class="label-statistik">
                                    Event
                                </span>

                            </div>

                            <h2>{{$jumlah_event}}</h2>

                            <p>Total Event</p>

                            <div class="keterangan-statistik">
                                Seluruh event terdaftar
                            </div>

                        </div>

                    </div>

                </div>

            </section>

            <!-- Manajemen Eventra -->
            <section class="bagian-manajemen">

                <div class="judul-bagian">
                    <h4>Manajemen Eventra</h4>
                    <p>Pilih fitur yang ingin kamu kelola.</p>
                </div>

                <!-- Atur Rekomendasi -->
                <a href="{{ url('/admin/rekomendasi') }}"
                    class="kartu-manajemen">

                    <div class="ikon-manajemen ungu">
                        <i class="bi bi-star"></i>
                    </div>

                    <div class="informasi-manajemen">

                        <h5>Atur Rekomendasi</h5>

                        <p>
                            Pilih dan atur event yang akan
                            direkomendasikan pada halaman
                            beranda pengguna.
                        </p>

                    </div>

                    <div class="panah-manajemen">
                        <i class="bi bi-chevron-right"></i>
                    </div>

                </a>

                <!-- Kelola Berita -->
                <a href="{{ url('/admin/berita') }}"
                    class="kartu-manajemen">

                    <div class="ikon-manajemen biru">
                        <i class="bi bi-newspaper"></i>
                    </div>

                    <div class="informasi-manajemen">

                        <h5>Kelola Berita</h5>

                        <p>
                            Buat, edit, hapus, dan publikasikan
                            berita terbaru untuk pengguna Eventra.
                        </p>

                    </div>

                    <div class="panah-manajemen">
                        <i class="bi bi-chevron-right"></i>
                    </div>

                </a>

                <!-- Control Event -->
                <a href="{{ url('/admin/control-event') }}"
                    class="kartu-manajemen">

                    <div class="ikon-manajemen hijau">
                        <i class="bi bi-calendar-check"></i>
                    </div>

                    <div class="informasi-manajemen">

                        <h5>Control Event</h5>

                        <p>
                            Periksa, setujui, tolak, dan kelola
                            event yang dibuat oleh pengguna.
                        </p>

                    </div>

                    <div class="panah-manajemen">
                        <i class="bi bi-chevron-right"></i>
                    </div>

                </a>

            </section>

            <!-- Footer -->
            <footer class="footer-admin">
                &copy; {{ date('Y') }} Eventra. All Rights Reserved.
            </footer>

        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
