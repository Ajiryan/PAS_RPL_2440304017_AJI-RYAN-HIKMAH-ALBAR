# Changelog — DapurLokal

Seluruh perubahan penting pada proyek **DapurLokal** dicatat pada dokumen ini.

---

## [Terbaru] — Dokumentasi & Refactor Halaman Operasional

### Ditambahkan

- Dokumentasi proyek lengkap: `README.md`, `CHANGELOG.md`, serta folder `docs/` (`ARSITEKTUR.md`, `DATABASE.md`, `API.md`, `PANDUAN_PENGGUNA.md`).
- Modul keamanan sesi server-side [`api/auth.php`](dapurlokal/api/auth.php) dengan idle timeout 30 menit, validasi User-Agent hash, regenerasi session ID, dan fungsi penjaga peran `jaga()`.
- Halaman beranda (`html/index.html`) kini menjadi halaman pertama (`index.php` -> `html/index.html`) dengan tombol **Login** di pojok kanan atas header serta dukungan katalog publik untuk pengunjung sebelum login.
- Halaman operasional berbasis PHP: `html/pesan.php`, `html/admin.php`, dan `html/pemilik.php`.
- Migrasi skema otomatis `migrasi()` di `api/api.php` untuk kompatibilitas database lama.

### Diubah

- Input **Nama Pelanggan / Usaha** pada halaman pemesanan kini dapat diketik langsung oleh pelanggan dan disimpan pada kolom `pesanan.pelanggan`.
- Alur pemesanan dan pengurangan stok diarahkan langsung ke tabel `bahan_baku` tanpa memerlukan tabel `produk` dan `resep`.
- Penghapusan bahan baku (`?a=bahan_hapus`) kini membersihkan relasi di `riwayat_produksi` dan `pesanan` dalam transaksi database, serta skema `database.sql` diperbarui dengan `ON DELETE CASCADE`.
- Penyesuaian tampilan dan validasi stok pada menu Stok & Produksi serta perbaikan lint HTML/PHP.

### Dihapus

- Form **Tambah Produk Makanan**, **Resep**, dan **Daftar Produk & Resep** beserta endpoint `produk_*` dan `resep_*`.
- File `*.zip` dikecualikan dari repositori melalui `.gitignore`.
