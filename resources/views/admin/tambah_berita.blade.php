<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Berita - Eventra</title>

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">

    <link href="{{ asset('css/css_admin/sidebar.css') }}" rel="stylesheet">
    <link href="{{ asset('css/css_admin/tambah_berita.css') }}" rel="stylesheet">
</head>

<body>

    @include('admin.sidebar')

    <main class="konten-admin">

        <!-- Navbar -->
        <header class="navbar-admin">

            <div class="judul-navbar">
                <h5>Tambah Berita</h5>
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

        <div class="isi-tambah-berita">

            <!-- Tombol Kembali -->
            <a href="{{ url('/admin/berita') }}"
                class="tombol-kembali">

                <i class="bi bi-arrow-left"></i>
                Kembali ke Daftar Berita

            </a>

            <!-- Banner -->
            <section class="banner-tambah-berita">

                <div>

                    <span class="label-banner">
                        MANAJEMEN EVENTRA
                    </span>

                    <h1>Tambah Berita Baru</h1>

                    <p>
                        Buat dan publikasikan informasi terbaru
                        untuk seluruh pengguna Eventra.
                    </p>

                </div>

                <div class="ikon-banner">
                    <i class="bi bi-file-earmark-plus"></i>
                </div>

            </section>

            <!-- Form Tambah Berita -->
            <section class="kartu-form">

                <div class="judul-form">

                    <h4>Informasi Berita</h4>

                    <p>
                        Lengkapi informasi berita di bawah ini.
                    </p>

                </div>

                <!-- Pesan Kesalahan -->
                @if ($errors->any())

                    <div class="alert alert-danger">

                        <strong>Berita gagal disimpan!</strong>

                        <ul class="mb-0 mt-2">

                            @foreach ($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif

                <!-- Form -->
                <form action="{{ route('admin.berita.store') }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    <!-- Judul Berita -->
                    <div class="grup-form">

                        <label for="judulBerita">
                            Judul Berita
                            <span class="wajib">*</span>
                        </label>

                        <input type="text"
                            id="judulBerita"
                            name="judul_berita"
                            class="input-form"
                            placeholder="Masukkan judul berita..."
                            value="{{ old('judul_berita') }}"
                            maxlength="150"
                            required>

                        <div class="keterangan-input">
                            Maksimal 150 karakter.
                        </div>

                    </div>

                    <!-- Upload Gambar -->
                    <div class="grup-form">

                        <label for="gambarBerita">
                            Gambar Berita
                            <span class="wajib">*</span>
                        </label>

                        <div class="area-upload">

                            <div class="ikon-upload">
                                <i class="bi bi-cloud-arrow-up"></i>
                            </div>

                            <h6>Upload Gambar Berita</h6>

                            <p>
                                JPG, JPEG, PNG — Maksimal 2 MB
                            </p>

                            <input type="file"
                                id="gambarBerita"
                                name="gambar_berita"
                                class="form-control mt-3"
                                accept="image/jpeg,image/png"
                                required>

                        </div>

                        <div class="keterangan-input">
                            Pilih gambar yang sesuai dengan isi berita.
                        </div>

                    </div>

                    <!-- Isi Berita -->
                    <div class="grup-form">

                        <label for="isiBerita">
                            Isi Berita
                            <span class="wajib">*</span>
                        </label>

                        <textarea
                            id="isiBerita"
                            name="isi_berita"
                            class="input-form textarea-form"
                            rows="10"
                            placeholder="Tuliskan isi berita di sini..."
                            required>{{ old('isi_berita') }}</textarea>

                        <div class="keterangan-input">
                            Tuliskan informasi berita secara lengkap.
                        </div>

                    </div>

                    <!-- Status Berita -->
                    <div class="grup-form">

                        <label for="statusBerita">
                            Status Berita
                            <span class="wajib">*</span>
                        </label>

                        <select id="statusBerita"
                            name="status_berita"
                            class="input-form"
                            required>

                            <option value="draft"
                                {{ old('status_berita', 'draft') == 'draft' ? 'selected' : '' }}>

                                Draft

                            </option>

                            <option value="publikasi"
                                {{ old('status_berita') == 'publikasi' ? 'selected' : '' }}>

                                Dipublikasikan

                            </option>

                        </select>

                        <div class="keterangan-input">

                            Draft: berita belum ditampilkan kepada pengguna.
                            <br>
                            Dipublikasikan: berita siap ditampilkan kepada pengguna.

                        </div>

                    </div>

                    <!-- Informasi -->
                    <div class="informasi-form">

                        <i class="bi bi-info-circle"></i>

                        <p>
                            Pastikan judul, gambar, dan isi berita
                            sudah benar sebelum dipublikasikan.
                        </p>

                    </div>

                    <!-- Tombol Aksi -->
                    <div class="bagian-tombol">

                        <a href="{{ url('/admin/berita') }}"
                            class="tombol-batal">

                            <i class="bi bi-x-lg"></i>
                            Batal

                        </a>

                        <button type="submit"
                            class="tombol-simpan">

                            <i class="bi bi-floppy"></i>
                            Simpan Berita

                        </button>

                    </div>

                </form>

            </section>

            <!-- Footer -->
            <footer class="footer-admin">

                &copy; {{ date('Y') }} Eventra. All Rights Reserved.

            </footer>

        </div>

    </main>

</body>

</html>