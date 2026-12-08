# Sistem Informasi Kasir Berbasis Web — Halwa Bakery

Aplikasi web kasir untuk Halwa Bakery dengan dua peran utama: pemilik dan kasir. Project menggunakan Laravel, PHP, MySQL, Blade, dan Bootstrap.

## Isi project
- Source aplikasi Laravel pada `app/`, `routes/`, `resources/`, `database/`.
- Migrasi basis data dan seeder akun/produk contoh.
- Dokumen kebutuhan, diagram, wireframe, 44 skenario black-box, formulir UAT, panduan pengguna, deployment dan backup pada `docs/`.

## Teknologi dan prasyarat
- PHP 8.2+
- Composer
- Laravel 12.x (dipasang otomatis oleh Composer sesuai `composer.json`)
- MySQL/InnoDB
- Laragon (untuk Windows lokal)

`vendor/` tidak disertakan. Dependensi dipasang melalui Composer.

## Instalasi di Laragon
1. Ekstrak ke `C:\laragon\www\Halwa_Bakery_Laravel`.
2. Jalankan Laragon (web server dan MySQL).
3. Buka Terminal di folder project.
4. Jalankan `setup.bat` atau perintah berikut di Terminal Laragon:
   ```bash
   composer install
   copy .env.example .env
   ```
5. Buat database bernama `halwa_bakery`.
6. Atur konfigurasi database di `.env`.
7. Jalankan:
   ```bash
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```
   Alternatif: setelah instalasi dan database siap, klik dua kali `jalankan.bat` untuk menjalankan server lokal.
8. Buka `http://127.0.0.1:8000`.

Jika memakai virtual host Laragon, arahkan document root ke folder `public`.

## Akun contoh
| Peran | Username | Password |
|---|---|---|
| Pemilik | `pemilik` | `Halwa12345` |
| Kasir | `kasir` | `Halwa12345` |

Akun ini hanya untuk pengembangan. Ganti password dan jangan gunakan kredensial contoh pada sistem produksi.

## Modul aplikasi
Login/logout dan pembatasan peran; dashboard; produk dan kategori; pengguna; penyesuaian stok; transaksi/keranjang; metode pembayaran tunai, QRIS, transfer; struk; riwayat; laporan dan ekspor PDF.

## Batasan sistem
- QRIS/transfer dicatat sebagai metode pembayaran saja; tidak ada integrasi payment gateway atau verifikasi dana otomatis.
- Sistem memerlukan server dan MySQL aktif; tidak mendukung offline.
- Data seeder adalah data contoh, bukan data aktual Halwa Bakery.

## Dokumen project
Baca `docs/README.md` untuk daftar dokumen. Daftar 44 black-box test dan lembar pengujian non-fungsional/UAT disediakan. Kolom hasil aktual sengaja belum diisi; lakukan pengujian nyata dan simpan bukti sebelum menyatakan lulus.

## Jika terjadi kendala instalasi
- Pastikan Laragon menggunakan PHP 8.2 atau lebih baru dan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `xml`, dan `curl` aktif.
- Pastikan MySQL berjalan dan database `halwa_bakery` sudah dibuat.
- Jika konfigurasi `.env` diubah, jalankan `php artisan config:clear`.
- Jika tampilan mengalami masalah cache, jalankan `php artisan view:clear`.
- Untuk memasang ulang skema database dari awal (SELURUH DATA DATABASE AKAN DIHAPUS), gunakan `php artisan migrate:fresh --seed` hanya pada database pengembangan.

## Pemeriksaan awal
```bash
php artisan --version
php artisan route:list
php artisan migrate:status
php artisan test
```

## GitHub
```bash
git init
git add .
git commit -m "Initial Halwa Bakery cashier system"
git branch -M main
git remote add origin https://github.com/USERNAME/NAMA-REPOSITORY.git
git push -u origin main
```
Jangan unggah `.env`, `vendor/`, kredensial, backup, atau data pelanggan/transaksi nyata.

## Status
Paket ini dilengkapi dengan dokumentasi kebutuhan dan rancangan yang sebelumnya belum tersedia. Namun, kelengkapan dokumentasi tidak sama dengan bukti aplikasi telah lolos seluruh pengujian. Lakukan instalasi dan uji aktual sesuai `docs/04-formulir-hasil-pengujian.md` sebelum dipakai sebagai hasil final.


## Dokumen pendukung project

Folder `docs/` berisi ruang lingkup FR/NFR, diagram sistem, 44 skenario black-box, formulir NT-01–NT-05 dan UAT, panduan pengguna, penerapan/backup/GitHub, serta matriks keterlacakan FR/NFR ke kode dan pengujian. Hasil pengujian aktual tetap harus diisi setelah aplikasi dijalankan.

## Pengujian otomatis

Setelah `composer install` dan konfigurasi database pengujian selesai, jalankan `php artisan test`. Test feature tambahan berada pada `tests/Feature/HalwaBakeryFeatureTest.php`. Pengujian browser, beban, keamanan runtime, dua sesi bersamaan, dan UAT tetap perlu dilakukan manual sesuai formulir di folder `docs/`.

## Akun demo

Seeder menyediakan username `pemilik` dan `kasir` dengan kata sandi awal `Halwa12345`. Segera ganti kata sandi demo sebelum aplikasi digunakan bersama data nyata. Jangan gunakan kredensial demo untuk server publik.
