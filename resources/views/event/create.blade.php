<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Event - Eventra</title>

    <link rel="stylesheet" href="{{ asset('css/04-events.css') }}">
    <link rel="stylesheet" href="{{ asset('css/11-create-event.css') }}">

</head>
<body>

    <main class="create-container">

        <a href="{{ url('/events') }}" class="back-link">
            &larr; Kembali ke Events
        </a>

        <header class="page-heading">
            <span class="heading-label">EVENTRA</span>
            <h1>Buat Event Baru</h1>
            <p>Bagikan kegiatan menarikmu dan mulai buat event bersama Eventra.</p>
        </header>

        @if ($errors->any())
            <div class="error-box">
                <strong>Terjadi kesalahan!</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/create') }}" method="POST"
              enctype="multipart/form-data">

            @csrf

            <!-- INFORMASI DASAR -->
            <section class="form-section">
                <div class="section-heading">
                    <span class="section-number">01</span>
                    <div>
                        <h2>Informasi Dasar</h2>
                        <p>Masukkan identitas utama event kamu.</p>
                    </div>
                </div>

                <div class="form-group">
                    <label for="nama_event">Nama Event <span>*</span></label>
                    <input
                        type="text"
                        id="nama_event"
                        name="nama_event"
                        placeholder="Contoh: Festival Teknologi 2026"
                        value="{{ old('nama_event') }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="gambar">Poster Event <span>*</span></label>
                    <input
                        type="file"
                        id="gambar"
                        name="gambar"
                        accept=".jpg,.jpeg,.png"
                        required
                    >
                    <small>Format JPG, JPEG, atau PNG. Maksimal 5 MB.</small>

                    <div class="poster-preview" id="poster-container">
                        <img id="preview-image" alt="Preview poster">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="jenis_event">Jenis Event <span>*</span></label>
                        <select id="jenis_event" name="jenis_event" required>
                            <option value="">Pilih Jenis Event</option>
                            @foreach ([
                                'Olahraga',
                                'Agama',
                                'Seni dan Kebudayaan',
                                'Teknologi',
                                'Sains dan Math'
                            ] as $jenis)
                                <option value="{{ $jenis }}"
                                    {{ old('jenis_event') == $jenis ? 'selected' : '' }}>
                                    {{ $jenis }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="tingkat">Tingkat Event <span>*</span></label>
                        <select id="tingkat" name="tingkat" required>
                            <option value="">Pilih Tingkat</option>
                            @foreach ([
                                'Kampus',
                                'Daerah',
                                'Nasional',
                                'Internasional'
                            ] as $tingkat)
                                <option value="{{ $tingkat }}"
                                    {{ old('tingkat') == $tingkat ? 'selected' : '' }}>
                                    {{ $tingkat }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </section>

            <!-- JADWAL DAN LOKASI -->
            <section class="form-section">
                <div class="section-heading">
                    <span class="section-number">02</span>
                    <div>
                        <h2>Jadwal dan Lokasi</h2>
                        <p>Tentukan waktu dan tempat pelaksanaan event.</p>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="tanggal_event">Tanggal Event <span>*</span></label>
                        <input
                            type="date"
                            id="tanggal_event"
                            name="tanggal_event"
                            value="{{ old('tanggal_event') }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="lokasi">Lokasi Event <span>*</span></label>
                        <input
                            type="text"
                            id="lokasi"
                            name="lokasi"
                            placeholder="Contoh: Gedung Serbaguna"
                            value="{{ old('lokasi') }}"
                            required
                        >
                    </div>
                </div>
            </section>

            <!-- INFORMASI TIKET -->
            <section class="form-section">
                <div class="section-heading">
                    <span class="section-number">03</span>
                    <div>
                        <h2>Informasi Tiket</h2>
                        <p>Tentukan biaya pendaftaran dan tiket masuk.</p>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="kuota">Kuota Pendaftaran Peserta <span>*</span></label>
                        <div class="price-input">
                            <input
                                type="number"
                                id="kuota"
                                name="kuota"
                                min="1"
                                placeholder="1"
                                value="{{ old('kuota', 1) }}"
                                required
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="harga">Harga Pendaftaran Peserta <span>*</span></label>
                        <div class="price-input">
                            <span>Rp</span>
                            <input
                                type="number"
                                id="harga"
                                name="harga"
                                min="0"
                                placeholder="0"
                                value="{{ old('harga', 0) }}"
                                required
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="htm">Harga Tiket Penonton <span>*</span></label>
                        <div class="price-input">
                            <span>Rp</span>
                            <input
                                type="number"
                                id="htm"
                                name="htm"
                                min="0"
                                placeholder="0"
                                value="{{ old('htm', 0) }}"
                                required
                            >
                        </div>
                    </div>
                </div>
            </section>

            <!-- DESKRIPSI -->
            <section class="form-section">
                <div class="section-heading">
                    <span class="section-number">04</span>
                    <div>
                        <h2>Deskripsi Event</h2>
                        <p>Ceritakan informasi lengkap mengenai event kamu.</p>
                    </div>
                </div>

                <div class="form-group">
                    <label for="detail_deskripsi">Deskripsi Lengkap <span>*</span></label>
                    <textarea
                        id="detail_deskripsi"
                        name="detail_deskripsi"
                        rows="7"
                        placeholder="Jelaskan tujuan, rangkaian kegiatan, dan informasi event..."
                        required
                    >{{ old('detail_deskripsi') }}</textarea>
                </div>
            </section>

            <!-- SYARAT DAN KETENTUAN -->
            <section class="form-section">
                <div class="section-heading">
                    <span class="section-number">05</span>
                    <div>
                        <h2>Syarat dan Ketentuan</h2>
                        <p>Tuliskan aturan yang harus dipatuhi peserta atau pengunjung.</p>
                    </div>
                </div>

                <div class="form-group">
                    <label for="syarat_ketentuan">Syarat dan Ketentuan <span>*</span></label>
                    <textarea
                        id="syarat_ketentuan"
                        name="syarat_ketentuan"
                        rows="7"
                        placeholder="1. Peserta wajib melakukan pendaftaran.
                                     2. Peserta wajib hadir tepat waktu.
                                     3. Tiket yang sudah dibeli tidak dapat dikembalikan."
                        required
                    >{{ old('syarat_ketentuan') }}</textarea>
                </div>
            </section>

            <!-- TOMBOL -->
            <div class="form-actions">
                <a href="{{ url('/events') }}" class="cancel-button">
                    Batal
                </a>

                <button type="submit" class="submit-button">
                    Buat Event
                    <span>&rarr;</span>
                </button>
            </div>

        </form>
    </main>

    <script>
        const inputGambar = document.getElementById('gambar');
        const previewImage = document.getElementById('preview-image');
        const posterContainer = document.getElementById('poster-container');

        inputGambar.addEventListener('change', function () {
            const file = this.files[0];

            if (file) {
                previewImage.src = URL.createObjectURL(file);
                posterContainer.style.display = 'block';
            } else {
                previewImage.src = '';
                posterContainer.style.display = 'none';
            }
        });
    </script>

</body>
</html>