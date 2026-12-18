<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>navbar</title>
    <link href="{{ asset('css/00-variables.css') }}" rel="stylesheet">
    <link href="{{ asset('css/01-navbar.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">

</head>
<body>
 @php
    $nama = $admin->nama ?? ($user->nama ?? 'Akun');
@endphp
    <nav class="navbar navbar-expand-lg navbar-custom">
  <div class="container py-2">
 
    <a class="navbar-brand d-flex align-items-center me-4" href="/dashboard" aria-label="Eventra - Beranda">
        <span class="eventra-wordmark">Eventra<span>.</span></span>
    </a>
 
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Menu">
      <span class="navbar-toggler-icon"></span>
    </button>
 
    <div class="collapse navbar-collapse" id="navMenu">
 
    <div class="dropdown">
    <li class="nav-item-dropdown">
    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
        <i class="bi bi-grid"></i> Kategori
    </a>
    <ul class="dropdown-menu p-3" style="width: 420px;">
        <div class="row g-2">
            
                <div class="col-2">
                <a class="dropdown-item text-center" href="/events">
                    All
                </a>
                </div>
                <div class="col-3">
                <a class="dropdown-item text-center" href="/events?kategori=Olahraga">
                    Olahraga
                </a>
                </div>
                <div class="col-3">
                <a class="dropdown-item text-center" href="/events?kategori=Teknologi">
                    Teknologi
                </a>
                </div>
                <div class="col-4">
                <a class="dropdown-item text-center" href="/events?kategori=Sains dan Math">
                    Sains dan Math
                </a>
                </div>
                <div class="col-3">
                <a class="dropdown-item text-center" href="/events?kategori=Agama">
                    Agama
                </a>
                </div>
                <div class="col-4">
                <a class="dropdown-item text-center" href="/events?kategori=Seni dan Kebudayaan">
                    Seni dan Kebudayaan
                </a>
                </div>
            </li>
    </ul>
</div>

        <form action="/events" method="GET" class="search-box d-flex align-items-center flex-grow-1 px-2 my-3 my-lg-0" role="search">

            <input class="form-control"
                type="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari event..."
                aria-label="Cari event">

            <button class="btn" type="submit" aria-label="Cari">
                <i class="bi bi-search fs-5"></i>
            </button>

        </form>
            
      <ul class="navbar-nav ms-lg-4">
        <li class="nav-item dropdown">
         <a class="btn btn-account dropdown-toggle d-inline-flex align-items-center gap-2" href="#"
            role="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-person-circle fs-5"></i> Akun
    </a>
     

    @if (session('user_id'))

    <div class="dropdown-menu dropdown-menu-end account-menu">

      <div class="account-header">
        <span class="account-avatar">{{ mb_strtoupper(mb_substr($nama, 0, 1)) }}</span>
        <div>
          <div class="account-name text-truncate">{{ $nama }}</div>
          <a class="account-sub" href="/profile">Lihat Profil</a>
        </div>
        </div>

    <a class="account-item" href="/event/{{session('user_id')}}">
        <i class="bi bi-calendar2-check"></i><span>Event Saya</span>
        <i class="bi bi-chevron-right chevron"></i>
    </a>

    <a class="account-item" href="/tiket_saya/{{session('user_id')}}">
        <i class="bi bi-ticket-perforated"></i><span>E-ticket</span>
        <i class="bi bi-chevron-right chevron"></i>
    </a>

    <a class="account-item" href="/logout">
        <i class="bi bi-box-arrow-left"></i><span>Keluar</span>
        <i class="bi bi-chevron-right chevron"></i>
    </a>

    @elseif (session('user_admin'))

    <div class="dropdown-menu dropdown-menu-end account-menu">

      <div class="account-header">
        <span class="account-avatar">{{ mb_strtoupper(mb_substr($nama, 0, 1)) }}</span>
        <div>
          <div class="account-name text-truncate">{{ $nama }}</div>
          <a class="account-sub" href="/profile">Lihat Profil</a>
        </div>
        </div>

        <a class="account-item" href="/riwayat_tiket">
        <i class="bi bi-ticket-perforated"></i><span>Riwayat Tiket</span>
        <i class="bi bi-chevron-right chevron"></i>
    </a>

    <a class="account-item" href="/riwayat_peserta">
        <i class="bi bi-ticket-perforated"></i><span>Riwayat Peserta</span>
        <i class="bi bi-chevron-right chevron"></i>
    </a>

    <a class="account-item" href="/riwayat_pembayaran">
        <i class="bi bi-credit-card"></i><span>Riwayat Pembayaran</span>
        <i class="bi bi-chevron-right chevron"></i>
    </a>

    <a class="account-item" href="/logout">
        <i class="bi bi-box-arrow-left"></i><span>Keluar</span>
        <i class="bi bi-chevron-right chevron"></i>
    </a>

    @else

    <div class="dropdown-menu dropdown-menu-end account-menu">

      <div class="account-header">
        <span class="account-avatar">{{ mb_strtoupper(mb_substr($nama, 0, 1)) }}</span>
        <div>
          <div class="account-name text-truncate">{{ $nama }}</div>
          <a class="account-sub" href="/login">Lihat Profil</a>
        </div>
        </div>

    <a class="account-item" href="/login">
        <i class="bi bi-calendar2-check"></i><span>Event Saya</span>
        <i class="bi bi-chevron-right chevron"></i>
    </a>

    <a class="account-item" href="/login">
        <i class="bi bi-ticket-perforated"></i><span>E-ticket</span>
        <i class="bi bi-chevron-right chevron"></i>
    </a>

    <a class="account-item" href="/login">
        <i class="bi bi-box-arrow-in-right"></i><span>Login</span>
        <i class="bi bi-chevron-right chevron"></i>
    </a>

    @endif

     </div>
        </li>
      </ul>
 
    </div>
  </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>