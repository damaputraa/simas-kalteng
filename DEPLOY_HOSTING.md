# Panduan Online / Deploy ke Hosting — SIMAS Kalimantan Tengah

Aplikasi **SIMAS Kalimantan Tengah** sudah disiapkan agar siap langsung diunggah ke **Shared Hosting (cPanel, Hostinger, Niagahoster, Rumahweb, DirectAdmin)** maupun **VPS (Apache / LiteSpeed / Nginx)**.

---

## Ringkasan Kesiapan Produksi yang Sudah Diatur

- **Konfigurasi berbasis `.env`** (`application/config/env_loader.php` + `.env.example`): Cukup ubah 1 file `.env` di hosting tanpa mengutak-atik kode PHP.
- **Database khusus Hosting (`database-hosting.sql`)**: Tanpa `CREATE DATABASE` / `USE` sehingga aman dari `ERROR 1044 Access Denied` saat import di phpMyAdmin cPanel.
- **Mode Produksi & Proteksi Error**: `APP_ENV=production` menyembunyikan pesan error PHP/SQL dan menampilkan halaman error resmi SIMAS Kalteng (`404`, `error_general`, `error_db`).
- **Keamanan Hosting Lengkap**:
  - `.htaccess` memblokir akses web ke `.env`, `database*.sql`, `composer.*`, `application/`, `system/`, `vendor/`, dan dokumentasi `.md`.
  - `assets/uploads/.htaccess` mematikan eksekusi PHP/skrip di folder unggahan.
  - Tombol isi akun demo di halaman `/auth/login` **otomatis disembunyikan** (`APP_SHOW_DEMO_ACCOUNTS=false`).
  - Redirect otomatis **Force HTTPS** (`APP_FORCE_HTTPS=true`) + HSTS + Secure Cookie saat SSL aktif.
  - `vendor/` sudah dioptimasi (`--no-dev --optimize-autoloader`), hanya menyertakan dependensi produksi Dompdf (bebas PHPUnit/dev packages).
- **Dashboard Diagnostik Kesiapan Hosting**: Login sebagai Super Admin lalu buka **Audit Log & Kesiapan Produksi (`/admin/audit`)** untuk memeriksa 7 indikator kesiapan server secara langsung.

---

## Langkah Deploy di Shared Hosting (cPanel / Hostinger / Niagahoster)

### 1. Siapkan File & Upload ke `public_html`
1. Pastikan versi PHP di panel hosting (**Select PHP Version / MultiPHP Manager**) disetel ke **PHP 7.4** atau **PHP 8.0 / 8.1** (disarankan **PHP 7.4 atau 8.0** untuk kompatibilitas terbaik CodeIgniter 3 + Dompdf) dengan ekstensi aktif:
   - `mysqli`, `gd`, `mbstring`, `zip`, `fileinfo`, `xml`, `json`, `openssl`, `intl`
2. Kompres isi folder `simas-kalteng` menjadi file `.zip` (sertakan `.htaccess`, `.env.example`, `index.php`, `robots.txt`, `application/`, `assets/`, `system/`, `vendor/`).
   - *Catatan*: Jangan ikut mengunggah file `.env` lokal atau `database.sql` ke publik — cukup unggah `.env.example` lalu buat `.env` di server.
3. Unggah file `.zip` ke folder **`public_html/`** (atau folder addon domain Anda) melalui **File Manager**, lalu klik **Extract**.

### 2. Buat Database & Import `database-hosting.sql`
1. Di cPanel, buka menu **MySQL Databases**:
   - Buat database baru (mis. `u123456_simas`).
   - Buat user MySQL baru dengan password kuat, lalu klik **Add User to Database** dan centang **ALL PRIVILEGES**.
2. Buka **phpMyAdmin**, klik nama database yang baru dibuat di sisi kiri, lalu buka tab **Import**.
3. Pilih file **`database-hosting.sql`** (BUKAN `database.sql`), lalu klik **Go / Import**.

### 3. Buat & Atur File `.env`
1. Di File Manager (`public_html/`), aktifkan **Settings -> Show Hidden Files (dotfiles)**.
2. Salin `.env.example` menjadi **`.env`**, lalu klik **Edit** dan isi sesuai hosting Anda:
   ```dotenv
   APP_ENV=production
   APP_BASE_URL=https://domainanda.or.id/
   APP_FORCE_HTTPS=true
   APP_ENCRYPTION_KEY=isi_64_karakter_acak_unik_di_sini
   APP_SHOW_DEMO_ACCOUNTS=false

   DB_HOST=localhost
   DB_PORT=3306
   DB_USER=u123456_simasuser
   DB_PASS=PasswordDatabaseKuatAnda
   DB_NAME=u123456_simas

   # Ubah ke true HANYA jika domain memakai Cloudflare / SSL Proxy
   TRUST_PROXY_HEADERS=false
   PROXY_IPS=
   ```
   > **Tips buat `APP_ENCRYPTION_KEY` unik**: jalankan `php -r "echo bin2hex(random_bytes(32));"` di terminal atau buat string acak 64 karakter hex.

### 4. Pastikan Izin Folder (*Permissions*)
Pastikan folder berikut memiliki izin **`0755`** (atau `0775` jika server memakai user terpisah):
- `application/cache/`
- `application/cache/sessions/`
- `application/logs/`
- `assets/uploads/rumah_ibadah/`
- `assets/uploads/berita/`

### 5. Aktifkan SSL (HTTPS)
1. Aktifkan **AutoSSL / Let's Encrypt** di cPanel / panel hosting.
2. Pastikan `APP_FORCE_HTTPS=true` dan `APP_BASE_URL=https://domainanda.or.id/` di `.env`.
3. Jika web diletakkan di **subfolder** (mis. `https://domainanda.or.id/simas/`), buka `.htaccess` dan hapus tanda `#` pada baris `# RewriteBase /simas/` lalu sesuaikan nama subfoldernya.

### 6. Checklist Wajib Sesaat Setelah Online
1. Buka `https://domainanda.or.id/` dan pastikan Beranda, Peta Sebaran, Statistik, dan Cetak Profil PDF berjalan lancar.
2. Pastikan URL sensitif berikut mengembalikan **403 Forbidden**:
   - `https://domainanda.or.id/.env`
   - `https://domainanda.or.id/application/config/database.php`
   - `https://domainanda.or.id/composer.json`
3. Login ke `https://domainanda.or.id/auth/login` memakai akun awal `superadmin` / `SimasKalteng2026!`.
4. **SEGERA GANTI PASSWORD** seluruh akun demo (`superadmin`, `admin_palangkaraya`, `operator_jekanraya`, `operator_pahandut`, `admin_kapuas`, `operator_selat`) melalui menu **Keamanan Akun** & **Manajemen User** (atau nonaktifkan akun demo yang tidak dipakai).
5. Buka menu **Audit Log (`/admin/audit`)** dan pastikan seluruh 7 indikator **Status Sistem & Kesiapan Hosting** berwarna hijau.

---

## Catatan Tambahan untuk VPS (Nginx)

Jika memakai **Nginx** (karena Nginx tidak membaca `.htaccess`), gunakan konfigurasi `server` berikut:

```nginx
server {
    listen 80;
    server_name simas-kalteng.or.id www.simas-kalteng.or.id;
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl http2;
    server_name simas-kalteng.or.id www.simas-kalteng.or.id;
    root /var/www/simas-kalteng;
    index index.php;

    client_max_body_size 20M;

    # Blokir file & folder internal
    location ~ ^/(application|system|vendor|tests|tools|\.git) { deny all; return 403; }
    location ~* (^|/)\. { deny all; return 403; }
    location ~* \.(sql|md|rst|lock|json|log|ini|bak|sh|yml|yaml)$ { deny all; return 403; }
    location ~* ^/assets/uploads/.*\.php$ { deny all; return 403; }

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php7.4-fpm.sock;
        fastcgi_param HTTP_PROXY "";
    }
}
```
