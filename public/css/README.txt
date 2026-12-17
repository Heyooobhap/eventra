PEMISAHAN CSS EVENTRA

File dipisahkan berdasarkan fungsi/halaman dari CSS asli. Isi aturan CSS dipertahankan; pemisahan ini tidak mengubah desain.

Urutan pemanggilan yang disarankan:
1. 00-variables.css
2. 01-navbar.css (halaman yang memakai navbar)
3. 02-sidebar.css (halaman yang memakai sidebar)
4. File CSS halaman terkait saja:
   - 03-tiket-saya.css
   - 04-events.css (halaman daftar/temukan event dan event saya)
   - 05-dashboard.css
   - 06-auth-register-login.css
   - 07-dashboard-notifikasi-carousel.css (bagian notifikasi/banner dashboard)
   - 08-status-akun.css
   - 09-profile.css

Contoh pemanggilan di Blade:
<link rel="stylesheet" href="{{ asset('css/00-variables.css') }}">
<link rel="stylesheet" href="{{ asset('css/01-navbar.css') }}">
<link rel="stylesheet" href="{{ asset('css/02-sidebar.css') }}">
<link rel="stylesheet" href="{{ asset('css/04-events.css') }}">

Letakkan file CSS di folder public/css. Panggil hanya CSS halaman yang diperlukan.
Bootstrap tetap dipanggil sebelum CSS custom agar aturan custom dapat menimpa Bootstrap.

Catatan:
- CSS asli mengandung selector yang sama pada halaman berbeda, misalnya .event-card. Karena itu dashboard.css dan events.css sebaiknya tidak dipanggil bersamaan pada halaman yang sama kecuali memang dibutuhkan.
- CSS yang disertakan di sini diambil dari file CSS yang diberikan; file Blade di ZIP tidak diubah.
