# TrainSense

TrainSense adalah prototype portofolio untuk pengelolaan catatan arus penumpang dan analitik stasiun. Angka dan indikator di aplikasi merupakan data demo/simulasi, bukan data operasional layanan kereta di Jakarta.

## Teknologi

- PHP Native dan PDO
- MySQL/MariaDB melalui XAMPP
- HTML, CSS, JavaScript
- Chart.js melalui CDN pada halaman grafik

## Instalasi lokal (XAMPP)

1. Salin/clone proyek ke folder web server, misalnya `C:\xampp\htdocs\MRTSense`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka phpMyAdmin di `http://localhost:8080/phpmyadmin` (sesuaikan port bila berbeda).
4. Buat/pastikan database `mrtsense_db` tersedia di phpMyAdmin.
5. Salin `config/local.example.php` menjadi `config/local.php`. Atur host, nama database, user/password MySQL dan SMTP lokal di `config/local.php`. File ini dikecualikan dari Git. Untuk email reset, gunakan Gmail App Password khusus; email tidak akan berfungsi sampai konfigurasi SMTP valid.
6. Pastikan tabel `users`, `password_resets`, dan `stations` tersedia sesuai skema autentikasi dan Station Management yang sudah digunakan.
7. Pilih database `mrtsense_db`, buka **Import**, lalu jalankan `database/passenger_data_migration.sql` satu kali untuk membuat `passenger_records`.
8. Opsional: jalankan `database/sample_passenger_records.sql` secara manual untuk menambahkan beberapa catatan DEMO pada stasiun pertama. File ini tidak dijalankan aplikasi secara otomatis dan akan gagal jika belum ada stasiun.
9. Buka alamat folder proyek, misalnya `http://localhost:8080/MRTSense/`, daftar/login, lalu buka Dashboard.

Jangan jalankan file sample berulang kali kecuali memang ingin data duplikat pada tanggal/jam yang berbeda; unique key mencegah pasangan stasiun/tanggal/waktu yang persis sama.

## Halaman utama

- `dashboard/index.php` — Dashboard
- `dashboard/stations.php` — pengelolaan stasiun
- `dashboard/passenger-data.php` — CRUD catatan penumpang
- `dashboard/analytics.php` — ringkasan dan grafik
- `dashboard/crowd-monitoring.php` — rasio arus harian terhadap kapasitas sebagai referensi demo, bukan okupansi aktual
- `dashboard/prediction.php` — estimasi rata-rata sederhana dari histori, bukan model operasional
- `dashboard/reports.php` — laporan, ekspor Excel `.xls`, dan cetak/simpan PDF lewat dialog browser

## Skenario uji manual

### Passenger Data — CRUD

- **Create valid:** tambah catatan untuk stasiun yang ada, tanggal/waktu valid, bilangan bulat nonnegatif; periksa baris, kartu ringkasan, grafik, dan waktu pembaruan.
- **Create invalid:** kosongkan field wajib, masukkan angka negatif/desimal, catatan lebih dari 500 karakter; pastikan ditolak dengan pesan.
- **Duplicate:** ulangi kombinasi stasiun, tanggal, dan waktu yang sama; pastikan aplikasi memberi pesan duplikasi.
- **Read:** cocokkan nama/kode stasiun serta nilai masuk/keluar/net pada tabel.
- **Update:** ubah jumlah atau catatan, simpan, lalu pastikan nilai dan `updated_at` berubah.
- **Delete cancel:** buka modal hapus lalu batal; baris harus tetap ada.
- **Delete confirm:** konfirmasi hapus; baris harus hilang dan statistik diperbarui.

### Filter dan pagination

- Cari dengan nama stasiun, kode stasiun, dan teks catatan.
- Filter satu stasiun dan rentang tanggal; uji start date saja, end date saja, serta keduanya.
- Masukkan tanggal akhir sebelum tanggal mulai; pastikan pesan validasi tampil dan hasil tidak menyesatkan.
- Pilih filter tanpa hasil; pastikan empty state menjelaskan tidak ada catatan yang cocok.
- Dengan lebih dari 10 catatan, pindah halaman dan pastikan filter tetap terbawa.
- Tekan Reset dan pastikan seluruh filter kembali kosong.

### Analytics dan indikator

- Bandingkan total dan net flow dengan hasil penjumlahan catatan yang difilter.
- Uji station/date filter dan keadaan tanpa hasil.
- Pastikan Crowd Monitoring menjelaskan rasio arus/kapasitas sebagai referensi, bukan jumlah orang yang sedang berada di stasiun.
- Uji Prediction dengan histori hari yang sama dan tanpa histori; hasil hanya muncul pada jam dengan sampel.

### Reports dan ekspor

- Terapkan filter stasiun/tanggal dan cocokkan jumlah baris serta ringkasan laporan.
- Unduh Excel; periksa judul, header hijau, tanggal, waktu, dan angka.
- Klik **Simpan PDF**; dialog print harus terbuka. Pilih **Save as PDF** pada Destination dan periksa hasil cetak berwarna.
- Uji filter tanpa hasil serta rentang tanggal terbalik.

## Pemeriksaan yang dilakukan saat perubahan

Pemeriksaan sintaks dilakukan dengan `php -l` pada halaman yang diedit. Interaksi browser, pencetakan PDF, dan format ekspor sebaiknya diverifikasi di lingkungan XAMPP/Excel milik pengguna karena driver print, versi Excel, dan pengaturan browser dapat berbeda.


## Persiapan sebelum publikasi GitHub

- Pastikan config/local.php tidak masuk commit. .gitignore mengecualikan file ini; commit hanya config/local.example.php yang tidak berisi rahasia.
- Jika kredensial SMTP pernah dimasukkan ke repositori atau dibagikan, cabut/revoke App Password lama di akun Google dan buat App Password baru sebelum publikasi. Jangan gunakan kembali kredensial yang terekspos.
- Periksa git status --short dan isi staged files sebelum push. Jangan commit dump database, email pribadi, password, token, atau data pengguna.
- Gunakan repository privat jika masih ada keraguan dan lakukan pemeriksaan secret scanning.
- Sesuaikan config/app.php ase_url untuk domain/port deployment. Gunakan HTTPS untuk deployment publik dan akun database dengan hak akses minimum.
- database/sample_passenger_records.sql tetap opsional dan hanya dijalankan manual; aplikasi tidak mengimpor data demo otomatis.
