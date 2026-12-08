# Penerapan, Backup, dan GitHub

## Kebutuhan lingkungan
- PHP 8.3 atau lebih baru yang kompatibel dengan Laravel pada `composer.json`.
- Composer.
- MySQL dengan InnoDB.
- Ekstensi PHP yang dibutuhkan Laravel/PDO/MySQL.
- Laragon untuk lingkungan lokal Windows.

## Menjalankan pada Laragon
1. Ekstrak project ke `C:\laragon\www\Halwa_Bakery_Laravel`.
2. Jalankan Laragon dan pastikan PHP/MySQL aktif.
3. Buka Terminal pada folder project.
4. Jalankan `composer install`.
5. Salin `.env.example` menjadi `.env`.
6. Buat database `halwa_bakery` di HeidiSQL/phpMyAdmin.
7. Atur `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` di `.env`.
8. Jalankan `php artisan key:generate`.
9. Jalankan `php artisan migrate --seed`.
10. Jalankan `php artisan serve` dan buka `http://127.0.0.1:8000`.

Untuk virtual host Laragon, document root wajib diarahkan ke folder `public`, bukan root repository.

## Verifikasi instalasi
```bash
php -v
composer --version
php artisan --version
php artisan route:list
php artisan migrate:status
php artisan test
```
Pastikan PHP lint juga bersih:
```bash
find app database routes tests -name "*.php" -print
```
Di Windows, jalankan `php -l` pada berkas PHP jika perlu.

## Backup dan pemulihan MySQL
Contoh backup dari terminal:
```bash
mysqldump -u root -p --single-transaction halwa_bakery > backup_halwa_bakery.sql
```
Pemulihan ke database kosong:
```bash
mysql -u root -p -e "CREATE DATABASE halwa_bakery_restore CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p halwa_bakery_restore < backup_halwa_bakery.sql
```
Lakukan latihan pemulihan sebelum menyatakan prosedur backup siap. Simpan salinan di media terpisah dan jangan memasukkan file backup berisi data nyata ke repository publik.

## Unggah ke GitHub
```bash
git init
git add .
git commit -m "Initial Halwa Bakery cashier system"
git branch -M main
git remote add origin https://github.com/USERNAME/NAMA-REPOSITORY.git
git push -u origin main
```
Jangan commit `.env`, password, data transaksi nyata, backup database, atau folder `vendor/`.

## Penting
Source ZIP tidak berisi `vendor/`. Project tidak bisa dijalankan hanya dengan membuka file HTML atau klik dua kali; Laravel harus dijalankan melalui PHP server dan MySQL. Hasil pengujian harus diisi berdasarkan aplikasi yang benar-benar dijalankan.
