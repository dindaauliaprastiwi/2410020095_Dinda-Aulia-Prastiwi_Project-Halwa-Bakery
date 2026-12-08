@echo off
setlocal
cd /d "%~dp0"
echo ==============================================
echo   INSTALASI SISTEM KASIR HALWA BAKERY
echo ==============================================
where php >nul 2>nul || (echo ERROR: PHP tidak ditemukan. Jalankan Laragon lalu buka Terminal Laragon.& pause & exit /b 1)
where composer >nul 2>nul || (echo ERROR: Composer tidak ditemukan. Install/aktifkan Composer melalui Laragon.& pause & exit /b 1)
php -r "$required = ['fileinfo','mbstring','openssl','pdo_mysql','tokenizer','xml','ctype','json']; $missing = array_filter($required, fn($ext) => !extension_loaded($ext)); if ($missing) {fwrite(STDERR, 'Ekstensi PHP belum aktif: '.implode(', ', $missing).PHP_EOL); exit(1);}"
if errorlevel 1 (echo Aktifkan ekstensi yang disebutkan pada php.ini Laragon, lalu ulangi setup.bat.& pause & exit /b 1)
php -r "if (version_compare(PHP_VERSION, '8.2.0', '<')) {fwrite(STDERR, 'PHP minimal 8.2. Versi saat ini: '.PHP_VERSION.PHP_EOL); exit(1);}"
if errorlevel 1 (pause & exit /b 1)
if not exist .env copy .env.example .env
if errorlevel 1 (echo Gagal membuat .env.& pause & exit /b 1)
echo Memasang dependensi Composer...
composer install
if errorlevel 1 (echo Instalasi dependensi gagal. Periksa koneksi internet dan versi PHP/Composer.& pause & exit /b 1)
echo Membuat APP_KEY...
php artisan key:generate
if errorlevel 1 (pause & exit /b 1)
echo.
echo Pastikan database bernama halwa_bakery sudah dibuat di phpMyAdmin.
echo Periksa DB_DATABASE, DB_USERNAME, dan DB_PASSWORD pada file .env.
echo Setelah database siap, jalankan: php artisan migrate --seed
pause
