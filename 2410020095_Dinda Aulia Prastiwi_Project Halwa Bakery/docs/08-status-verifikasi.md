# Status Verifikasi Paket Halwa Bakery

Tanggal pemeriksaan: 9 Desember 2026.

## Pemeriksaan yang benar-benar dilakukan

- Seluruh 60 berkas PHP yang ditemukan di dalam proyek diperiksa menggunakan `php -l` pada PHP 8.4.24.
- Hasil pemeriksaan: 60 berkas diperiksa, 0 kesalahan sintaks PHP.
- File `setup.bat` dirapikan dan ditambahkan pemeriksaan ekstensi PHP yang diperlukan sebelum Composer memasang dependensi.

## Pemeriksaan yang belum dapat dilakukan

- `composer install` dan `php artisan test` belum dapat dijalankan pada lingkungan pemeriksaan ini karena Composer tidak tersedia dan `vendor/autoload.php` tidak ada.
- Driver PDO MySQL dan SQLite tidak tersedia pada lingkungan pemeriksaan; migrasi dan pengujian basis data belum dilakukan.
- Aplikasi belum dijalankan melalui Laragon dan belum diuji melalui browser.
- Pengujian 44 skenario BB-01 sampai BB-44, UAT, load test, pengujian keamanan runtime, konkurensi, pemulihan, serta kompatibilitas browser/perangkat belum dilakukan.

## Kesimpulan

Source code lolos pemeriksaan sintaks PHP (60/60 berkas, 0 kesalahan sintaks). Pemeriksaan sintaks hanya memastikan PHP dapat mem-parse berkas; hasil ini **tidak membuktikan** seluruh fitur aplikasi berjalan bebas error. Status runtime, migrasi MySQL, dan pengujian otomatis masih belum terverifikasi. Karena itu paket ini tidak dinyatakan 100% bebas error atau siap produksi sampai seluruh pemeriksaan tersebut berhasil dijalankan pada komputer dengan Laragon, PHP 8.2+, Composer, dan MySQL.

## Cara instalasi

1. Ekstrak folder proyek.
2. Jalankan Laragon dan pastikan PHP 8.2+ serta MySQL aktif.
3. Buat database bernama `halwa_bakery` melalui phpMyAdmin.
4. Buka terminal pada folder proyek dan jalankan `setup.bat`.
5. Periksa `.env`, terutama `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`.
6. Jalankan `php artisan migrate --seed`.
7. Jalankan `jalankan.bat`, lalu buka `http://127.0.0.1:8000`.
8. Akun demo: `pemilik` / `Halwa12345` dan `kasir` / `Halwa12345`.
9. Jalankan `php artisan test` untuk pengujian otomatis.

Jika salah satu langkah menghasilkan pesan error, simpan teks lengkapnya; jangan lanjut menganggap instalasi berhasil.

## Lokasi bukti

Bukti pemeriksaan sintaks dan catatan batasan tersedia di `docs/evidence/`.
