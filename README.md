# DapurLokal — Sistem Manajemen Stok & Produksi Bahan Baku Lokal

Aplikasi web berbasis **PHP**, **MySQL**, dan **JavaScript (Vanilla)** untuk mengelola pemesanan bahan baku lokal, stok bahan baku, proses produksi, serta rekap dan laporan bagi pemilik usaha.

---

## Fitur Utama Berdasarkan Peran

### 1. Pelanggan (`pelanggan`)
- **Katalog Bahan Baku** ([`html/index.html`](dapurlokal/dapurlokal/html/index.html)): Menjelajahi daftar bahan baku lokal, filter berdasarkan kategori (`Hasil Laut`, `Tepung & Umbi`, `Rempah & Cabai`, `Kelapa & Nira`), serta pencarian nama/asal bahan.
- **Pemesanan & Status Produksi** ([`html/pesan.php`](dapurlokal/dapurlokal/html/pesan.php)):
  - Mengisi **Nama Pelanggan / Usaha** secara bebas (tidak terkunci pada nama akun demo).
  - Memilih bahan baku, jumlah pesanan, serta catatan produksi dengan kalkulasi estimasi total dan cek stok tersedia secara langsung.
  - Memantau status pesanan secara real-time (`Menunggu`, `Diproduksi`, `Selesai`) beserta fitur pencarian riwayat pesanan.

### 2. Bagian Produksi & Stok (`produksi`)
- **Manajemen Bahan Baku** ([`html/admin.php`](dapurlokal/dapurlokal/html/admin.php)):
  - Menambah, mengubah (`nama`, `kategori`, `asal`, `harga`), menyesuaikan stok (`+ Stok` / `- Kurangi`), dan menghapus bahan baku (beserta relasi riwayat dan pesanannya dalam satu transaksi).
  - Indikator status stok otomatis (`Aman` vs `Menipis` jika stok <= 250).
- **Proses Produksi Pesanan**:
  - Memfilter dan mencari pesanan pelanggan.
  - **Mulai Produksi**: Mengurangi stok `bahan_baku` sesuai jumlah pesanan, mencatat ke `riwayat_produksi`, dan mengubah status menjadi `Diproduksi`.
  - **Tandai Selesai**: Mengubah status pesanan menjadi `Selesai` dan mencatat tahap `Selesai Produksi`.
  - Menghapus pesanan yang masih berstatus `Menunggu`.
- **Log Aktivitas**: Menampilkan 10 catatan terbaru perubahan stok dan aktivitas produksi.

### 3. Pemilik Usaha (`pemilik`)
- **Rekap & Laporan** ([`html/pemilik.php`](dapurlokal/dapurlokal/html/pemilik.php)):
  - Ringkasan KPI: total pesanan, produksi selesai, akumulasi bahan terpakai, dan total nilai pesanan.
  - Tabel **Rekap Pemakaian & Sisa Bahan Baku**, **Riwayat Produksi**, dan **Laporan Pesanan** dengan filter status.
  - **Export CSV** untuk data pesanan, rekap bahan, dan riwayat produksi, serta dukungan **Cetak Laporan** (`window.print()`).

---

## Struktur Direktori

```text
PAS RPL/
├── .gitignore
├── README.md
└── dapurlokal/
    └── dapurlokal/
        ├── .htaccess                 # Melindungi akses langsung ke database.sql
        ├── index.php                 # Redirect awal ke html/login.html
        ├── database.sql              # Skema tabel & data awal (akun demo + bahan baku)
        ├── api/
        │   ├── config.php            # Koneksi PDO MySQL (db: dapurlokal)
        │   ├── auth.php              # Manajemen sesi, idle timeout 30 menit, & guard peran jaga()
        │   └── api.php               # Endpoint JSON API & migrasi skema otomatis
        ├── css/
        │   ├── base.css              # Design tokens, layout, komponen tabel, tombol, toast
        │   ├── index.css             # Styling katalog beranda
        │   ├── login.css             # Styling halaman login & daftar
        │   ├── ops.css               # Styling halaman produksi & pemilik
        │   ├── pesan.css             # Styling halaman pemesanan
        │   └── style.css             # Stylesheet tema editorial alternatif
        ├── html/
        │   ├── login.html            # Halaman login & pendaftaran akun pelanggan
        │   ├── index.html            # Katalog bahan baku lokal
        │   ├── pesan.php             # Form pemesanan & status produksi (khusus pelanggan)
        │   ├── admin.php             # Stok & produksi (khusus produksi)
        │   └── pemilik.php           # Rekap & laporan (khusus pemilik)
        └── js/
            └── app.js                # Integrasi API, render UI, validasi, & export CSV
```

---

## Skema Database (`dapurlokal`)

Didefinisikan pada [`dapurlokal/dapurlokal/database.sql`](dapurlokal/dapurlokal/database.sql):

| Tabel | Keterangan |
| :--- | :--- |
| `users` | Menyimpan akun pengguna (`id`, `nama`, `username`, `password` hash, `role`: `pelanggan`, `produksi`, `pemilik`). |
| `bahan_baku` | Data bahan baku lokal (`id`, `nama`, `kategori`, `satuan`, `asal`, `harga`, `stok`). |
| `pesanan` | Data pesanan (`id`, `user_id`, `pelanggan`, `bahan_id`, `qty`, `catatan`, `total`, `status`, `created_at`). |
| `riwayat_produksi` | Log penambahan/pengurangan stok & tahap produksi (`id`, `pesanan_id`, `bahan_id`, `tahap`, `jumlah`, `sisa`, `waktu`). |

---

## Endpoint API (`api/api.php`)

Seluruh endpoint selain `?a=data` menggunakan metode `POST` dengan `Content-Type: application/json`:

- **Autentikasi**: `?a=daftar`, `?a=login`, `?a=logout`
- **Ambil Data**: `?a=data` (`GET`)
- **Pelanggan**: `?a=pesan`
- **Produksi**: `?a=bahan_tambah`, `?a=bahan_ubah`, `?a=bahan_stok`, `?a=bahan_hapus`, `?a=pesanan_hapus`, `?a=status`

---

## Keamanan & Validasi

- **Session Hardening** ([`api/auth.php`](dapurlokal/dapurlokal/api/auth.php)):
  - Cookie `httponly`, `samesite=Strict`, dan `use_strict_mode=1`.
  - Regenerasi session ID saat login (`session_regenerate_id(true)`) untuk mencegah session fixation.
  - Validasi User-Agent hash dan batas waktu tidak aktif (`BATAS_DIAM = 1800` detik / 30 menit).
  - Verifikasi role langsung dari database pada setiap request serta proteksi halaman server-side melalui fungsi `jaga($role)`.
- **Proteksi Query**: Menggunakan PDO Prepared Statements untuk seluruh query yang menerima input pengguna.
- **Proteksi Export CSV**: Sanitasi formula injection (`=`, `+`, `@`, `-`) pada fungsi `unduhCSV()` di [`js/app.js`](dapurlokal/dapurlokal/js/app.js).

---

## Cara Menjalankan (Laragon / Localhost)

1. Jalankan **Apache** dan **MySQL** di Laragon.
2. Pastikan konfigurasi database pada [`api/config.php`](dapurlokal/dapurlokal/api/config.php) sesuai dengan MySQL lokal Anda (default: host `127.0.0.1`, port `3306`, database `dapurlokal`, user `root`, password kosong).
3. Impor file [`database.sql`](dapurlokal/dapurlokal/database.sql) melalui phpMyAdmin atau MySQL CLI untuk membuat database, tabel, akun demo, dan data awal bahan baku.
4. Buka di browser:
   `http://localhost/PAS%20RPL/dapurlokal/dapurlokal/`

### Akun Demo

Password untuk semua akun demo adalah **`demo123`**:

| Peran | Username | Password |
| :--- | :--- | :--- |
| Pelanggan | `pelanggan` | `demo123` |
| Bagian Produksi | `produksi` | `demo123` |
| Pemilik Usaha | `pemilik` | `demo123` |
