# TrainSense

[English](README.md) | **Bahasa Indonesia**

TrainSense — Sistem Analitik Arus Penumpang dan Pemantauan Stasiun | Aplikasi web untuk mengelola catatan penumpang, menganalisis arus stasiun, melihat estimasi historis, dan menyusun laporan dengan data simulasi.

# TrainSense — Sistem Analitik Arus Penumpang

TrainSense menyatukan pengelolaan catatan stasiun dan analisis arus penumpang dalam satu aplikasi web. Proyek ini dikembangkan secara mandiri untuk portofolio pengembangan web dan analitik data.

## Gambaran Umum

TrainSense membantu pengguna menata informasi stasiun dan mencatat penumpang masuk serta keluar berdasarkan tanggal dan waktu. Grafik interaktif dan filter membantu pengguna meninjau aktivitas antarstasiun dan periode. Seluruh angka merupakan data simulasi dan tidak terhubung dengan sistem operasional layanan kereta di Jakarta.

## Fitur Utama

### Manajemen Stasiun

- Menambahkan, melihat, mengubah, dan menghapus data stasiun.
- Mencari stasiun dan memfilter berdasarkan status.
- Mengelola kode, lokasi, jalur, dan kapasitas referensi stasiun.

### Data Penumpang

- Mencatat penumpang masuk dan keluar berdasarkan stasiun, tanggal, dan waktu.
- Mengubah dan menghapus catatan melalui dashboard.
- Mencari, memfilter, dan melihat catatan dengan pagination.
- Menampilkan total serta arus bersih penumpang.

### Analitik dan Pemantauan

- Menampilkan grafik arus harian dan ringkasan per stasiun.
- Membandingkan arus harian tercatat dengan kapasitas referensi di Crowd Monitoring.
- Menampilkan estimasi sederhana per jam dari histori di Prediction.

### Laporan

- Memfilter laporan berdasarkan stasiun dan rentang tanggal.
- Mengunduh laporan Excel.
- Mencetak laporan atau menyimpannya sebagai PDF melalui browser.

### Manajemen Akun

- Melakukan registrasi, login, dan logout.
- Meminta reset password melalui email.

## Teknologi

PHP Native, MySQL/MariaDB, PDO, HTML5, CSS3, JavaScript, Chart.js, PHPMailer, dan XAMPP.

## Tujuan Proyek

- Mengembangkan aplikasi web untuk pengelolaan catatan arus penumpang.
- Menyajikan aktivitas stasiun melalui grafik dan ringkasan.
- Menerapkan PHP, database relasional, dan laporan interaktif.
- Menjelaskan batas penggunaan data simulasi dan estimasi historis.

## Status Proyek

Prototipe pengembangan web dan analitik data independen. Crowd Monitoring menampilkan rasio referensi dan tidak mengukur okupansi stasiun secara langsung. Prediction menggunakan rata-rata historis sederhana.

## Instalasi Lokal

1. Salin proyek ke folder web XAMPP lalu jalankan Apache dan MySQL.
2. Jalankan `composer install` di folder proyek.
3. Buat database melalui phpMyAdmin dan siapkan tabel aplikasi.
4. Salin `config/local.example.php` menjadi `config/local.php` lalu isi konfigurasi database dan SMTP lokal.
5. Impor `database/passenger_data_migration.sql` setelah tabel stasiun tersedia.
6. Jika diperlukan, impor `database/sample_passenger_records.sql` secara manual setelah menambahkan stasiun.
7. Buka proyek melalui browser dan daftarkan akun.

## Pengembang

Dikembangkan oleh Jelviska Azania Putri sebagai proyek pengembangan web pribadi dan akademik.
