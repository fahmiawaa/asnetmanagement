# DESIGN.md — ASNET Billing WiFi & Manajemen Pelanggan

## 1. Karakter & Tujuan Desain
- **Konteks Penggunaan:** Sistem manajemen penagihan WiFi (ISP/RT-RW Net) yang digunakan oleh admin di kantor maupun teknisi/kolektor lewat HP di lapangan.
- **Gaya Visual:** Utilitarian Clean, Cepat Dipindai, dan Tegas. Fokus pada kejelasan status pembayaran, status jaringan pelanggan, serta kemudahan klik dengan satu tangan di layar ponsel.
- **Aturan Anti-Slop:** Hindari kartu statistik (*metric card*) berlebihan dengan ikon warna-warni atau gradien mencolok. Prioritaskan keterbacaan nominal rupiah, nama pelanggan, dan tombol aksi cepat (seperti *Terima Pembayaran*, *Isolir*, dan *Kirim Struk/WA*).

## 2. Palet Warna (Kontras Tinggi & Semantik Jelas)
- **Latar Belakang Utama:** `#F8FAFC` (Slate 50 — nyaman dilihat di dalam ruangan maupun di luar ruangan).
- **Permukaan Kartu / Tabel:** `#FFFFFF` (Putih bersih dengan garis tepi tipis `1px solid #E2E8F0`).
- **Teks Utama:** `#0F172A` (Slate 900 — untuk nama pelanggan, nominal tagihan, dan judul).
- **Teks Sekunder:** `#475569` (Slate 600 — untuk alamat, paket internet, dan ID pelanggan).
- **Warna Aksen Utama (Primary):** `#0284C7` (Sky 600 / Biru Jaringan — untuk navigasi aktif dan tombol utama seperti *"Catat Pembayaran"* atau *"+ Pelanggan Baru"*).
- **Warna Status Tagihan & Koneksi (Wajib Konsisten):**
  - **Lunas / Aktif (Online):** Teks `#15803D` di atas latar `#DCFCE7` (Hijau).
  - **Belum Bayar / Jatuh Tempo:** Teks `#B45309` di atas latar `#FEF3C7` (Kuning/Oranye).
  - **Terisolir / Menunggak / Offline:** Teks `#B91C1C` di atas latar `#FEE2E2` (Merah).

## 3. Tipografi & Format Data Billing
- **Font Utama:** `Plus Jakarta Sans` atau `Inter`.
- **Angka, Nominal & Teknis:** Wajib menggunakan `tabular-nums` (atau font `JetBrains Mono` untuk IP Address & PPPoE username) agar kolom nominal rupiah dan tanggal jatuh tempo sejajar rapi secara vertikal.
- **Format Rupiah:** Selalu gunakan pemisah ribuan titik dan tanpa desimal nol yang mengganggu (contoh: `Rp 150.000`, bukan `Rp 150.000,00`).
- **Hierarki Ukuran:**
  - Nominal Tagihan Utama: `18px`–`20px` (`font-bold`, kontras tinggi).
  - Nama Pelanggan: `15px` (`font-semibold`).
  - Detail Paket / IP / Alamat: `13px` (`font-normal`, warna `#475569`).

## 4. Pola Komponen & Responsivitas (Desktop + Mobile Lapangan)
- **Navigasi Adaptif:**
  - *Desktop:* Sidebar kiri (`240px`) berisi menu utama (*Dashboard, Pelanggan, Tagihan, Paket Internet, MikroTik/Router, Laporan*).
  - *Mobile (APK / Layar HP):* Navigasi bawah (*Bottom Navigation Bar*) maksimal 4 menu paling sering dipakai (*Ringkasan, Pelanggan, Tagihan, Pengaturan*) dengan area sentuh minimal `44px x 44px`.
- **Daftar Pelanggan & Tagihan:**
  - *Desktop:* Tabel padat dengan filter cepat (*Semua, Belum Bayar, Lunas, Terisolir*) di bagian atas dan kolom pencarian instan berdasarkan Nama, Nomor HP, atau PPPoE.
  - *Mobile:* Ubah baris tabel menjadi daftar kartu ringkas (*list view*) yang menampilkan **Nama + Paket**, **Nominal + Status Badge**, dan **Tombol Bayar / Kirim WA** yang langsung bisa diklik tanpa perlu masuk ke halaman detail.
- **Sudut Komponen:** Gunakan `border-radius: 8px` untuk kartu/modal dan `6px` untuk tombol, input, serta badge status.

## 5. Copywriting & Istilah Operasional
- Gunakan istilah yang akrab di operasional WiFi lokal Indonesia (contoh: *Paket Bandwidth*, *Jatuh Tempo*, *Isolir*, *Kirim Nota WA*, *Metode Bayar: Tunai / Transfer*).
- Hindari teks bantuan yang bertele-tele; gunakan label form yang langsung pada intinya.
