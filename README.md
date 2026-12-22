# Website Kelurahan Sirindu

Website ini merupakan portal profil dan informasi publik Kelurahan Sirindu, Kecamatan Pamboang, Kabupaten Majene. Melalui website ini, warga maupun masyarakat umum dapat melihat profil kelurahan, mengikuti berita dan agenda kegiatan terbaru, serta mengakses data wilayah dan potensi lokal dengan lebih mudah.

Selain halaman yang terbuka untuk pengunjung umum, tersedia juga panel admin agar pihak kelurahan bisa memperbarui isi website secara mandiri tanpa perlu menyentuh kode program.

## Fitur Utama

### Beranda
Halaman utama menampilkan slider foto kegiatan kelurahan, ringkasan statistik kependudukan (total penduduk, rincian laki-laki dan perempuan, serta sebaran di 5 lingkungan), cuplikan berita terbaru, dan daftar agenda kegiatan terdekat.

### Profil Kelurahan
- **Sejarah, Visi, dan Misi**: Mengulas sejarah terbentuknya Kelurahan Sirindu beserta visi dan misi pemerintahan kelurahan.
- **Struktur Organisasi (SOTK)**: Menampilkan susunan aparatur dan perangkat Kelurahan Sirindu lengkap dengan jabatan masing-masing.
- **Data Wilayah & Lingkungan**: Menyajikan profil dari lima lingkungan di Kelurahan Sirindu, mulai dari deskripsi wilayah, galeri foto, luas area, mata pencaharian utama warga, hingga proporsi jumlah penduduk di tiap lingkungan.

### Informasi Publik
- **Berita & Kegiatan**: Arsip artikel berita dan dokumentasi kegiatan kelurahan yang dilengkapi paginasi serta halaman detail berita.
- **Potensi & UMKM**: Menampilkan informasi potensi sumber daya daerah, wisata, kerajinan, serta usaha masyarakat setempat.

### Profil Mahasiswa KKN
Halaman khusus yang memuat dokumentasi Tim KKN-T 116 Universitas Hasanuddin di Kelurahan Sirindu, mencakup program kerja utama kelompok serta profil dan program kerja individu tiap anggota.

### Fitur Pendukung
- **Widget Chatbot**: Tombol obrolan di pojok halaman yang terhubung dengan layanan chatbot informasi Kelurahan Sirindu.
- **Peta, Kontak, & Statistik Pengunjung**: Bagian footer memuat peta lokasi kantor kelurahan, alamat dan kontak, tautan media sosial resmi, serta penghitung jumlah pengunjung harian dan total.

## Panel Admin

Pengelola kelurahan dapat masuk melalui halaman panel admin untuk mengatur seluruh konten website. Pengelolaan yang tersedia meliputi berita, agenda kegiatan, slider beranda, konten profil, daftar aparatur (SOTK), data lingkungan, potensi dan UMKM, statistik kependudukan, serta pengaturan akun admin.

## Teknologi

- **Backend**: Laravel 13 (PHP 8.3+)
- **Frontend**: Blade Template, CSS, JavaScript, dan AOS (Animate On Scroll)
- **Database**: MySQL atau SQLite

## Menjalankan Secara Lokal

Pastikan PHP 8.3+ dan Composer sudah terpasang, lalu jalankan perintah berikut di folder proyek:

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Sesuaikan konfigurasi database di file `.env`. Secara bawaan proyek ini menggunakan SQLite (buat file kosong `database/database.sqlite` terlebih dahulu), atau ubah pengaturannya jika ingin memakai MySQL. Setelah itu, jalankan migrasi, seeder, dan server lokal:

```bash
php artisan migrate --seed
php artisan db:seed --class=SliderSeeder
php artisan storage:link
php artisan serve
```

Website dapat diakses di `http://127.0.0.1:8000`. Pastikan untuk mengganti kredensial akun admin bawaan dengan password yang kuat sebelum website dijalankan di server production.
