
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Atur Rekomendasi - Eventra</title>

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">

    <link href="{{ asset('css/css_admin/sidebar.css') }}" rel="stylesheet">
    <link href="{{ asset('css/css_admin/rekomendasi.css') }}" rel="stylesheet">
</head>

<body>

    @include('admin.sidebar')

    <main class="konten-admin">

        <!-- Navbar -->
        <header class="navbar-admin">

            <div class="judul-navbar">
                <h5>Atur Rekomendasi</h5>
                <p>Manajemen rekomendasi event</p>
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

        <div class="isi-rekomendasi">

            <!-- Banner -->
            <section class="banner-rekomendasi">

                <div>
                    <span class="label-banner">MANAJEMEN EVENTRA</span>

                    <h1>Rekomendasi Event</h1>

                </div>

                <div class="ikon-banner">
                    <i class="bi bi-star"></i>
                </div>

            </section>

            <!-- Statistik -->
            <section class="row g-3 bagian-statistik">

                <div class="col-12 col-md-6">
                    <div class="kartu-statistik">

                        <div class="ikon-statistik ungu">
                            <i class="bi bi-calendar-event"></i>
                        </div>

                        <p>Total Event</p>
                        <h2 id="totalEvent">{{$jumlah_event}}</h2>

                        <span>Seluruh event dalam daftar</span>

                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="kartu-statistik">

                        <div class="ikon-statistik hijau">
                            <i class="bi bi-star-fill"></i>
                        </div>

                        <p>Direkomendasikan</p>
                        <h2 id="totalRekomendasi">{{$jrekomendasi}}</h2>

                        <span>Event rekomendasi aktif</span>

                    </div>
                </div>

            </section>

            <!-- Daftar Event -->
            <section class="kartu-rekomendasi">

                <div class="kepala-kartu">

                    <div>
                        <h4>Daftar Event</h4>
                        <p>Kelola event yang direkomendasikan.</p>
                    </div>

                </div>

                <!-- Pencarian dan Filter -->
                <div class="bagian-filter">

                    <form action="/admin/rekomendasi" method="GET">

                        <div class="kolom-pencarian">

                            <i class="bi bi-search"></i>

                            <input type="text"
                                name="search"
                                id="cariEvent"
                                value="{{ request('search') }}"
                                placeholder="Cari event..."
                                aria-label="Cari nama event">

                        </div>

                    </form>

                    <select id="filterEvent"
                        class="filter-event"
                        aria-label="Filter rekomendasi">

                        <option value="semua" {{ request('filter') != 'rekomendasi' ? 'selected' : '' }}>
                            Semua Event
                        </option>

                        <option value="rekomendasi" {{ request('filter') == 'rekomendasi' ? 'selected' : '' }}>
                            Direkomendasikan
                        </option>

                    </select>

                </div>

                <!-- Tabel -->
                <div class="table-responsive">

                    <table class="table tabel-rekomendasi align-middle">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Event</th>
                                <th>Kategori</th>
                                <th>Tingkat</th>
                                <th>Tanggal Event</th>
                                <th>Harga</th>
                                <th>HTM</th>
                                <th>Status</th>
                                <th>Rekomendasi</th>
                            </tr>
                        </thead>

                        <tbody id="daftarEvent">
                            @foreach($event as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->nama_event }}</td>
                                <td>{{ $item->jenis_event }}</td>
                                <td>{{ $item->tingkat }}</td>
                                <td>{{ $item->tanggal_event }}</td>
                                <td>{{ $item->harga }}</td>
                                <td>{{ $item->htm }}</td>
                                <td>{{ $item->status }}</td>

                                <td>
                                    @if($item->is_rekomendasi == 0 && $item->status == 'aktif')
                                        <form action="/admin/rekomendasi/tambah/{{ $item->id_event }}" method="POST">
                                            @csrf
                                            <button type="submit" style="background: green; color: white;">
                                                Tambah
                                            </button>
                                        </form>
                                    @elseif($item->is_rekomendasi == 1)
                                        <form action="/admin/rekomendasi/hapus/{{ $item->id_event }}" method="POST">
                                            @csrf
                                            <button type="submit" style="background: red; color: white;">
                                                Hapus
                                            </button>
                                        </form>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>

                    </table>

                </div>

                <div class="bagian-bawah-tabel">

                    <span id="jumlahData">
                        Menampilkan {{$event->count()}} event
                    </span>

                </div>

            </section>

            <!-- Informasi -->
            <div class="informasi-rekomendasi">

                <i class="bi bi-info-circle"></i>

                <div>
                    <h6>Informasi Rekomendasi</h6>

                    <p>
                        Event dengan rekomendasi aktif akan
                        ditampilkan pada beranda pengguna.
                        Urutan terkecil akan ditampilkan terlebih dahulu.
                    </p>
                </div>

            </div>

            <footer class="footer-admin">
                &copy; {{ date('Y') }} Eventra. All Rights Reserved.
            </footer>

        </div>

    </main>

    <!-- Notifikasi -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">

        <div id="notifikasiSimpan"
            class="toast"
            role="status"
            aria-live="polite">

            <div class="toast-header">

                <i class="bi bi-check-circle-fill text-success me-2"></i>

                <strong class="me-auto">Eventra</strong>

                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="toast"
                    aria-label="Tutup">
                </button>

            </div>

            <div class="toast-body" id="pesanNotifikasi">
                Perubahan tersimpan sementara.
            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('js/admin/rekomendasi.js') }}"></script>

    <script>
    document.getElementById('filterEvent').addEventListener('change', function () {

        let url = '/admin/rekomendasi';

        if (this.value == 'rekomendasi') {
            url += '?filter=rekomendasi';
        }

        window.location.href = url;

    });
    </script>

</body>

</html>
