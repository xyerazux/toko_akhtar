# RUANG STOK — Aplikasi Toko Laravel 12

Project CRUD produk untuk Uji Level XII RPL SMK Bina Mandiri Multimedia.

## Teknologi
- Laravel 12 dan PHP 8.2+
- MySQL / MariaDB
- Blade, Bootstrap 5.3, Bootstrap Icons
- CSS custom responsif

## Fitur
- Menampilkan daftar produk terbaru
- Tambah, ubah, dan hapus produk
- Kategori sesuai soal: Makanan, Minuman, Alat Tulis, Elektronik, Lainnya
- Format harga Rupiah
- Konfirmasi sebelum menghapus
- Flash message setelah aksi CRUD
- Tampilan dashboard responsif

## A. Persiapan komputer
1. Install Laragon (PHP 8.2 atau lebih baru) dan jalankan Laragon.
2. Pastikan PHP, MySQL, dan Composer tersedia. Composer biasanya dapat dipanggil dari Terminal/PowerShell setelah instalasi.
3. Install Git jika project akan diambil dari GitHub.
4. Buka phpMyAdmin melalui menu Laragon atau `http://localhost/phpmyadmin`.

## B. Menjalankan project dari file ZIP
1. Ekstrak folder `toko_namasiswa` ke `C:\laragon\www\toko_namasiswa`.
2. Buka folder tersebut di VS Code.
3. Klik kanan folder lalu pilih Open in Integrated Terminal, atau buka terminal dan jalankan:

   ```bash
   cd C:\laragon\www\toko_namasiswa
   ```

4. Jalankan `install.bat` dengan double-click, atau ketik `install.bat` di terminal. Script ini menyalin `.env.example` menjadi `.env`, mengunduh dependency dengan Composer, dan membuat APP_KEY.
5. Di phpMyAdmin, pilih **New**, buat database bernama `db_toko`, dan gunakan collation `utf8mb4_unicode_ci`.
6. Buka file `.env`, pastikan bagian database seperti berikut (Laragon default biasanya username `root` dan password kosong):

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_toko
   DB_USERNAME=root
   DB_PASSWORD=
   ```

7. Pastikan MySQL di Laragon sudah menyala. Di terminal project jalankan:

   ```bash
   php artisan migrate
   ```

   Laravel akan membuat tabel `products` dan tabel internal `migrations` secara otomatis. Tidak perlu membuat tabel `products` secara manual di phpMyAdmin.

8. Jalankan `start.bat`, atau ketik:

   ```bash
   php artisan serve
   ```

9. Buka browser ke `http://127.0.0.1:8000`.

## C. Upload project ke GitHub
Jalankan dari terminal di folder project:

```bash
git init
git add .
git commit -m "Initial commit - Toko Produk Laravel 12"
git branch -M main
git remote add origin https://github.com/USERNAME/toko_namasiswa.git
git push -u origin main
```

Ganti `USERNAME` dengan username GitHub. Buat repository kosong di GitHub terlebih dahulu.

## D. Mengambil project di komputer sekolah

### Pertama kali di komputer sekolah
1. Install Laragon (PHP 8.2+), Composer, Git, dan VS Code.
2. Jalankan Laragon dan pastikan PHP/MySQL aktif.
3. Buka terminal di `C:\laragon\www` lalu jalankan:

   ```bash
   git clone https://github.com/USERNAME/toko_namasiswa.git
   cd toko_namasiswa
   install.bat
   ```

4. Buat database `db_toko` di phpMyAdmin.
5. Periksa `.env` seperti bagian B langkah 6.
6. Jalankan `php artisan migrate`.
7. Jalankan `start.bat`, lalu buka `http://127.0.0.1:8000`.

### Jika project sudah pernah di-clone
Untuk mengambil update terbaru dari GitHub:

```bash
git pull
```

Jika ada perubahan dependency di `composer.json`, jalankan lagi `composer install`. Jika ada migration baru, jalankan `php artisan migrate`.

## Catatan penting
- Folder `vendor` sengaja tidak disertakan di ZIP/GitHub. `composer install` mengunduh library yang tepat dari `composer.json` di masing-masing komputer. Ini praktik normal project Laravel.
- File `.env` tidak boleh diunggah ke GitHub karena berisi konfigurasi lokal dan rahasia. Repository menyediakan `.env.example` sebagai template.
- Database tidak ikut tersimpan di GitHub. Setiap komputer memiliki database MySQL sendiri; migration membuat struktur tabelnya.
- Project mengikuti soal: tidak ada upload gambar dan tidak menggunakan validasi form.
- Jika port MySQL bukan 3306 atau password root berbeda, sesuaikan `.env`.
- Bootstrap dan Bootstrap Icons dimuat dari CDN, jadi koneksi internet diperlukan saat membuka tampilan untuk mengambil aset tersebut.
