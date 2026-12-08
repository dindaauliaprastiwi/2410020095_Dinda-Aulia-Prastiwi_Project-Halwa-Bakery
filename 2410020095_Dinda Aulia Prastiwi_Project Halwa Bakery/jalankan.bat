@echo off
setlocal
cd /d "%~dp0"
if not exist .env (echo File .env belum ada. Jalankan setup.bat terlebih dahulu.& pause & exit /b 1)
if not exist vendor\autoload.php (echo Dependensi belum terpasang. Jalankan setup.bat terlebih dahulu.& pause & exit /b 1)
php artisan serve
pause
