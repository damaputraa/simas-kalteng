# Portal Data & Manajemen Masjid — PW DMI Prov Kalteng

Portal resmi **Pimpinan Wilayah Dewan Masjid Indonesia Provinsi Kalimantan Tengah (PW DMI Prov Kalteng)** berbasis PHP (CodeIgniter 3) & MySQL/MariaDB untuk pendataan Masjid & Mushalla, manajemen SDM pengurus/kaum/marbot, buku kas digital, jadwal kegiatan/khutbah, katalog program YouTube PW DMI, pengumuman web, serta layanan pengajuan & pengiriman berkas secara daring di 14 Kabupaten/Kota Kalimantan Tengah.

## Identitas Sekretariat
- **Instansi**: PW DMI Prov Kalteng (Pimpinan Wilayah Dewan Masjid Indonesia Provinsi Kalimantan Tengah)
- **Alamat**: Jl. G. Obos (Kompleks Gedung MUI Prov. Kalteng), Palangka Raya, Kalimantan Tengah 73111
- **Telepon**: `0536 123456`
- **Email**: `kalteng@dmikalteng.com`

## Arsitektur Peran (3 Level RBAC Ketat)
1. **Super Admin (`super_admin` — PW DMI Prov Kalteng)**:
   - Akses penuh lintas 14 Kabupaten/Kota: CRUD Masjid/Mushalla & data sensitif, verifikasi final, kelola SDM + Export/Import, proses pengajuan/berkas/pencairan/LPJ, broadcast pengumuman, kelola Program YouTube PW DMI, Master Data, Info Terkini, FAQ, Pesan Kontak, Manajemen User, Laporan Lengkap Excel/PDF, dan Audit Log.
2. **Admin Kab/Kota (`admin_kabkota` — PD DMI Kab/Kota — Mode Terbatas)**:
   - Terkunci pada 1 Kabupaten/Kota.
   - Hanya melihat **dashboard & rekap statistik agregat** wilayahnya, ringkasan daftar masjid (read-only), rekap angka pengajuan agregat, **kirim pengumuman daerah ke Admin Masjid** di wilayahnya, dan **export rekap statistik ringkas**.
   - **Tidak memiliki akses** untuk mengubah/menghapus masjid maupun melihat/mengunduh PII & data sensitif (NIK pengurus, nomor rekening, scan SK/sertifikat, lampiran RAB rinci).
3. **Admin Masjid (`admin_masjid` — DKM / Takmir)**:
   - Terisolasi ketat pada 1 Masjid/Mushalla miliknya sendiri (`rumah_ibadah_id`).
   - Kelola profil publik & data sensitif masjid (`masjid_sensitif`), multi-foto, **Data SDM & Pengurus / Kaum / Marbot** (lengkap dengan foto + Export/Import/Template Excel & CSV), **Buku Kas Digital**, **Jadwal Kegiatan & Khutbah**, **Pengajuan + Kirim Berkas + Unggah LPJ**, dan menerima **Pengumuman Web**.

## Konfigurasi Dual-Mode Lokal & Hosting (`.env`)
File `.env` (tanpa `.env.example`) sudah dikonfigurasi agar aplikasi dapat berjalan otomatis di **Laragon lokal** maupun di **Hostinger**:
- Saat diakses via `localhost` / `127.0.0.1` / `*.test` / CLI: menggunakan `LOCAL_DB_*` (database lokal `dmi_kalteng`, user `root`).
- Saat diakses via domain hosting live: otomatis menggunakan kredensial Hostinger (`DB_HOST=localhost`, `DB_PORT=3306`, `DB_USER=u816241694_dmi`, `DB_NAME=u816241694_dmi`).

## Instalasi Lokal (Laragon)
1. Pastikan MySQL & Apache/Nginx Laragon aktif.
2. Import file `database.sql` ke MySQL (otomatis membuat database `dmi_kalteng` beserta 14 Kab/Kota, 30 contoh Masjid/Mushalla, 18 data SDM/marbot, transaksi kas, jadwal kegiatan, pengumuman, pengajuan, dan 4 program YouTube).
3. Buka di browser: `http://localhost/simas-kalteng/`.

## Akun Demo Awal (Password semua akun: `DmiKalteng2026!`)
| Peran | Username | Cakupan |
|---|---|---|
| Super Admin PW DMI Prov Kalteng | `superadmin` | Seluruh 14 Kab/Kota |
| Admin PD DMI Kab/Kota (Terbatas) | `pd_palangkaraya` | Kota Palangka Raya (Agregat) |
| Admin PD DMI Kab/Kota (Terbatas) | `pd_kapuas` | Kabupaten Kapuas (Agregat) |
| Admin Masjid (DKM/Takmir) | `dkm_darussalam` | Masjid Raya Darussalam Palangka Raya |
| Admin Masjid (DKM/Takmir) | `dkm_alfalah` | Masjid Besar Al-Falah Jekan Raya |
| Admin Masjid (DKM/Takmir) | `dkm_almukarram` | Masjid Agung Al-Mukarram Kapuas |

> **Penting sebelum go-live:** Ganti seluruh password akun demo pada menu **Keamanan Akun** setelah online di hosting, dan pastikan `APP_SHOW_DEMO_ACCOUNTS=false` serta `APP_FORCE_HTTPS=true` pada `.env`.

Lihat panduan lengkap deploy ke Hostinger di [DEPLOY_HOSTING.md](DEPLOY_HOSTING.md).
