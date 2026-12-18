<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sidebar</title>
     <link href="{{ asset('css/00-variables.css') }}" rel="stylesheet">
     <link href="{{ asset('css/02-sidebar.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">

</head>
<body>
<header class="bar-atas">
    <div class="d-flex align-items-center">
        <button class="tombol-menu d-lg-none" type="button"
                data-bs-toggle="offcanvas" data-bs-target="#sidebarAkun"
                aria-controls="sidebarAkun" aria-label="Buka menu">
            <i class="bi bi-list"></i>
        </button>
        <a href="/dashboard">
            <span class="eventra-wordmark">Eventra<span>.</span></span>
        </a>
    </div>

    <a class="tombol-akun" href="/profile">
        <i class="bi bi-person-circle fs-5"></i> Akun
    </a>
</header>

<div class="kolom-sidebar">
    <div class="offcanvas-lg offcanvas-start" tabindex="-1" id="sidebarAkun" aria-labelledby="judulSidebar">

        <div class="offcanvas-header d-lg-none">
            <h5 class="offcanvas-title" id="judulSidebar">Menu</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                    data-bs-target="#sidebarAkun" aria-label="Tutup"></button>
        </div>

        <div class="offcanvas-body sidebar-isi"> 
            <a class="menu-item {{ ($menuAktif ?? '') == 'tiket' ? 'menu-item-aktif' : '' }}" href="/events">
                <i class="bi bi-ticket-perforated"></i><span>Jelajahi Event</span>
            </a>
            <a class="menu-item {{ ($menuAktif ?? '') == 'tiket' ? 'menu-item-aktif' : '' }}" href="/tiket_saya/{{session('user_id')}}">
                <i class="bi bi-ticket-perforated"></i><span>E-Ticket</span>
            </a>
            <a class="menu-item {{ ($menuAktif ?? '') == 'e-ticket' ? 'menu-item-aktif' : '' }}" href="/pembayaran/{{session('user_id')}}">
                <i class="bi bi-qr-code"></i><span>Pembayaran</span>
            </a>
            <a class="menu-item {{ ($menuAktif ?? '') == 'riwayat_tiket' ? 'menu-item-aktif' : '' }}" href="/riwayat_tiket/{{session('user_id')}}">
                <i class="bi bi-people"></i><span>Riwayat Tiket</span>
            </a>


            <div class="menu-judul">
                <div class="menu-garis">Akun</div>
            </div>

            <a class="menu-item {{ ($menuAktif ?? '') == 'profil' ? 'menu-item-aktif' : '' }}" href="/profile">
                <i class="bi bi-person"></i><span>Profil</span>
            </a>

            <div class="menu-bawah">
                <div class="menu-garis"></div>
                <a class="menu-item" href="/logout">
                    <i class="bi bi-box-arrow-left"></i><span>Keluar</span>
                </a>
            </div>

        </div>
    </div>
</div>
    
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>