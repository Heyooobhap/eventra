@once
    <link rel="stylesheet" href="{{ asset('css/17-footer.css') }}?v={{ filemtime(public_path('css/17-footer.css')) }}">
@endonce

<footer class="ventra-footer">
    <div class="container">
        <div class="footer-grid">
            <section class="footer-intro">
                <a href="/dashboard" class="footer-wordmark">Eventra<span>.</span></a>
                <p>Temukan berbagai event, kompetisi, dan pengalaman menarik dalam satu platform.</p>
                <div class="footer-socials" aria-label="Media sosial">
                    <span aria-hidden="true"><i class="bi bi-instagram"></i></span>
                    <span aria-hidden="true"><i class="bi bi-facebook"></i></span>
                    <span aria-hidden="true"><i class="bi bi-youtube"></i></span>
                    <span aria-hidden="true"><i class="bi bi-envelope"></i></span>
                </div>
            </section>
            <section class="footer-column">
                <h2>Navigasi</h2>
                <ul>
                    <li><a href="/dashboard#top">Beranda</a></li>
                    <li><a href="/events">Jelajahi Event</a></li>
                    <li><a href="/dashboard#news">Berita</a></li>
                </ul>
            </section>
            <section class="footer-column">
                <h2>Informasi</h2>
                <ul>
                    <li>Tentang Kami</li>
                    <li>Syarat dan Ketentuan</li>
                    <li>Kebijakan Privasi</li>
                </ul>
            </section>
            <section class="footer-column footer-contact">
                <h2>Hubungi Kami</h2>
                <ul>
                    <li><i class="bi bi-instagram" aria-hidden="true"></i><a href="https://www.instagram.com/krisna_dias18?gwpx=MTR4dXlyZmMzOTRvMw==" target="_blank" rel="noopener noreferrer">Krisna</a></li>
                    <li><i class="bi bi-instagram" aria-hidden="true"></i><a href="https://www.instagram.com/skier_787?evlk=MWMwNjVuMGVpNDlsaA==" target="_blank" rel="noopener noreferrer">Rehuel</a></li>
                    <li><i class="bi bi-instagram" aria-hidden="true"></i><a href="https://www.instagram.com/user_hanca45?jplx=MTdkbmdpdXpraTZxOA%3D%3D&amp;utm_source=qr" target="_blank" rel="noopener noreferrer">Fadhil</a></li>
                    <li><i class="bi bi-instagram" aria-hidden="true"></i><a href="https://www.instagram.com/aan_anwarrm?evlk=ZnR1MzJtM3E4c3Mw" target="_blank" rel="noopener noreferrer">Anwar</a></li>
                </ul>
            </section>
        </div>
        <div class="footer-bottom">
            &copy; {{ date('Y') }} Eventra. All Rights Reserved.
        </div>
    </div>
</footer>