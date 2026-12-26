# Happy Kost

Sistem Informasi Manajemen Kost berbasis web menggunakan CodeIgniter 3 dan
Role-Based Access Control (RBAC) dengan template Argon Dashboard.

## Fitur
- Halaman publik: informasi kamar dan form pemesanan kamar
- Login admin dengan proteksi hak akses per role (RBAC)
- Dashboard: ringkasan kamar, penghuni, pemasukan, dan tagihan
- Manajemen Role dan Manajemen User
- Manajemen Kamar, Penghuni, dan Pembayaran
- Pemesanan Kamar: persetujuan pemesanan dari website
- Laporan pemasukan
- Profil Saya

## Cara Install
1. Clone repository ini ke folder `htdocs` XAMPP:
   `git clone https://github.com/arnoldborung-rgb/happy_kost.git`
2. Nyalakan Apache dan MySQL di XAMPP.
3. Buka phpMyAdmin, buat database baru bernama `happy_kost`.
4. Import file `happy_kost.sql` ke database tersebut.
5. Sesuaikan `application/config/database.php` dan `base_url`
   di `application/config/config.php` bila diperlukan.
6. Buka `http://localhost/happy_kost` di browser.

## Akun Demo
| Role | Email | Password |
| --- | --- | --- |
| Administrator | admin@happykost.com | admin123 |