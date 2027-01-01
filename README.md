# Aplikasi Praktikum Web 2

Aplikasi PHP native untuk pengelolaan data barang dan kategori.

## Kebutuhan
- PHP 8.1 atau lebih baru (disarankan PHP 8.2/8.3)
- MySQL atau MariaDB
- Ekstensi PHP: pdo_mysql, mbstring, gd
- Composer (untuk memasang library PDF)

## Menjalankan di laptop baru (Windows + XAMPP)
1. Install XAMPP yang menyertakan PHP dan MySQL.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Clone repository ini ke folder `C:\xampp\htdocs\Praktikum-web-2`:
   ```bash
   git clone https://github.com/xywann/Praktikum-web-2.git
   ```
4. Buka terminal di folder project, lalu jalankan `composer install`. Jika Composer belum terpasang, install Composer terlebih dahulu.
5. Buka phpMyAdmin di `http://localhost/phpmyadmin`, pilih tab Import, lalu import file `database.sql`.
6. Salin `config.example.php` menjadi `config.local.php`. Sesuaikan host, nama database, username, dan password MySQL.
7. Buat hash password admin dari terminal:
   ```bash
   php -r "echo password_hash('GANTI_DENGAN_PASSWORD_KUAT', PASSWORD_DEFAULT), PHP_EOL;"
   ```
   Tempel hasilnya ke nilai `admin_password_hash` di `config.local.php`, lalu isi `admin_email`.
8. Buka `http://localhost/Praktikum-web-2/login.php` di browser dan login memakai email serta password yang dikonfigurasi.

## Menjalankan setelah project pernah di-clone
Di folder project:
```bash
git pull origin main
composer install
```
Pastikan Apache dan MySQL aktif, lalu buka URL localhost di atas.

## Catatan
- Jangan unggah `config.local.php` karena berisi kredensial.
- File `database.sql` membuat tabel `kategori` dan `barang` jika belum ada. Jika kamu sudah punya database lama berisi data penting, backup dahulu sebelum mengimpor.
- PDF dibuat memakai Html2Pdf melalui Composer.
