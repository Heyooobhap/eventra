<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil — Ventra</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/00-variables.css') }}">
    <link rel="stylesheet" href="{{ asset('css/01-navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/09-profile.css') }}">
</head>
<body class="ventra-profile-page">
    @php
        $profile = $user ?? $admin;
    @endphp
    <header class="profile-topbar">
        <a class="navbar-brand d-flex align-items-center me-4" href="/dashboard" aria-label="Eventra - Beranda">
        <span class="eventra-wordmark">Eventra<span>.</span></span>
        </a>
        <span class="profile-topbar-title">Edit Profil</span>
        <a class="profile-account-pill" href="/profile">
            <span class="profile-mini-avatar"><i class="bi bi-person-fill"></i></span>
            <span>{{ $profile->nama ?? 'Akun Eventra' }}</span>
            <i class="bi bi-chevron-right"></i>
        </a>
    </header>
    <main class="profile-layout">
        <nav class="profile-breadcrumb" aria-label="Breadcrumb">
            <a href="/dashboard">Kamu di sini</a>
            <i class="bi bi-chevron-right"></i>
            <a href="/profile">Akun</a>
            <i class="bi bi-chevron-right"></i>
            <span>Edit Profil</span>
        </nav>
        <section class="profile-card profile-edit-card">
            <div class="profile-heading">
                <div>
                    <span class="profile-kicker">VENTRA / AKUN</span>
                    <h1>Informasi Personal</h1>
                    <p>Perbarui data dirimu agar profil tetap akurat.</p>
                </div>
                <span class="profile-heading-art" aria-hidden="true"><i class="bi bi-person-vcard"></i></span>
            </div>
            @if ($errors->any())
                <div class="profile-errors" role="alert">
                    @foreach ($errors->all() as $error)
                        <p><i class="bi bi-exclamation-circle"></i> {{ $error }}</p>
                    @endforeach
                </div>
            @endif
            <div class="profile-avatar-section">
                <div class="profile-avatar"><i class="bi bi-person-fill"></i></div>
                <div>
                    <strong>Foto profil</strong>
                    <p>Avatar dibuat dari inisial nama lengkapmu.</p>
                </div>
                <span class="profile-member-badge"><i class="bi bi-palette"></i> Profil Ventra</span>
            </div>
            <form action="{{ url('/edit_profile') }}" method="POST" class="profile-edit-form">
                @csrf
                <div class="profile-form-grid">
                    <div class="profile-field profile-field-wide">
                        <label for="nama">Nama Lengkap <span>*</span></label>
                        <div class="profile-input-wrap">
                            <i class="bi bi-person"></i>
                            <input id="nama" type="text" name="nama" value="{{ old('nama', $profile->nama) }}" autocomplete="name" required>
                        </div>
                    </div>
                    <div class="profile-field profile-field-wide">
                        <label for="email">Email <span>*</span></label>
                        <div class="profile-input-wrap">
                            <i class="bi bi-envelope"></i>
                            <input id="email" type="email" name="email" value="{{ old('email', $profile->email) }}" autocomplete="email" required>
                        </div>
                    </div>
                    <div class="profile-field profile-field-wide">
                        <label for="no_telepon">No. Telepon</label>
                        <div class="profile-input-wrap">
                            <i class="bi bi-telephone"></i>
                            <input id="no_telepon" type="tel" name="no_telepon" value="{{ old('no_telepon', $profile->no_telepon ?? '') }}" autocomplete="tel" maxlength="20" placeholder="Contoh: 081234567890">
                        </div>
                    </div>
                    <div class="profile-field">
                        <label for="jenis_kelamin">Jenis Kelamin</label>
                        <div class="profile-input-wrap">
                            <i class="bi bi-gender-ambiguous"></i>
                            <select id="jenis_kelamin" name="jenis_kelamin">
                                <option value="">Pilih jenis kelamin</option>
                                <option value="Laki-laki" {{ old('jenis_kelamin', $profile->jenis_kelamin ?? '') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ old('jenis_kelamin', $profile->jenis_kelamin ?? '') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                    </div>
                    <div class="profile-field">
                        <label for="tanggal_lahir">Tanggal Lahir</label>
                        <div class="profile-input-wrap">
                            <i class="bi bi-calendar-heart"></i>
                            <input id="tanggal_lahir" type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $profile->tanggal_lahir ?? '') }}" max="{{ date('Y-m-d') }}">
                        </div>
                    </div>
                </div>
                <div class="profile-form-footer">
                    <a class="profile-secondary-button" href="/profile">Batal</a>
                    <button class="profile-primary-button" type="submit"><i class="bi bi-check2"></i> Simpan Perubahan</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>