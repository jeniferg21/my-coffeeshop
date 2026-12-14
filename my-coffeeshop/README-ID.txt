MY COFFEE SHOP - PAKET LOGIN, REGISTER, GUEST, ADMIN

ISI PAKET
- auth/config.php          koneksi PDO ke MySQL
- auth/login.php           login Guest/Admin
- auth/register.php        pendaftaran publik (selalu role guest)
- auth/logout.php          logout session
- guest/                   dashboard, pemesanan, riwayat pesanan
- admin/                   dashboard pesanan dan update status
- tools/create_admin.php   membuat admin melalui terminal
- database/schema.sql      struktur database contoh

PENTING SEBELUM MENJALANKAN
1. Ekstrak folder paket ini.
2. Salin folder auth, guest, admin, tools, dan database ke folder proyek my-coffeeshop.
   Jangan menimpa index.php, product.php, CSS, atau JavaScript milikmu.
3. Pastikan MySQL server sudah terpasang dan berjalan.
4. Import database/schema.sql melalui phpMyAdmin atau MySQL client.
   Schema ini membuat database my_coffeeshop, tabel users, products, orders,
   dan tiga contoh produk.
5. Jika nama database/user/password berbeda, edit auth/config.php:
   DB_HOST, DB_NAME, DB_USER, DB_PASS.
6. Pastikan ekstensi PDO MySQL aktif di PHP (pdo_mysql).
7. Jalankan server dari ROOT proyek:
   php -S localhost:8000
8. Buka:
   http://localhost:8000/auth/register.php
   http://localhost:8000/auth/login.php

MEMBUAT ADMIN
Jalankan dari root proyek:
php tools/create_admin.php "Admin My Coffee Shop" admin@example.com "PasswordKuat123"

Jangan membuat admin melalui halaman register. Register publik selalu menghasilkan role guest.

ASUMSI DATABASE
Paket ini mengasumsikan kolom users(id,name,email,password,role),
products(id,name,price,is_available), dan orders(id,user_id,product_id,
quantity,total_price,status,created_at). Jika database temanmu berbeda,
query dan nama kolom perlu disesuaikan.

INTEGRASI WEBSITE LAMA
Tambahkan link navigasi ke /auth/login.php dan /auth/register.php.
Untuk logout gunakan /auth/logout.php.
Guest dashboard: /guest/dashboard.php
Guest order history: /guest/my_orders.php
Admin dashboard: /admin/dashboard.php

CATATAN
- Ini paket backend/auth contoh yang terpisah, bukan salinan penuh website HTML-mu.
- Halaman product.php yang sudah ada belum otomatis tersambung ke proses order.
  Form produk perlu diarahkan ke guest/order.php atau dibuat integrasi khusus.
- PHP built-in server hanya untuk pengembangan lokal, bukan hosting produksi.
- Gunakan HTTPS, konfigurasi cookie session aman, CSRF protection, dan validasi
  server-side tambahan sebelum dipakai secara publik/produksi.
