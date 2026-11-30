Bekerja di direktori D:\laragon\www\asnetmanagement-main.

Saya ingin perombakan visual yang jauh lebih modern, tajam, dan berkarakter pada kerangka utama aplikasi (bukan sekadar merapikan padding).

1. Perbarui DESIGN.md: naikkan ENERGY menjadi 3 dan RHYTHM menjadi 3. Gunakan estetika modern infrastructure/SaaS dashboard (terinspirasi Vercel/Linear/Stripe Dashboard): permukaan kanvas #F8FAFC (slate-50), kartu #FFFFFF dengan border halus 1px (#E2E8F0), kontras tipografi tinggi (#0F172A), dan aksen utama #026FAF.
2. Rombak total resources/views/layouts/app.blade.php (serta komponen navigasi/sidebar/topbar yang terhubung):
   - Ganti sidebar lama menjadi sidebar modern yang ramping (240px), bersih, dengan pengelompokan menu berlabel kategori kecil uppercase (tracking-wider), indikator menu aktif yang tegas (soft tinted background + left accent bar atau pill modern), dan profil user/role di bagian bawah sidebar.
   - Buat topbar/header halaman yang menyatu dengan kanvas (sticky dengan backdrop-blur), menampilkan judul halaman, breadcrumb singkat, dan tombol aksi utama.
   - Gunakan sistem grid modern yang konsisten untuk area konten utama.
3. Jaga semua route, variabel Blade, @csrf, dan logika backend tetap utuh 100%. Jalankan `npm run build` dan `php artisan view:clear` setelah selesai.