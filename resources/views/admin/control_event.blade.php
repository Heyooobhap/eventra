
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Control Event - Eventra</title>

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">

    <link href="{{ asset('css/css_admin/sidebar.css') }}" rel="stylesheet">
    <link href="{{ asset('css/css_admin/control_event.css') }}" rel="stylesheet">
</head>

<body>

    @include('admin.sidebar')

    <main class="konten-admin">

        <!-- Navbar -->
        <header class="navbar-admin">

            <div class="judul-navbar">
                <h5>Control Event</h5>
                <p>Pengawasan dan manajemen event</p>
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

        <div class="isi-control-event">

            <!-- Banner -->
            <section class="banner-control">

                <div>

                    <span class="label-banner">
                        MANAJEMEN EVENTRA
                    </span>

                    <h1>Control Event</h1>

                </div>

                <div class="ikon-banner">
                    <i class="bi bi-calendar2-check"></i>
                </div>

            </section>

            <!-- Statistik -->
            <section class="row g-3 bagian-statistik">

                <div class="col-12 col-sm-6 col-xl-3">

                    <div class="kartu-statistik">

                        <div class="ikon-statistik ungu">
                            <i class="bi bi-calendar-event"></i>
                        </div>

                        <p>Total Event</p>
                        <h2 id="totalEvent">{{$jevent}}</h2>
                        <span>Seluruh event terdaftar</span>

                    </div>

                </div>

                <div class="col-12 col-sm-6 col-xl-3">

                    <div class="kartu-statistik">

                        <div class="ikon-statistik oranye">
                            <i class="bi bi-clock-history"></i>
                        </div>

                        <p>Menunggu Persetujuan</p>
                        <h2 id="totalMenunggu">{{$jpending}}</h2>
                        <span>Event perlu ditinjau</span>

                    </div>

                </div>

                <div class="col-12 col-sm-6 col-xl-3">

                    <div class="kartu-statistik">

                        <div class="ikon-statistik hijau">
                            <i class="bi bi-check-circle"></i>
                        </div>

                        <p>Disetujui</p>
                        <h2 id="totalDisetujui">{{$jaktif}}</h2>
                        <span>Event yang disetujui</span>

                    </div>

                </div>

                <div class="col-12 col-sm-6 col-xl-3">

                    <div class="kartu-statistik">

                        <div class="ikon-statistik merah">
                            <i class="bi bi-shield-x"></i>
                        </div>

                        <p>Ditolak / Nonaktif</p>
                        <h2 id="totalNonaktif">{{$jnon}}</h2>
                        <span>Event tidak ditampilkan</span>

                    </div>

                </div>

            </section>

            <!-- Daftar Event -->
            <section class="kartu-control">

                <div class="kepala-kartu">

                    <div>

                        <h4>Daftar Event</h4>

                        <p>
                            Kelola dan tinjau event dari penyelenggara.
                        </p>

                    </div>

                </div>

                <!-- Filter -->
                <div class="bagian-filter">

                    <form action="/admin/control-event" method="GET" class="d-flex gap-3">

                        <div class="kolom-pencarian">
                            <i class="bi bi-search"></i>

                            <input type="text"
                                name="search"
                                id="cariEvent"
                                value="{{ request('search') }}"
                                placeholder="Cari nama event..."
                                aria-label="Cari event">
                        </div>

                        <select name="kategori"
                            id="filterKategori"
                            class="filter-event"
                            onchange="this.form.submit()">

                            <option value="semua">Semua Kategori</option>

                            <option value="Olahraga" {{ request('kategori') == 'Olahraga' ? 'selected' : '' }}>Olahraga</option>
                            <option value="Teknologi" {{ request('kategori') == 'Teknologi' ? 'selected' : '' }}>Teknologi</option>
                            <option value="Sains_dan_Math" {{ request('kategori') == 'Sains_dan_Math' ? 'selected' : '' }}>Sains dan Math</option>
                            <option value="Agama" {{ request('kategori') == 'Agama' ? 'selected' : '' }}>Agama</option>
                            <option value="Seni_dan_Kebudayaan" {{ request('kategori') == 'Seni_dan_Kebudayaan' ? 'selected' : '' }}>Seni dan Kebudayaan</option>

                        </select>

                        <select name="status"
                            id="filterStatus"
                            class="filter-event"
                            onchange="this.form.submit()">

                            <option value="semua">Semua Status</option>

                            <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                            <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                            <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>

                        </select>

                    </form>

                </div>

                <!-- Tabel Event -->
                <div class="table-responsive">

                    <table class="table tabel-control align-middle">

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
                                <th>Aksi</th>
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
                                    @if($item->status == 'pending')
                                        <a href="/admin/detail_event_admin/{{$item->id_event}}">Lihat Detail</a>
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
            <div class="informasi-control">

                <i class="bi bi-info-circle"></i>

                <div>

                    <h6>Informasi Pengawasan Event</h6>

                    <p>
                        Tinjau informasi event sebelum memberikan
                        persetujuan. Event yang ditolak atau
                        dinonaktifkan tidak seharusnya ditampilkan
                        kepada pengguna.
                    </p>

                </div>

            </div>

            <footer class="footer-admin">
                &copy; {{ date('Y') }} Eventra. All Rights Reserved.
            </footer>

        </div>

    </main>

    <!-- Modal Konfirmasi -->
    <div class="modal fade"
        id="modalKonfirmasi"
        tabindex="-1"
        aria-labelledby="judulModal"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-body p-4">

                    <div class="ikon-modal" id="ikonModal">
                        <i class="bi bi-question-circle"></i>
                    </div>

                    <h4 class="text-center" id="judulModal">
                        Konfirmasi
                    </h4>

                    <p class="text-secondary text-center"
                        id="pesanModal">
                    </p>

                    <!-- Alasan Penolakan -->
                    <div id="bagianAlasan" class="d-none mb-3">

                        <label for="alasanPenolakan"
                            class="form-label fw-semibold">

                            Alasan Penolakan

                        </label>

                        <textarea
                            id="alasanPenolakan"
                            class="form-control"
                            rows="4"
                            maxlength="500"
                            placeholder="Masukkan alasan penolakan event...">
                        </textarea>

                    </div>

                    <div class="d-flex justify-content-center gap-2 mt-4">

                        <button type="button"
                            class="btn btn-light px-4"
                            data-bs-dismiss="modal">

                            Batal

                        </button>

                        <button type="button"
                            class="btn btn-primary px-4"
                            id="tombolKonfirmasi">

                            Konfirmasi

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Notifikasi -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">

        <div id="notifikasiEvent"
            class="toast"
            role="status"
            aria-live="polite">

            <div class="toast-header">

                <i class="bi bi-info-circle text-primary me-2"></i>

                <strong class="me-auto">Eventra</strong>

                <button type="button"
                    class="btn-close"
                    data-bs-dismiss="toast"
                    aria-label="Tutup">
                </button>

            </div>

            <div class="toast-body" id="pesanNotifikasi"></div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const urlDetailEvent = @json(url('/admin/control-event/detail'));
    </script>

    <script src="{{ asset('js/admin/control_event.js') }}"></script>

</body>

</html>
