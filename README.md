# NusaGIS

Portal sistem informasi geospasial untuk pemantauan data publik tingkat wilayah. Dibangun dengan Laravel 12, MySQL, dan Leaflet/OpenStreetMap.

## Menjalankan aplikasi

Persyaratan: PHP 8.2+, Composer, MySQL 8+ atau MariaDB 10.6+, dan Node.js 20+.

1. Buat database MySQL bernama `nusagis` (atau sesuaikan variabel `DB_*` di `.env`).
2. Pasang dependensi: `composer install` dan `npm install`.
3. Salin `.env.example` menjadi `.env`, lalu isi kredensial MySQL. Buat kunci aplikasi: `php artisan key:generate`.
4. Siapkan tabel dan data demonstrasi: `php artisan migrate --seed`.
5. Jalankan `npm run build`, lalu `php artisan serve`.
6. Buka alamat yang ditampilkan Artisan.

## Fitur yang tersedia

- `/` dashboard ringkasan dengan filter peta, pencarian, lokasi perangkat, dan ekspor CSV.
- `/map` peta tematik dengan visibilitas layer, pencarian lokasi, dan popup detail.
- `/data` tambah, ubah, hapus, cari, filter, paginasi, serta ekspor CSV rekaman wilayah.
- `/layers` buat layer, atur warna, aktifkan/nonaktifkan, dan hapus layer yang tidak dipakai.
- `/import` impor CSV secara massal, template unduhan, validasi baris, dan pembaruan rekaman yang sudah ada.
- `/analysis` ringkasan statistik kategori dan provinsi.
- `/history` log perubahan data, layer, impor, dan pengaturan.
- `/settings` simpan identitas instansi dan pusat/zoom peta awal.
- `GET /api/wilayah` endpoint JSON; mendukung parameter `q`, `provinsi`, dan `kategori`.
- Tabel `wilayah` menyimpan nama daerah, provinsi, kategori, indikator, status, koordinat, dan deskripsi.

> Seeder berisi data contoh untuk demonstrasi antarmuka. Ganti dengan data resmi yang telah diverifikasi dan berizin sebelum penggunaan operasional. Peta menggunakan tile OpenStreetMap dan memerlukan koneksi internet pada browser.
