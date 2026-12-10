# Ayu Cake — Proyek TI 1

Sistem informasi pemesanan kue basah berbasis web. Pelanggan dapat memesan dari stok tersedia atau melakukan Booking sesuai tanggal dan kuota. Pengelola memeriksa pesanan, ongkos kirim, dan bukti transfer.

## Menjalankan secara lokal

1. Siapkan Apache, PHP 8, MariaDB, serta ekstensi PHP PDO MySQL, mbstring, fileinfo, dan zip. Untuk XAMPP, letakkan folder proyek di `htdocs/ayu-cake`.
2. Jalankan Apache dan MariaDB. Jika konfigurasi berbeda dari XAMPP lokal, atur variabel lingkungan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, dan `APP_URL` sesuai kebutuhan. Gunakan basis data baru untuk demo.
3. Atur variabel lingkungan `AYU_CAKE_SUPERADMIN_EMAIL` dan `AYU_CAKE_SUPERADMIN_PASSWORD` pada terminal instalasi dengan kredensial demo yang kamu pilih. Jalankan `php database/install.php` dari folder proyek. Gunakan `C:\xampp\php\php.exe` jika PHP belum tersedia di PATH. Jika kedua variabel akun dikosongkan, instalasi tetap menyiapkan skema tanpa membuat akun Super Admin.
4. Buka `http://localhost/ayu-cake/`. Pelanggan membuat akun melalui halaman Daftar. Super Admin dapat membuat akun Admin dan melengkapi profil serta pengaturan toko menggunakan data demo.

Repositori ini menyertakan skema dan data contoh katalog serta FAQ. Gunakan akun dan data transaksi sintetis ketika mendemonstrasikan aplikasi.
