# Dokumentasi Database — DapurLokal

Database MySQL/MariaDB bernama **`dapurlokal`** didefinisikan di [`dapurlokal/dapurlokal/database.sql`](../dapurlokal/dapurlokal/database.sql) dan diakses melalui PDO pada [`dapurlokal/dapurlokal/api/config.php`](../dapurlokal/dapurlokal/api/config.php).

---

## Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    users ||--o{ pesanan : membuat
    bahan_baku ||--o{ pesanan : dipesan
    bahan_baku ||--o{ riwayat_produksi : dicatat
    pesanan ||--o{ riwayat_produksi : menghasilkan

    users {
        int id PK
        varchar nama
        varchar username UK
        varchar password
        enum role
    }
    bahan_baku {
        int id PK
        varchar nama
        varchar kategori
        varchar satuan
        varchar asal
        int harga
        int stok
    }
    pesanan {
        int id PK
        int user_id FK
        varchar pelanggan
        int bahan_id FK
        int qty
        varchar catatan
        int total
        enum status
        timestamp created_at
    }
    riwayat_produksi {
        int id PK
        int pesanan_id FK
        int bahan_id FK
        varchar tahap
        int jumlah
        int sisa
        timestamp waktu
    }
```

---

## Detail Struktur Tabel

### 1. `users`
Menyimpan akun pengguna dan perannya.

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT AUTO_INCREMENT` | Primary key |
| `nama` | `VARCHAR(100) NOT NULL` | Nama tampilan pengguna |
| `username` | `VARCHAR(50) NOT NULL UNIQUE` | Username unik untuk login |
| `password` | `VARCHAR(255) NOT NULL` | Hash password (`password_hash` PHP) |
| `role` | `ENUM('pelanggan','produksi','pemilik') NOT NULL` | Peran akses pengguna |

### 2. `bahan_baku`
Menyimpan katalog bahan baku lokal dan stok berjalan.

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT AUTO_INCREMENT` | Primary key |
| `nama` | `VARCHAR(100) NOT NULL` | Nama bahan baku |
| `kategori` | `VARCHAR(50)` | Kategori (misal: `Hasil Laut`, `Tepung & Umbi`, `Rempah & Cabai`, `Kelapa & Nira`) |
| `satuan` | `VARCHAR(10) NOT NULL` | Satuan stok (`g`, `kg`, `ml`, `ikat`) |
| `asal` | `VARCHAR(100)` | Sumber / produsen lokal |
| `harga` | `INT NOT NULL` | Harga per satuan dalam Rupiah |
| `stok` | `INT NOT NULL` | Jumlah stok tersedia saat ini |

### 3. `pesanan`
Menyimpan pesanan pelanggan yang masuk ke antrean produksi.

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT AUTO_INCREMENT` | Primary key (ditampilkan sebagai `ORD-<id>`) |
| `user_id` | `INT NOT NULL` | Foreign key ke `users(id)` |
| `pelanggan` | `VARCHAR(100) NOT NULL` | Nama pelanggan/usaha yang diketik pada form pemesanan |
| `bahan_id` | `INT NOT NULL` | Foreign key ke `bahan_baku(id) ON DELETE CASCADE` |
| `qty` | `INT NOT NULL` | Jumlah pesanan |
| `catatan` | `VARCHAR(200)` | Catatan produksi opsional |
| `total` | `INT NOT NULL` | Total harga (`qty * harga`) |
| `status` | `ENUM('Menunggu','Diproduksi','Selesai')` | Status produksi (default: `'Menunggu'`) |
| `created_at` | `TIMESTAMP DEFAULT CURRENT_TIMESTAMP` | Waktu pembuatan pesanan |

### 4. `riwayat_produksi`
Mencatat setiap perubahan stok manual maupun pengurangan stok saat proses produksi.

| Kolom | Tipe | Keterangan |
| :--- | :--- | :--- |
| `id` | `INT AUTO_INCREMENT` | Primary key |
| `pesanan_id` | `INT NULL` | Foreign key ke `pesanan(id) ON DELETE CASCADE` (`NULL` untuk penyesuaian stok manual) |
| `bahan_id` | `INT NULL` | Foreign key ke `bahan_baku(id) ON DELETE CASCADE` (`NULL` untuk tahap `Selesai Produksi`) |
| `tahap` | `VARCHAR(50) NOT NULL` | Nama aktivitas (`Penambahan Stok`, `Pengurangan Stok`, `Mulai Produksi`, `Selesai Produksi`) |
| `jumlah` | `INT NOT NULL` | Selisih perubahan stok (positif untuk tambah, negatif untuk kurang) |
| `sisa` | `INT NOT NULL` | Sisa stok setelah perubahan |
| `waktu` | `TIMESTAMP DEFAULT CURRENT_TIMESTAMP` | Waktu pencatatan |

---

## Migrasi Otomatis & Proteksi

- **Fungsi `migrasi(PDO $db)`** di [`api/api.php`](../dapurlokal/dapurlokal/api/api.php): Secara otomatis memastikan kolom `pelanggan` dan `bahan_id` tersedia pada tabel `pesanan` serta membersihkan tabel lama (`resep`, `produk`) apabila database masih memakai skema versi sebelumnya.
- **Proteksi file SQL**: File [`.htaccess`](../dapurlokal/dapurlokal/.htaccess) memblokir akses HTTP langsung ke `database.sql` dengan aturan `Require all denied`.
