# Panduan Deploy ke Hosting (Hostinger / cPanel) — PW DMI Prov Kalteng

Aplikasi **PW DMI Prov Kalteng** sudah disiapkan agar dapat langsung dijalankan di **Laragon lokal** maupun di **Hostinger** tanpa perlu mengubah kode PHP.

## 1. Upload File ke `public_html`
1. Kompres seluruh isi folder proyek (termasuk `.env`, `.htaccess`, `application/`, `assets/`, `system/`, `vendor/`, `index.php`) kecuali folder `.git` jika ada.
2. Unggah dan ekstrak ke `public_html/` (atau folder subdomain) di File Manager Hostinger.
3. Pastikan file tersembunyi `.htaccess` dan `.env` ikut ter-upload.

## 2. Import Database ke Hostinger (`u816241694_dmi`)
1. Buka **hPanel Hostinger → Databases → phpMyAdmin** untuk database `u816241694_dmi`.
2. Klik tab **Import**, lalu pilih file **`database-hosting.sql`** (sudah disiapkan khusus tanpa perintah `CREATE DATABASE` / `USE` agar lolos tanpa error 1044).
3. Klik **Go / Import** dan pastikan semua 25 tabel berhasil dibuat.

## 3. Verifikasi `.env` di Hosting
File `.env` sudah memuat kredensial Hostinger Anda:
```ini
APP_ENV=production
APP_BASE_URL=https://dmikalteng.com/
APP_FORCE_HTTPS=true
APP_SHOW_DEMO_ACCOUNTS=false

DB_HOST=localhost
DB_PORT=3306
DB_USER=u816241694_dmi
DB_PASS="vW21j;TzCCP;"
DB_NAME=u816241694_dmi
```
- Ubah `APP_BASE_URL` sesuai domain asli Anda (atau biarkan kosong agar deteksi otomatis).
- Jika domain sudah menggunakan SSL (HTTPS), set `APP_FORCE_HTTPS=true`.
- Saat dijalankan di hosting, aplikasi otomatis memakai `DB_*` (`u816241694_dmi`); saat di Laragon lokal, otomatis memakai `LOCAL_DB_*` (`dmi_kalteng`).

## 4. Pastikan Permission Folder Tulis (CHMOD `755`)
Pastikan folder berikut writable (`755`):
- `application/cache/sessions`
- `application/logs`
- `assets/uploads/rumah_ibadah`
- `assets/uploads/berita`
- `assets/uploads/sdm`
- `assets/uploads/berkas` (terproteksi `.htaccess` `Require all denied` — berkas hanya bisa diunduh lewat endpoint RBAC!)
- `assets/uploads/pengumuman`
- `assets/uploads/kas`
- `assets/uploads/program`

## 5. Checklist Keamanan Setelah Online
1. Login sebagai `superadmin` lalu buka menu **Audit Log** untuk memeriksa seluruh indikator **Kesiapan Hosting**.
2. Segera ubah password akun default (`DmiKalteng2026!`) melalui menu **Keamanan Akun** dan **Manajemen User**.
3. Pastikan akses langsung ke `https://domain-anda/.env` dan `https://domain-anda/assets/uploads/berkas/` mengembalikan **403 Forbidden**.
