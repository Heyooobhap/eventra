<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Kamu — Ventra</title>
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
        $tanggalLahir = !empty($profile->tanggal_lahir)
            ? date('d/m/Y', strtotime($profile->tanggal_lahir))
            : null;
    @endphp
    @if (session('delete_account_error'))
        <div class="profile-delete-error-backdrop">
            <section class="profile-delete-error-dialog" role="alertdialog" aria-modal="true" aria-labelledby="delete-account-error-title">
                <span class="profile-delete-dialog-icon"><i class="bi bi-exclamation-triangle"></i></span>
                <span class="profile-kicker">VENTRA / AKUN</span>
                <h2 id="delete-account-error-title">Akun tidak bisa dihapus</h2>
                <p>{{ session('delete_account_error') }}</p>
                <a class="profile-secondary-button" href="/profile">Mengerti</a>
            </section>
        </div>
    @endif
    <header class="profile-topbar">
        <a class="navbar-brand d-flex align-items-center me-4" href="/dashboard" aria-label="Eventra - Beranda">
        <span class="eventra-wordmark">Eventra<span>.</span></span>
        </a>
        <span class="profile-topbar-title">Profil Kamu</span>
        <a class="profile-account-pill" href="/dashboard">
            <span class="profile-mini-avatar"><i class="bi bi-person-fill"></i></span>
            <span>{{ $profile->nama ?? 'Akun Eventra' }}</span>
            <i class="bi bi-chevron-right"></i>
        </a>
    </header>
    <main class="profile-layout">
        <nav class="profile-breadcrumb" aria-label="Breadcrumb">
            <a href="/dashboard">Kamu di sini</a>
            <i class="bi bi-chevron-right"></i>
            <span>Akun</span>
        </nav>
        @if (session('profile_success'))
            <div class="profile-success" role="status">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('profile_success') }}
            </div>
        @endif
        <section class="profile-card">
            <div class="profile-heading">
                <div>
                    <span class="profile-kicker">VENTRA / AKUN</span>
                    <h1>Informasi Personal</h1>
                </div>
                <span class="profile-heading-art" aria-hidden="true"><i class="bi bi-person-vcard"></i></span>
            </div>
            <section class="profile-avatar-section" aria-label="Gambar profil">
                <div class="profile-avatar"><i class="bi bi-person-fill"></i></div>
                <div>
                    <strong>Profil kamu</strong>
                    <p>Halo, {{ $profile->nama ?? 'Akun Eventra' }}. Informasi ini membantu kami mengenalmu lebih baik.</p>
                </div>
                <span class="profile-member-badge"><i class="bi bi-patch-check"></i> Akun Ventra</span>
            </section>
            <div class="profile-details-grid">
                <article class="profile-detail">
                    <span class="profile-detail-label"><i class="bi bi-person"></i> Nama Lengkap</span>
                    <strong>{{ $profile->nama ?? 'Belum diisi' }}</strong>
                </article>
                <article class="profile-detail">
                    <span class="profile-detail-label"><i class="bi bi-envelope"></i> Email</span>
                    <strong>{{ $profile->email ?? 'Belum diisi' }}</strong>
                </article>
                <article class="profile-detail">
                    <span class="profile-detail-label"><i class="bi bi-telephone"></i> No. Telepon</span>
                    <strong>
                        @if (!empty($profile->no_telepon))
                            {{ $profile->no_telepon }}
                        @else
                            Belum diisi
                        @endif
                    </strong>
                </article>
                <article class="profile-detail">
                    <span class="profile-detail-label"><i class="bi bi-gender-ambiguous"></i> Jenis Kelamin</span>
                    <strong>{{ $profile->jenis_kelamin ?? 'Belum diisi' }}</strong>
                </article>
                <article class="profile-detail">
                    <span class="profile-detail-label"><i class="bi bi-calendar-heart"></i> Tanggal Lahir</span>
                    <strong>{{ $tanggalLahir ?? 'Belum diisi' }}</strong>
                </article>
            </div>
            <div class="profile-actions">
                <a class="profile-primary-button" href="/edit_profile">
                    <i class="bi bi-pencil-square"></i> Edit Profil
                </a>
                <a class="profile-secondary-button" href="/dashboard">Kembali ke Dashboard</a>
                @if (isset($user))
                    <button class="profile-delete-button" type="button" data-open-delete-dialog>
                        <i class="bi bi-trash3"></i> Hapus Akun
                    </button>
                    <dialog class="profile-delete-dialog" aria-labelledby="delete-dialog-title" aria-describedby="delete-dialog-description">
                        <span class="profile-delete-dialog-icon"><i class="bi bi-exclamation-triangle"></i></span>
                        <span class="profile-kicker">VENTRA / AKUN</span>
                        <h2 id="delete-dialog-title">Yakin ingin menghapus akun?</h2>
                        <p id="delete-dialog-description">Akun dan data profil akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.</p>
                        <div class="profile-delete-confirmation-actions">
                            <button class="profile-secondary-button" type="button" data-close-delete-dialog>Batalkan</button>
                            <form action="/delete_profile" method="POST">
                                @csrf
                                <button class="profile-delete-button" type="submit">Ya, hapus akun</button>
                            </form>
                        </div>
                    </dialog>
                @endif
            </div>
        </section>
        <p class="profile-page-note"><i class="bi bi-shield-lock"></i> Informasi akun hanya dapat dilihat olehmu.</p>
    </main>
    @if (isset($user))
        <script>
            const deleteDialog = document.querySelector('.profile-delete-dialog');
            document.querySelector('[data-open-delete-dialog]').addEventListener('click', () => deleteDialog.showModal());
            document.querySelector('[data-close-delete-dialog]').addEventListener('click', () => deleteDialog.close());
        </script>
    @endif
</body>
</html>