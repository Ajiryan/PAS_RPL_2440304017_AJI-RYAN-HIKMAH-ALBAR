# DapurLokal — Panduan Menjalankan Aplikasi

Aplikasi web manajemen pemesanan, stok bahan baku lokal, dan proses produksi berbasis **PHP**, **MySQL**, dan **JavaScript**.

---

## Prasyarat

- **Laragon** / XAMPP (Apache + PHP 8.x + MySQL/MariaDB)
- Browser modern (Chrome / Edge / Firefox)

---

## Cara Menjalankan di Laragon (Localhost)

1. Jalankan **Apache** dan **MySQL** melalui aplikasi Laragon.
2. Pastikan konfigurasi koneksi database pada [`api/config.php`](api/config.php) sesuai dengan MySQL lokal Anda:
   - Host: `127.0.0.1`
   - Port: `3306`
   - Database: `dapurlokal`
   - Username: `root`
   - Password: *(kosong)*
3. Buka **phpMyAdmin** (atau MySQL CLI) lalu impor file [`database.sql`](database.sql) untuk membuat database `dapurlokal`, seluruh tabel (`users`, `bahan_baku`, `pesanan`, `riwayat_produksi`), akun demo, dan data contoh bahan baku lokal.
4. Akses aplikasi di browser:
   - `<http://localhost/PAS%20RPL/dapurlokal/>`
   - Halaman utama akan otomatis mengarahkan ke beranda [`html/index.html`](html/index.html) dengan tombol **Login** di pojok kanan atas header.

---

## Akun Demo

Password untuk semua akun demo adalah **`demo123`**:

| Peran | Username | Password | Halaman Tujuan |
| :--- | :--- | :--- | :--- |
| Pelanggan | `pelanggan` | `demo123` | `html/index.html` & `html/pesan.php` |
| Bagian Produksi | `produksi` | `demo123` | `html/admin.php` |
| Pemilik Usaha | `pemilik` | `demo123` | `html/pemilik.php` |

---

## Dokumentasi Tambahan

- [Dokumentasi Utama](../README.md)
- [Arsitektur Sistem](../docs/ARSITEKTUR.md)
- [Dokumentasi Database](../docs/DATABASE.md)
- [Dokumentasi API](../docs/API.md)
- [Panduan Pengguna](../docs/PANDUAN_PENGGUNA.md)
- [Changelog](../CHANGELOG.md)
