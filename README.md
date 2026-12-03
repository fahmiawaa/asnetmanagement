<p align="center">
  <img src="public/images/icons/asnet-mark.svg" alt="ASNet Management" width="240">
</p>

<h1 align="center">ASNet Management</h1>

<p align="center">
  <a href="https://github.com/fahmiawaa/asnetmanagement/actions/workflows/ci.yml"><img src="https://github.com/fahmiawaa/asnetmanagement/actions/workflows/ci.yml/badge.svg" alt="CI Status"></a>
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white" alt="PHP 8.3+">
  <img src="https://img.shields.io/badge/Tailwind_CSS-3-06B6D4?logo=tailwindcss&logoColor=white" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/Tests-233_passed-brightgreen" alt="Tests">
  <img src="https://img.shields.io/badge/License-MIT-green" alt="License MIT">
</p>

<p align="center">
  Aplikasi manajemen jaringan RT/RW Net (Billing + ACS Server) yang mencakup sistem tagihan pelanggan, manajemen paket internet, akun PPPoE, perangkat ONT/MikroTik, topologi jaringan, isolasi pelanggan, dan laporan operasional. Dibangun dengan <strong>Laravel 13</strong>, PHP 8.3+, Blade + Tailwind CSS, dan Alpine.js.
</p>

## Langsung ke

- [Tentang ASNet Management](#tentang-asnet-management)
- [Demo Aplikasi](#demo-aplikasi)
- [Fitur Utama](#fitur-utama)
- [Teknologi yang Digunakan](#teknologi-yang-digunakan)
- [Persyaratan Sistem](#persyaratan-sistem)
- [Instalasi & Setup Awal](#instalasi--setup-awal)
- [Variabel Lingkungan (.env)](#variabel-lingkungan-env)
- [Peran & Akses Pengguna](#peran--akses-pengguna)
- [Cara Penggunaan](#cara-penggunaan)
  - [Untuk Pelanggan (Portal)](#untuk-pelanggan-portal)
  - [Untuk Staff/Admin (NOC)](#untuk-staff-admin-noc)
- [Manajemen Topologi Jaringan](#manajemen-topologi-jaringan)
- [Perintah Artisan & Jadwal](#perintah-artisan--jadwal)
- [Testing](#testing)
- [Keamanan](#keamanan)
- [Kontribusi](#kontribusi)
- [Lisensi](#lisensi)
- [Dukungan](#dukungan)

## Tentang ASNet Management

ASNet Management adalah konsol operasi bagi penyedia layanan internet kecil menengah (ISP RT/RW). Sistem ini menggabungkan dua domain dalam satu antarmuka:

1. **Billing** — pelanggan, paket internet, invoice, pembayaran (QRIS / transfer bank / e-wallet), isolasi & pemulihan layanan.
2. **ACS / Topologi** — manajemen perangkat ONT melalui GenieACS, MikroTik, peta topologi jaringan PON, dan pemantauan operasional.

Antarmuka dirancang sebagai **NOC command surface**: sidebar perintah (Obsidian rail), dark telemetry hero, dan workspace terang. Semua angka data (IP, MAC, nomor invoice, tanggal, jumlah uang) menggunakan font monospace dengan angka tabular agar mudah dibaca.

Demo aplikasi hasil deploy Railway: [buka aplikasi](https://reliable-enjoyment-production-eb4182c2.up.railway.app/). Akun demo tersedia di bagian [Demo Aplikasi](#demo-aplikasi).

## Demo Aplikasi

Link demo aplikasi (hasil deploy Railway), tinggal klik untuk membuka aplikasi:

[https://reliable-enjoyment-production-eb4182c2.up.railway.app/](https://reliable-enjoyment-production-eb4182c2.up.railway.app/)

Akun demo untuk masuk, sesuai peran:

| Peran | Username | Password |
|-------|----------|----------|
| `owner` | `owner@asnet.com` | `adminasnet123` |
| `admin` | `admin@asnet.com` | `adminasnet123` |
| `teknisi` | `teknisi@asnet.com` | `teknisiasnet123` |

Catatan: akun `pelanggan` hanya bisa dibuat setelah ada pelanggan yang terdaftar di sistem (data pelanggan), dan hanya bisa dibuat oleh `owner`.

## Fitur Utama

| Domain | Fitur |
|--------|-------|
| Pelanggan | CRUD data pelanggan, paket internet, kode pelanggan, alamat, status aktif/nonaktif/isolasi |
| Paket Internet | CRUD paket dengan kecepatan, harga, dan status |
| Invoice & Pembayaran | Buat invoice, catat pembayaran (bank transfer, e-wallet, QRIS), verifikasi/tolak pembayaran, nota pembayaran |
| Portal Pelanggan | Lihat tagihan sendiri, ajukan pembayaran, unggah bukti transfer, lihat riwayat |
| Isolasi | Isolasi & pulihkan layanan pelanggan (simulasi MikroTik), log isolasi dengan persetujuan owner |
| Perangkat | Kelola ONT dan MikroTik, sinkronisasi PPPoE, cek koneksi, sesi PPPoE aktif |
| GenieACS | Konfigurasi server GenieACS, sinkronisasi ONT, pemindaian gangguan optik |
| Topologi | Buat node dan kabel jaringan PON, peta interaktif (Leaflet), waypoint, panjang kabel otomatis |
| Laporan & Operasi | Laporan tagihan/pembayaran, export CSV, monitoring operasional, log audit |
| Keamanan | Autentikasi, verifikasi email, Konfirmasi Sandi, rate limiting, peran (RBAC), CSRF |

## Teknologi yang Digunakan

- **Backend:** Laravel 13, PHP 8.3+
- **Frontend:** Blade, Tailwind CSS (via Vite/PostCSS), Alpine.js
- **Database:** MySQL / PostgreSQL / SQLite (testing menggunakan SQLite in-memory)
- **Queue:** database / sync
- **Integrasi:** Evilfreelancer RouterOS API (MikroTik), GenieACS, Leaflet (peta), QRIS statis
- **Testing:** PHPUnit (233 tes)

## Persyaratan Sistem

- PHP >= 8.3
- Composer
- Node.js & npm (untuk aset frontend)
- Database (MySQL/PostgreSQL) atau SQLite untuk pengembangan
- Ekstensi PHP: `bcmath`, `ctype`, `fileinfo`, `json`, `mbstring`, `openssl`, `pdo`, `tokenizer`, `xml`

## Instalasi & Setup Awal

Clone repositori lalu jalankan perintah berikut:

```bash
# 1. Masuk ke folder proyek
cd asnetmanagement

# 2. Install dependensi PHP
composer install

# 3. Salin file 환경 dan buat kunci aplikasi
cp .env.example .env
php artisan key:generate

# 4. Install dan build dependensi frontend
npm install
npm run build

# 5. Jalankan migrasi dan seeder (jika ada)
php artisan migrate --seed

# 6. Jalankan server pengembangan
php artisan serve
```

Buka `http://localhost:8000` di browser.

### Buat akun owner pertama

Setelah migrasi, buat pengguna owner melalui tinker atau register melalui halaman login jika pendaftaran publik diaktifkan:

```bash
php artisan tinker
>>> \App\Models\User::factory()->create(['role' => 'owner', 'active' => true, 'email_verified_at' => now()]);
```

## Variabel Lingkungan (.env)

Salin `.env.example` ke `.env` dan sesuaikan nilai berikut:

| Variabel | Keterangan |
|----------|------------|
| `APP_NAME` | Nama aplikasi yang ditampilkan |
| `APP_URL` | URL publik aplikasi |
| `APP_LOCALE` | Bahasa antarmuka (`id` untuk Indonesia) |
| `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Konfigurasi database |
| `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, ... | Konfigurasi email untuk notifikasi & verifikasi |
| `QUEUE_CONNECTION` | Driver antrian (`database`, `sync`, dll.) |
| `FILESYSTEM_DISK` | Disk penyimpanan berkas (`local`, `public`, `s3`) |
| `QRIS_ENABLED`, `QRIS_STATIC_IMAGE_PATH`, `QRIS_MERCHANT_NAME`, `QRIS_EXPIRATION_HOURS` | Konfigurasi pembayaran QRIS |
| `MIKROTIK_WEBHOOK_TOKEN`, `MIKROTIK_WEBHOOK_ALLOWED_IPS` | Token dan IP yang diizinkan webhook MikroTik |
| `MIKROTIK_ALLOW_REAL_ACTIONS` | Izinkan aksi nyata ke MikroTik (`false` untuk simulasi) |
| `OPERATIONS_HEALTH_TOKEN` | Token untuk endpoint pemantauan kesehatan `/health` |
| `GENIEACS_*` | Konfigurasi server GenieACS |
| `OFFSITE_*`, `BACKUP_ENCRYPTION_KEY` | Cadangan offsite & enkripsi |

Jangan pernah mengunggah file `.env` yang berisi nilai sebenarnya ke repositori publik.

## Peran & Akses Pengguna

| Peran | Akses |
|-------|-------|
| `owner` | Akses penuh termasuk manajemen pengguna, GenieACS, dan pengaturan sistem |
| `admin` | Manajemen billing, pelanggan, invoice, pembayaran, dan laporan |
| `teknisi` | Manajemen perangkat, topologi, isolasi, dan sinkronisasi jaringan |
| `pelanggan` | Akses portal sendiri: lihat tagihan dan ajukan pembayaran |

Pengguna yang belum mengaktifkan email atau yang dinonaktifkan tidak dapat mengakses halaman yang membutuhkan verifikasi.

## Cara Penggunaan

### Untuk Pelanggan (Portal)

Portal pelanggan tersedia di jalur `/customer/*` dan membutuhkan peran `pelanggan`.

1. Masuk dengan akun pelanggan.
2. Buka **Tagihan Saya** untuk melihat invoice yang belum dibayar atau jatuh tempo.
3. Pilih invoice lalu klik **Ajukan Pembayaran**.
4. Pilih metode pembayaran (transfer bank, e-wallet, atau QRIS).
5. Jika memilih QRIS, tunjukkan kode QRIS dan unggah bukti transfer jika diperlukan.
6. Tunggu verifikasi oleh admin/owner. Status akan berubah menjadi **terverifikasi** dan invoice ditandai lunas.

### Untuk Staff/Admin (NOC)

1. Masuk sebagai `owner`, `admin`, atau `teknisi`. Menu yang tampil menyesuaikan peran Anda (lihat **Peran & Akses Pengguna**).
2. Dashboard menampilkan ringkasan pendapatan, pelanggan aktif, invoice tertunggakkan, dan pembayaran terverifikasi.
3. `owner` & `admin` mengelola pelanggan di menu **Pelanggan**; hanya `owner` yang mengatur **Paket Internet**.
4. `owner` & `admin` membuat invoice baru di menu **Tagihan**, memverifikasi atau menolak pembayaran di menu **Pembayaran**, serta melihat **Laporan**.
5. `owner` & `teknisi` mengelola perangkat ONT/MikroTik dan melihat peta topologi di menu **Topologi PON**; hanya `owner` yang mengonfigurasi **GenieACS**.
6. `owner` & `teknisi` mengelola isolasi; persetujuan isolasi dilakukan `owner`.

## Manajemen Topologi Jaringan

Halaman topologi memungkinkan Anda:

- Menambah node jaringan (server, MikroTik, OLT, PON port, ODC, ODP, ONT) dengan tipe parent yang valid.
- Menghubungkan node dengan kabel dan menambahkan waypoint di peta.
- Panjang kabel dihitung otomatis dari koordinat peta.
- Melihat detail node, port, dan ringkasan ONT di bawahnya.
- Mengedit node dan kabel jika memiliki izin `manage`.

Aturan hierarki parent (contoh): `mikrotik` ← `server`; `olt` ← `server`/`mikrotik`; `pon_port` ← `olt`; `odc` ← `pon_port`; `odp` ← `odc`/`odp`; `ont` ← `odp`. Server adalah akar dan tidak boleh memiliki parent.

## Perintah Artisan & Jadwal

Berikut beberapa perintah yang tersedia:

```bash
# Jadwal billing (terjadwal otomatis via scheduler)
php artisan schedule:run

# Generate invoice bulanan
php artisan invoices:generate-monthly

# Tandai invoice yang jatuh tempo sebagai tertunggakkan
php artisan invoices:mark-overdue

# Sinkronisasi PPPoE dari semua MikroTik
php artisan mikrotik:sync-all-pppoe

# Konfigurasi server GenieACS
php artisan genieacs:configure {nama} {baseUrl} {--username=}

# Pemantauan kesehatan operasional
php artisan asnet:health-check

# Cadangan database
php artisan asnet:backup
```

Jadwal utama sudah diatur di `routes/console.php`.

## Testing

Proyek menggunakan PHPUnit dengan 233 tes yang mencakup autentikasi, peran, validasi, pembayaran, invoice, topologi, isolasi, dan layanan terkait.

```bash
# Jalankan semua tes
php artisan test

# Jalankan tes tertentu
php artisan test tests/Feature/Http/Controllers/NetworkTopologyControllerTest.php
```

Sebelum mengajukan perubahan, pastikan semua tes lulus dan kode diformat:

```bash
vendor/bin/pint --dirty --format agent
```

## File yang Tidak Dikomit (`.gitignore`)

Berikut file dan direktori yang **tidak** masuk ke version control (sudah difilter oleh `.gitignore`):

| Path | Alasan dikecualikan |
|------|---------------------|
| `.env` | Berisi kredensial dan kunci sebenarnya; gunakan `.env.example` sebagai templat |
| `.env.*` | File lingkungan lokal/produksi yang tidak di-track |
| `node_modules/` | Dependensi frontend yang dihasilkan `npm install` |
| `vendor/` | Dependensi PHP yang dihasilkan `composer install` |
| `public/build/` | Aset frontend yang dikompilasi Vite (`npm run build`) |
| `storage/framework/views/` | Cache tampilan Blade yang dihasilkan runtime |
| `storage/framework/testing/disks/` | Disk pengujian ujian sementara |
| `storage/*.key` | Kunci enkripsi cadangan |
| `vendor/bin/pint`, `phpunit.xml` hasil cache | Cache alat pembangun yang tidak di-track |

Jangan pernah mengunggah `.env` yang berisi nilai sebenarnya ke repositori publik.

## Keamanan

- Semua form yang mengubah data dilindungi CSRF (`@csrf`).
- Endpoint sensitif memiliki rate limiting.
- Webhook MikroTik memerlukan token dan IP yang diizinkan.
- Sandi selalu di-hash; sandi tidak pernah muncul dalam respons atau log.
- Jangan menyimpan kredensial atau token sebenarnya dalam komitmen.

Jika menemukan kerentanan keamanan, laporkan secara pribadi kepada pemilik repositori, jangan buat issue publik.

## Kontribusi

1. Fork repositori ini.
2. Buat branch fitur: `git checkout -b fitur/nama-fitur`.
3. Buat komit perubahan yang relevan.
4. Push branch: `git push origin fitur/nama-fitur`.
5. Buat Pull Request ke branch `main`.

Pastikan semua tes lulus dan kode melalui Pint sebelum mengajukan PR.

## Lisensi

Berlisensi di bawah [MIT License](LICENSE).

## Dukungan

Jika mengalami kesulitan dalam pemasangan atau penggunaan, buat issue di repositori ini atau hubungi pemilik proyek melalui GitHub.

---

Dibangun dengan ❤️ untuk komunitas penyedia layanan internet RT/RW.
