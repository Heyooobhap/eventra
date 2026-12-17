<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Berita - Eventra</title>

    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">

    <link href="{{ asset('css/css_admin/sidebar.css') }}" rel="stylesheet">
    <link href="{{ asset('css/css_admin/tambah_berita.css') }}" rel="stylesheet">
    <link href="{{ asset('css/css_admin/edit_berita.css') }}" rel="stylesheet">
</head>

<body>

    @include('admin.sidebar')

    <main class="konten-admin">

        <!-- Navbar -->
        <header class="navbar-admin">

            <div class="judul-navbar">
                <h5>Edit Berita</h5>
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

        <div class="isi-edit-berita">

            <!-- Tombol Kembali -->
            <a href="{{ url('/admin/berita') }}"
                class="tombol-kembali">

                <i class="bi bi-arrow-left"></i>
                Kembali ke Daftar Berita

            </a>

            <!-- Banner -->
            <section class="banner-edit-berita">

                <div>

                    <span class="label-banner">
                        MANAJEMEN EVENTRA
                    </span>

                    <h1>Edit Berita</h1>

                    <p>
                        Perbarui informasi berita yang
                        telah dibuat sebelumnya.
                    </p>

                </div>

                <div class="ikon-banner">
                    <i class="bi bi-pencil-square"></i>
                </div>

            </section>

            <!-- Form Edit Berita -->
            <section class="kartu-form">

                <div class="judul-form">

                    <h4>Informasi Berita</h4>

                    <p>
                        Ubah informasi berita sesuai kebutuhan.
                    </p>

                </div>

                <!-- Pesan Error -->
                @if ($errors->any())

                    <div class="alert alert-danger">

                        <strong>Berita gagal diperbarui!</strong>

                        <ul class="mb-0 mt-2">

                            @foreach ($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif

                <!-- Form -->
                    <form action="{{ route('admin.berita.update', $berita->id_berita) }}"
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
                            value="{{ old('judul_berita', $berita->judul_berita) }}"
                            maxlength="150"
                            required>

                        <div class="keterangan-input">
                            Maksimal 150 karakter.
                        </div>

                    </div>

                    <!-- Gambar Berita -->
                    <div class="grup-form">

                        <label for="gambarBerita">
                            Gambar Berita
                        </label>

                        <div class="area-upload">

                            @if ($berita->gambar_berita)

                                <img src="{{ asset('storage/' . $berita->gambar_berita) }}"
                                    class="preview-gambar"
                                    alt="{{ $berita->judul_berita }}">

                            @else

                                <div class="ikon-upload">
                                    <i class="bi bi-image"></i>
                                </div>

                                <h6>Belum Ada Gambar</h6>

                            @endif

                        </div>

                        <div class="mt-3">

                            <label for="gambarBerita">
                                Ganti Gambar Berita
                            </label>

                            <input type="file"
                                id="gambarBerita"
                                name="gambar_berita"
                                class="form-control"
                                accept="image/jpeg,image/png">

                        </div>

                        <div class="keterangan-input">
                            JPG, JPEG, PNG — Maksimal 2 MB.
                        </div>

                        <div class="keterangan-input">
                            Kosongkan jika tidak ingin mengganti gambar.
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
                            placeholder="Tuliskan isi berita..."
                            required>{{ old('isi_berita', $berita->isi_berita) }}</textarea>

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
                                {{ old('status_berita', $berita->status_berita) == 'draft' ? 'selected' : '' }}>

                                Draft

                            </option>

                            <option value="publikasi"
                                {{ old('status_berita', $berita->status_berita) == 'publikasi' ? 'selected' : '' }}>

                                Dipublikasikan

                            </option>

                        </select>

                        <div class="keterangan-input">
                            Draft: berita belum ditampilkan kepada pengguna.
                            <br>
                            Dipublikasikan: berita siap ditampilkan kepada pengguna.
                        </div>

                    </div>

                    <!-- Tanggal Berita -->
                    <div class="tanggal-berita">

                        <i class="bi bi-calendar-event"></i>

                        <div>

                            <span>Tanggal Dibuat</span>

                            <strong>
                                {{ $berita->created_at
                                    ? date('d-m-Y', strtotime($berita->created_at))
                                    : '-' }}
                            </strong>

                        </div>

                    </div>

                    <!-- Informasi -->
                    <div class="informasi-form">

                        <i class="bi bi-info-circle"></i>

                        <p>
                            Pastikan informasi yang diperbarui
                            sudah benar sebelum menyimpan perubahan.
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
                            Simpan Perubahan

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