<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Berita - Eventra</title>

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">

    <link href="{{ asset('css/css_admin/sidebar.css') }}" rel="stylesheet">
    <link href="{{ asset('css/css_admin/berita.css') }}" rel="stylesheet">
</head>

<body>

    @include('admin.sidebar')

    <main class="konten-admin">

        <!-- Navbar -->
        <header class="navbar-admin">

            <div class="judul-navbar">
                <h5>Kelola Berita</h5>
                <p>Manajemen berita Eventra</p>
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

        <div class="isi-berita">

            <!-- Banner -->
            <section class="banner-berita">

                <div>
                    <span class="label-banner">
                        MANAJEMEN EVENTRA
                    </span>

                    <h1>Kelola Berita Eventra</h1>

                </div>

                <div class="ikon-banner">
                    <i class="bi bi-newspaper"></i>
                </div>

            </section>

            <!-- Statistik -->
            <section class="row g-3 bagian-statistik">

                <div class="col-12 col-md-4">

                    <div class="kartu-statistik">

                        <div class="ikon-statistik ungu">
                            <i class="bi bi-newspaper"></i>
                        </div>

                        <p>Total Berita</p>
                        <h2 id="totalBerita">{{$jberita}}</h2>
                        <span>Seluruh berita Eventra</span>

                    </div>

                </div>

                <div class="col-12 col-md-4">

                    <div class="kartu-statistik">

                        <div class="ikon-statistik hijau">
                            <i class="bi bi-check-circle"></i>
                        </div>

                        <p>Dipublikasikan</p>
                        <h2 id="totalPublikasi">{{$publish}}</h2>
                        <span>Berita yang telah diterbitkan</span>

                    </div>

                </div>

                <div class="col-12 col-md-4">

                    <div class="kartu-statistik">

                        <div class="ikon-statistik oranye">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>

                        <p>Draft</p>
                        <h2 id="totalDraft">{{$draft}}</h2>
                        <span>Berita belum diterbitkan</span>

                    </div>

                </div>

            </section>

            <!-- Daftar Berita -->
            <section class="kartu-berita">

                <div class="kepala-kartu">

                    <div>
                        <h4>Daftar Berita</h4>
                        <p>Kelola seluruh berita yang tersedia.</p>
                    </div>

                    <a href="{{ url('/admin/berita/tambah') }}"
                        class="tombol-tambah">

                        <i class="bi bi-plus-lg"></i>
                        Tambah Berita

                    </a>

                </div>
                
                <!-- Pencarian dan Filter -->
                <div class="bagian-filter">

                    <form action="/admin/berita" method="GET" class="d-flex gap-3">

                        <div class="kolom-pencarian">
                            <i class="bi bi-search"></i>

                            <input type="text"
                                name="search"
                                id="cariBerita"
                                value="{{ request('search') }}"
                                placeholder="Cari berita..."
                                aria-label="Cari judul berita">
                        </div>

                        <select name="filter"
                            id="filterBerita"
                            class="filter-berita"
                            aria-label="Filter status berita"
                            onchange="this.form.submit()">

                            <option value="semua"
                                {{ request('filter') == 'semua' || !request('filter') ? 'selected' : '' }}>
                                Semua Status
                            </option>

                            <option value="publikasi"
                                {{ request('filter') == 'publikasi' ? 'selected' : '' }}>
                                Dipublikasikan
                            </option>

                            <option value="draft"
                                {{ request('filter') == 'draft' ? 'selected' : '' }}>
                                Draft
                            </option>

                        </select>

                    </form>

                </div>


                <!-- Tabel Berita -->
                <div class="table-responsive">

                    <table class="table tabel-berita align-middle">

                        <thead>

                            <tr>
                                <th>No.</th>
                                <th>Judul Berita</th>
                                <th>Tanggal Dibuat</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>

                        </thead>

                        <tbody id="daftarBerita">

                                @forelse ($berita as $item)

                                    <tr>

                                        <td>{{ $loop->iteration }}</td>

                                        <td>{{ $item->judul_berita }}</td>

                                        <td>
                                            {{ date('d-m-Y', strtotime($item->created_at)) }}
                                        </td>

                                        <td>
                                            @if ($item->status_berita == 'publikasi')

                                                <span class="badge bg-success">
                                                    Dipublikasikan
                                                </span>

                                            @else

                                                <span class="badge bg-warning text-dark">
                                                    Draft
                                                </span>

                                            @endif
                                        </td>

                                        <td>

                                            <div class="d-flex gap-2">

                                                <!-- Edit Berita -->
                                                <a href="{{ route('admin.berita.edit', $item->id_berita) }}"
                                                    class="btn btn-sm btn-outline-primary">

                                                    <i class="bi bi-pencil-square"></i>
                                                    Edit

                                                </a>

                                                <!-- Hapus Berita -->
                                                <form action="{{ route('admin.berita.destroy', $item->id_berita) }}"
                                                    method="POST">

                                                    @csrf

                                                    <button type="submit"
                                                        class="btn btn-sm btn-outline-danger">

                                                        <i class="bi bi-trash"></i>
                                                        Hapus

                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="5" class="text-center py-4">
                                            Belum ada berita.
                                        </td>
                                    </tr>

                                @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="bagian-bawah-tabel">

                    <span id="jumlahData">
                        Menampilkan {{$berita->count()}} berita
                    </span>

                </div>

            </section>

            <footer class="footer-admin">
                &copy; {{ date('Y') }} Eventra. All Rights Reserved.
            </footer>

        </div>

    </main>

    <!-- Modal Hapus Berita -->
    <div class="modal fade"
        id="modalHapus"
        tabindex="-1"
        aria-labelledby="judulModalHapus"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-body text-center p-4">

                    <div class="ikon-hapus-modal">
                        <i class="bi bi-trash3"></i>
                    </div>

                    <h4 id="judulModalHapus">
                        Hapus Berita?
                    </h4>

                    <p class="text-secondary">
                        Apakah kamu yakin ingin menghapus berita
                        <strong id="namaBeritaHapus"></strong>?
                    </p>

                    <div class="d-flex gap-2 justify-content-center mt-4">

                        <button type="button"
                            class="btn btn-light px-4"
                            data-bs-dismiss="modal">

                            Batal

                        </button>

                        <button type="button"
                            class="btn btn-danger px-4"
                            id="konfirmasiHapus">

                            Hapus Berita

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Notifikasi -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">

        <div id="notifikasiBerita"
            class="toast"
            role="status"
            aria-live="polite">

            <div class="toast-header">

                <i class="bi bi-info-circle text-success me-2"></i>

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
        const urlEditBerita = @json(url('/admin/berita/edit'));
    </script>

    <script src="{{ asset('js/admin/berita.js') }}"></script>

</body>

</html>