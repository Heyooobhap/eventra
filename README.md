# EVENTRA

**Temukan event, ikuti kompetisi, dan raih prestasi.**

## Deskripsi Proyek

Eventra merupakan platform berbasis website yang menyediakan informasi event dan kompetisi serta mempermudah pengguna dalam mencari event, melakukan pendaftaran, pemesanan tiket, dan pembayaran secara online.

Nama Eventra berasal dari dua kata:

- **Event**: Acara atau kegiatan.
- **Era**: Menggambarkan perkembangan zaman.

Eventra hadir sebagai solusi digital untuk mempermudah masyarakat dalam menemukan event dan mengembangkan potensi melalui berbagai kompetisi.

## Identitas Visual

Eventra menggunakan kombinasi warna:

- Ungu: Kreativitas dan inovasi.
- Lavender: Kenyamanan dan kesan modern.
- Hitam: Ketegasan dan profesionalitas.
- Putih: Kesederhanaan dan kebersihan.

## Fitur Utama

### Fitur Pengguna

- Registrasi dan login akun.
- Pencarian event.
- Informasi dan detail event.
- Kategori dan tingkat event.
- Pendaftaran peserta.
- Pemesanan tiket.
- Pembayaran online melalui Midtrans.
- Pengiriman invoice melalui email.
- Riwayat transaksi.
- Informasi berita.
- Pengaturan akun.

### Fitur Admin

- Dashboard admin.
- Kelola event.
- Kelola berita.
- Rekomendasi event.
- Pengaturan akun.

## Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| HTML | Struktur halaman website |
| CSS | Desain tampilan website |
| Bootstrap 5 | Framework frontend |
| Bootstrap Icons | Ikon website |
| PHP | Bahasa pemrograman backend |
| Laravel 12 | Framework pengembangan website |
| MySQL | Database |
| Midtrans | Payment gateway |
| SMTP Gmail | Pengiriman invoice melalui email |
| GitHub | Version control dan repository |
| cPanel | Pengelolaan hosting website |

## Cara Menjalankan Website (Setup)

### 1. Persyaratan Sistem

Pastikan perangkat sudah memiliki:

- PHP 8.2 atau versi yang kompatibel.
- Composer.
- MySQL.
- XAMPP.
- Git.
- Visual Studio Code.

### 2. Clone Repository

```bash
git clone https://github.com/Heyooobhap/eventra.git
cd eventra
```

### 3. Install Dependency

```bash
composer install
```

### 4. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Untuk Windows:

```bash
copy .env.example .env
```

Kemudian jalankan:

```bash
php artisan key:generate
```

### 5. Konfigurasi Database

Aktifkan MySQL melalui XAMPP.

Buka phpMyAdmin dan buat database dengan nama:

```text
projek_pbp
```

Sesuaikan konfigurasi database pada file `.env`.

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=projek_pbp
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Migrasi Database

Jalankan perintah berikut:

```bash
php artisan migrate
```

Jika menggunakan database SQL yang disediakan, import database tersebut melalui phpMyAdmin sesuai kebutuhan.

### 7. Konfigurasi Storage

```bash
php artisan storage:link
```

### 8. Konfigurasi Pembayaran dan Email

Sesuaikan konfigurasi Midtrans Sandbox dan SMTP Gmail pada file `.env` menggunakan kredensial masing-masing.

Jangan membagikan password, Server Key, atau kredensial rahasia melalui repository GitHub.

### 9. Menjalankan Website

```bash
php artisan serve
```

Buka alamat berikut melalui browser:

http://127.0.0.1:8000

## Screenshot Tampilan Website

### 1. Halaman Beranda

Halaman utama yang menampilkan informasi event, kategori event, rekomendasi, dan informasi terbaru.

![Halaman Beranda](screenshots/beranda.png)

### 2. Halaman Detail Event

Menampilkan informasi lengkap mengenai event, jadwal, kategori, dan harga.

![Detail Event](screenshots/detail-event.png)

### 3. Halaman Pendaftaran

Digunakan untuk melakukan pendaftaran peserta pada event yang dipilih.

![Pendaftaran](screenshots/pendaftaran.png)

### 4. Halaman Pembayaran

Digunakan untuk melakukan pembayaran secara online melalui Midtrans.

![Pembayaran](screenshots/pembayaran.png)

### 5. Dashboard Admin

Menampilkan informasi dan ringkasan pengelolaan website Eventra.

![Dashboard Admin](screenshots/dashboard-admin.png)

### 6. Halaman Kelola Event

Digunakan oleh admin untuk mengelola informasi event yang tersedia pada website.

![Kelola Event](screenshots/kelola-event.png)

### 7. Halaman Kelola Berita

Digunakan oleh admin untuk menambah, mengubah, dan menghapus informasi berita.

![Kelola Berita](screenshots/kelola-berita.png)

## Website Eventra

Website dapat diakses melalui:

https://eventra.my.id

## Penutup

Eventra dikembangkan untuk memberikan kemudahan dalam menemukan event, mengikuti kompetisi, dan melakukan pendaftaran secara digital.

---

**EVENTRA**

*Temukan event, ikuti kompetisi, dan raih prestasi.*
