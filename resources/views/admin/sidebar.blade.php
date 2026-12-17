
<aside class="sidebar-admin">

    <!-- Logo Eventra -->
    <div class="logo-admin">
        <a href="{{ url('/admin/dashboard') }}">
            <h1>eventra<span>.</span></h1>
        </a>
        <p>ADMIN PANEL</p>
    </div>

    <!-- Menu Sidebar -->
    <nav class="menu-admin">

        <div class="judul-menu">
            MENU UTAMA
        </div>

        <!-- Dashboard -->
        <a href="{{ url('/admin/dashboard') }}"
            class="item-menu {{ request()->is('admin/dashboard') ? 'aktif' : '' }}"
            title="Dashboard">

            <i class="bi bi-grid"></i>
            <span>Dashboard</span>

        </a>

        <div class="judul-menu">
            MANAJEMEN
        </div>

        <!-- Atur Rekomendasi -->
        <a href="{{ url('/admin/rekomendasi') }}"
            class="item-menu {{ request()->is('admin/rekomendasi*') ? 'aktif' : '' }}"
            title="Atur Rekomendasi">

            <i class="bi bi-star"></i>
            <span>Atur Rekomendasi</span>

        </a>

        <!-- Kelola Berita -->
        <a href="{{ url('/admin/berita') }}"
            class="item-menu {{ request()->is('admin/berita*') ? 'aktif' : '' }}"
            title="Kelola Berita">

            <i class="bi bi-newspaper"></i>
            <span>Kelola Berita</span>

        </a>

        <!-- Control Event -->
        <a href="{{ url('/admin/control-event') }}"
            class="item-menu {{ request()->is('admin/control-event*') ? 'aktif' : '' }}"
            title="Control Event">

            <i class="bi bi-calendar-check"></i>
            <span>Control Event</span>

        </a>

    </nav>

    <!-- Bagian Bawah Sidebar -->
    <div class="bagian-bawah-sidebar">

        <!-- Informasi Admin -->
        <div class="informasi-admin">

            <div class="foto-admin">
                <i class="bi bi-person-fill"></i>
            </div>

            <div class="identitas-admin">
                <h6>Administrator</h6>
                <p>Admin Eventra</p>
            </div>

        </div>

        <!-- Tombol Keluar -->
    <form action="/logout" method="POST">
    @csrf 

        <button type="submit"
            class="tombol-keluar"
            title="Keluar"
            aria-label="Keluar">

            <i class="bi bi-box-arrow-right"></i>
            <span>Keluar</span>

        </button>
    </form>

    </div>

</aside>
