@echo off
title Toko Produk - Laravel 12
if not exist vendor\autoload.php (
    echo Dependency belum terpasang. Jalankan install.bat terlebih dahulu.
    pause
    exit /b 1
)
php artisan serve
pause
