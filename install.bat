@echo off
title Setup Toko Produk - Laravel 12
echo ==========================================
echo   SETUP TOKO PRODUK - LARAVEL 12
echo ==========================================
echo.
where composer >nul 2>nul
if errorlevel 1 (
    echo [ERROR] Composer belum terpasang atau belum masuk PATH.
    echo Install Composer, lalu buka terminal baru.
    pause
    exit /b 1
)
where php >nul 2>nul
if errorlevel 1 (
    echo [ERROR] PHP belum terdeteksi. Jalankan Laragon terlebih dahulu.
    pause
    exit /b 1
)
if not exist .env (
    copy .env.example .env
)
echo [1/3] Mengunduh dependency Laravel...
call composer install
if errorlevel 1 (
    echo [ERROR] Composer install gagal. Periksa koneksi internet dan versi PHP.
    pause
    exit /b 1
)
echo.
echo [2/3] Membuat application key...
php artisan key:generate
if errorlevel 1 (
    pause
    exit /b 1
)
echo.
echo [3/3] Setup dependency selesai.
echo.
echo LANGKAH BERIKUTNYA:
echo 1. Nyalakan MySQL dari Laragon.
echo 2. Buat database bernama db_toko di phpMyAdmin (http://localhost/phpmyadmin).
echo 3. Pastikan konfigurasi database di file .env benar.
echo 4. Jalankan php artisan migrate
echo 5. Jalankan start.bat untuk membuka website.
echo.
pause
