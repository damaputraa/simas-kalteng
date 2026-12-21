# SIMAS Kalimantan Tengah
**Sistem Informasi Masjid & Mushalla Provinsi Kalimantan Tengah**

Aplikasi web full-stack berbasis **PHP CodeIgniter 3 + MySQL/MariaDB + Bootstrap 5** yang mengadopsi tampilan, tata letak, dan fungsionalitas portal **SIMAS Kemenag RI** (`https://simas.kemenag.go.id/`), difokuskan khusus untuk **Provinsi Kalimantan Tengah (Kode Wilayah 62)** hingga hierarki **14 Kabupaten/Kota -> Kecamatan -> Kelurahan/Desa**.

---

## Fitur Utama

### 1. Portal Publik (Selaras Tampilan & Fitur `simas.kemenag.go.id`)
- **Identitas Visual Resmi**: Desain modern terang-rapi selaras `simas.kemenag.go.id` dengan palet teal-emerald (`#003d36` / `#005f54` / `#00897B`) + emas hangat (`#E8A820` / `#C8941A`), responsif penuh di **Desktop, Tablet, dan Mobile** (termasuk mobile offcanvas drawer), dilengkapi **Logo Pemprov Kalteng** (`assets/img/logo-pemprov-kalteng.png`) dan **Logo DMI Kalteng** (`assets/img/logo-dmi-kalteng.png`) sejajar pada Header, Footer, Login Admin, dan Kop Cetak PDF.
- **Beranda**: Banner slider carousel, tombol layanan cepat (*Permohonan Bantuan, Cek Status Bantuan, Daftar Masjid/Mushalla, Cek Status Pendaftaran*), *Search Card* terpadu dengan **Dependent Dropdown** (`Tipe -> Tipologi -> Kab/Kota -> Kecamatan -> Kelurahan/Desa -> Kata Kunci/ID`), 4 kartu KPI statistik dengan animasi hitung, 4 kartu Ringkasan Data Kalteng (*Data Masjid, Data Mushalla, Cakupan Wilayah, Update Terbaru Real-time*), grafik batang **Chart.js** 14 Kabupaten/Kota, **Peta Sebaran Interaktif langsung di Beranda** lengkap dengan legenda warna per tipologi, CTA pendaftaran, serta berita **Info Terkini**.
- **Layanan Publik & Konten Baru**:
  - **Daftar Masjid/Mushalla Daring** (`/layanan/daftar`) & **Cek Status Pendaftaran** (`/layanan/cek-pendaftaran`) berbasis Kode Tiket (`SMS-XXXXXXXX`).
  - **Permohonan Bantuan** (`/layanan/bantuan`) dengan verifikasi Nomor ID SIMAS langsung & **Cek Status Bantuan** (`/layanan/cek-bantuan`).
  - **Info Terkini / Berita** (`/info-terkini`), **Unduh Data Terbuka Excel & CSV** (`/unduh-data`), **Galeri Foto dengan Lightbox** (`/galeri`), **FAQ Interaktif dengan Pencarian** (`/faq`), dan **Kontak Kami** (`/kontak`).
- **Direktori Profil, Peta Full-Screen & Statistik Drill-Down**: Mode Tabel Server-Side DataTables & Grid Kartu, Detail Profil bertab dengan bagikan WhatsApp/Link & **Cetak Profil PDF**, Peta Leaflet + MarkerCluster dengan warna pin per tipologi & filter Status Tanah, serta Statistik drill-down 14 Kab/Kota -> Kecamatan -> Kelurahan/Desa.

### 2. Keamanan yang Ditingkatkan (Security Hardening)
- **HTTP Security Headers**: `Content-Security-Policy (CSP)`, `X-Frame-Options: DENY`, `X-Content-Type-Options: nosniff`, `Referrer-Policy`, `Permissions-Policy`, `COOP`, dan `HSTS` saat HTTPS aktif.
- **Proteksi Autentikasi & Sesi**: Password `bcrypt` (`password_hash` + `password_needs_rehash`), kebijakan password kuat (min. 8 karakter huruf besar/kecil/angka), **Proteksi Brute-Force** (`login_attempts`: kunci otomatis 15 menit setelah 5 kali gagal), dummy timing verify, **Session User-Agent Binding**, regenerasi session ID, dan `cookie_httponly` + `SameSite=Lax`.
- **CSRF, Anti-Bot & Formula Injection Guard**: CSRF Protection CodeIgniter aktif di seluruh form & AJAX POST, honeypot + timestamp minimum + rate limit IP pada form publik, sanitasi formula injection (`=`, `+`, `-`, `@`) pada export Excel `.xlsx` dan `.csv`.
- **Unggahan Foto Aman (`Safe_upload`)**: Validasi MIME aktual via `finfo`, batas ukuran/dimensi, orientasi EXIF, lalu **re-encode penuh via GD** menjadi JPEG bersih + `.htaccess` khusus di `assets/uploads/` yang memblokir eksekusi skrip.
- **Audit Log Keamanan**: Pencatatan lengkap login, percobaan gagal/lockout, perubahan data, verifikasi, dan manajemen user (dapat dipantau Super Admin di `/admin/audit`).

### 2. Panel Admin Berjenjang (Multi-Role RBAC + Wilayah Terkunci)
Keamanan menggunakan `password_hash` (`bcrypt`), **CSRF Protection** CodeIgniter aktif, regenerasi sesi saat login, dan penyaringan query otomatis berdasarkan wilayah akun:
1. **Super Admin (Kanwil Kemenag Kalteng)**: Akses penuh seluruh 14 Kabupaten/Kota, verifikasi data, kelola Master Data (Wilayah Kab/Kota/Kecamatan/Kelurahan, Tipologi, Fasilitas, Status Tanah), Manajemen User, serta Export Laporan **Excel (`.xlsx`)** & **PDF**.
2. **Admin Kab/Kota (Kankemenag Kab/Kota)**: Ruang lingkup otomatis terkunci di 1 Kabupaten/Kota (misal Admin Kota Palangka Raya hanya dapat mengakses 5 kecamatan Kota Palangka Raya), memverifikasi (Approve/Reject dengan catatan + `log_verifikasi`), serta export laporan tingkat Kab/Kota.
3. **Operator Kecamatan / KUA**: Ruang lingkup otomatis terkunci di 1 Kecamatan (misal Operator KUA Jekan Raya hanya mengelola data di Jekan Raya), input/edit data Masjid & Mushalla (otomatis berstatus **Menunggu Verifikasi** sebelum tayang ke publik), **upload multi-foto**, dan **picker koordinat peta Leaflet**.

---

## Struktur Folder Utama

```text
simas-kalteng/
├── .htaccess
├── composer.json
├── database.sql                      # Skema 13 tabel relasional + seeder 14 Kab/Kota Kalteng & 30 data rumah ibadah
├── index.php
├── README.md
├── assets/
│   ├── css/simas.css
│   ├── js/simas.js
│   ├── img/
│   │   ├── logo-pemprov-kalteng.png  # Logo Pemprov Kalteng (dapat diganti file PNG resmi Anda)
│   │   ├── logo-dmi-kalteng.png      # Logo DMI Kalteng (dapat diganti file PNG resmi Anda)
│   │   └── no-photo-mosque.svg
│   └── uploads/
│       └── rumah_ibadah/             # Foto Masjid & Mushalla hasil unggahan & data awal
├── application/
│   ├── config/                       # autoload.php, config.php (CSRF aktif), database.php, routes.php
│   ├── controllers/
│   │   ├── Api.php                   # JSON dependent dropdown, DataTables publik, markers peta, drill-down
│   │   ├── Auth.php                  # Login & Logout aman (bcrypt + CSRF)
│   │   ├── Beranda.php
│   │   ├── Peta.php
│   │   ├── Profil.php
│   │   ├── Statistik.php
│   │   ├── Tentang.php
│   │   └── admin/                    # Dashboard, Rumah_ibadah, Verifikasi, Master, Users, Laporan
│   ├── core/MY_Controller.php        # Public_Controller & Admin_Controller (RBAC & scope guard)
│   ├── helpers/simas_helper.php
│   ├── libraries/
│   │   ├── Pdf_generator.php         # Dompdf PDF engine + print fallback
│   │   └── Xlsx_exporter.php         # Native Office Open XML (.xlsx) exporter (ZipArchive)
│   ├── models/                       # Wilayah_model, Master_model, User_model, Rumah_ibadah_model
│   └── views/
│       ├── layouts/                  # public_header/footer & admin_header/footer
│       ├── public/                   # beranda, profil_list, profil_detail, peta, statistik*, tentang, cek_id
│       ├── auth/login.php
│       ├── admin/                    # dashboard, rumah_ibadah/*, verifikasi/*, master/*, users/*, laporan/*
│       └── pdf/                      # profil_rumah_ibadah.php & laporan_rekap.php (Kop 2 Logo)
├── system/                           # CodeIgniter 3 core
└── vendor/                           # Dompdf (Composer)
```

---

## Panduan Instalasi Singkat (Laragon / XAMPP / Apache)

### Prasyarat
- **PHP 7.2+** (ekstensi aktif: `mysqli`, `gd`, `mbstring`, `zip`, `xml`, `json`)
- **MySQL 5.7+ / MariaDB 10.2+**
- **Apache** dengan `mod_rewrite` aktif (standar di Laragon & XAMPP)

### Langkah Instalasi
1. **Pastikan folder proyek** berada di `C:\laragon\www\simas-kalteng` (atau `htdocs/simas-kalteng`).
2. **Import Database**:
   - Buka **HeidiSQL** / **phpMyAdmin** / MySQL CLI, lalu import file `database.sql` (file ini otomatis membuat database `simas_kalteng`, seluruh tabel berelasi foreign key, 14 Kabupaten/Kota, 34 Kecamatan termasuk 5 Kecamatan lengkap Kota Palangka Raya, 72 Kelurahan/Desa, 6 akun demo, dan 30 contoh Masjid/Mushalla lengkap dengan koordinat):
     ```bash
     mysql -u root < database.sql
     ```
3. **Konfigurasi Database**:
   - Buka `application/config/database.php` dan sesuaikan `hostname`, `username`, `password`, dan `database` (default Laragon: `localhost`, `root`, password kosong, database `simas_kalteng`).
4. **Dependensi PDF (Opsional bila belum ada folder `vendor/`)**:
   - Folder `vendor/` (berisi `dompdf/dompdf`) sudah terpasang. Jika memindahkan proyek tanpa `vendor/`, jalankan:
     ```bash
     composer install
     ```
5. **Penggantian Logo Resmi (Opsional)**:
   - Untuk mengganti logo dengan file vector/PNG resmi instansi Anda, cukup timpa kedua file berikut dengan ukuran proporsional (disarankan PNG transparan 320x320 px):
     - `assets/img/logo-pemprov-kalteng.png`
     - `assets/img/logo-dmi-kalteng.png`
6. **Jalankan Aplikasi**:
   - Start Apache & MySQL di Laragon, lalu buka di browser:
     - `http://simas-kalteng.test/` atau `http://localhost/simas-kalteng/`

---

## Akun Demo Panel Admin (Multi-Role RBAC)

Seluruh akun demo menggunakan password standar: **`SimasKalteng2026!`**

| Role | Username | Email | Lingkup Wilayah Terkunci |
| :--- | :--- | :--- | :--- |
| **Super Admin (Kanwil Kemenag)** | `superadmin` | `superadmin@simas-kalteng.go.id` | Seluruh Kalimantan Tengah (14 Kab/Kota) |
| **Admin Kab/Kota** | `admin_palangkaraya` | `admin.pky@simas-kalteng.go.id` | Kota Palangka Raya (5 Kecamatan) |
| **Admin Kab/Kota** | `admin_kapuas` | `admin.kapuas@simas-kalteng.go.id` | Kabupaten Kapuas |
| **Operator KUA Kecamatan** | `operator_jekanraya` | `kua.jekanraya@simas-kalteng.go.id` | Kec. Jekan Raya, Kota Palangka Raya |
| **Operator KUA Kecamatan** | `operator_pahandut` | `kua.pahandut@simas-kalteng.go.id` | Kec. Pahandut, Kota Palangka Raya |
| **Operator KUA Kecamatan** | `operator_selat` | `kua.selat@simas-kalteng.go.id` | Kec. Selat, Kabupaten Kapuas |

> **Catatan Pengujian Alur Verifikasi**: Pada data awal sudah tersedia 2 pengajuan berstatus **Menunggu Verifikasi** di Kecamatan Jekan Raya dan Kecamatan Pahandut. Anda dapat login sebagai `admin_palangkaraya` (atau `superadmin`) lalu buka menu **Verifikasi Data** untuk mencoba alur Approve / Reject dengan catatan.
