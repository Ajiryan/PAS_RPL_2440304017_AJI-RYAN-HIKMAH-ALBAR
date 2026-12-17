# Dokumentasi API — DapurLokal

Seluruh permintaan API ditangani oleh [`dapurlokal/api/api.php`](../dapurlokal/api/api.php) dengan format respons JSON.

- **Method**:
  - `GET` untuk `?a=data`
  - `POST` dengan header `Content-Type: application/json` untuk seluruh endpoint lainnya (selain itu mengembalikan `405 Permintaan tidak valid`).
- **Autentikasi**: Selain `daftar`, `login`, `logout`, dan `data` (katalog publik), pengguna harus memiliki sesi login aktif (jika tidak, mengembalikan `401 Silakan login`).

---

## 1. Autentikasi

### `POST ?a=daftar`

Mendaftarkan akun baru dengan peran default `pelanggan`.

- **Body JSON**:

  ```json
  {
    "nama": "Warung Bu Narti",
    "username": "bunarti",
    "password": "password123"
  }
  ```

- **Validasi**: `nama` & `username` wajib diisi, `username` belum terdaftar, `password` minimal 6 karakter.
- **Response (`200`)**: `{ "ok": true }`

### `POST ?a=login`

Memverifikasi kredensial dan membuat sesi PHP aman.

- **Body JSON**:

  ```json
  {
    "username": "produksi",
    "password": "demo123"
  }
  ```

- **Response (`200`)**: `{ "role": "produksi" }`
- **Error (`400`)**: `{ "error": "Username atau password salah" }`

### `POST ?a=logout`

Menghancurkan sesi dan menghapus cookie sesi.

- **Response (`200`)**: `{ "ok": true }`

---

## 2. Pengambilan Data

### `GET ?a=data`

Mengambil data sesuai peran pengguna yang sedang login.

- **Response (`200`)**:

  ```json
  {
    "user": { "id": 1, "nama": "Pelanggan", "username": "pelanggan", "role": "pelanggan" },
    "bahan": [ ... ],
    "pesanan": [ ... ],
    "riwayat": [ ... ]
  }
  ```

- **Catatan Akses**:
  - Pengunjung yang belum login menerima `user: null`, daftar `bahan` katalog publik, serta `pesanan: []` dan `riwayat: []`.
  - Peran `pelanggan` hanya menerima `pesanan` miliknya sendiri dan `riwayat` dikembalikan sebagai array kosong `[]`.
  - Peran `produksi` dan `pemilik` menerima seluruh `pesanan` dan `riwayat`.

---

## 3. Pemesanan (Peran: `pelanggan`)

### `POST ?a=pesan`

Membuat pesanan bahan baku baru dengan status awal `Menunggu`.

- **Body JSON**:

  ```json
  {
    "pelanggan": "Warung Bu Narti",
    "bahan_id": 1,
    "qty": 100,
    "catatan": "Giling halus"
  }
  ```

- **Validasi**: `pelanggan` wajib diisi, `bahan_id` harus ada di `bahan_baku`, `qty` antara `1` sampai `50000`.
- **Response (`200`)**: `{ "ok": true }`

---

## 4. Stok & Produksi (Peran: `produksi`)

### `POST ?a=bahan_tambah`

Menambahkan bahan baku baru ke tabel `bahan_baku`.

- **Body JSON**:

  ```json
  {
    "nama": "Udang Segar Tambak",
    "kategori": "Hasil Laut",
    "satuan": "g",
    "asal": "Tambak pesisir lokal",
    "harga": 95,
    "stok": 4000
  }
  ```

### `POST ?a=bahan_ubah`

Mengubah informasi bahan baku (`nama`, `kategori`, `asal`, `harga`). Kolom `stok` dan `satuan` tidak diubah agar riwayat tetap konsisten.

- **Body JSON**: `{ "id": 1, "nama": "...", "kategori": "...", "asal": "...", "harga": 125 }`

### `POST ?a=bahan_stok`

Menambah atau mengurangi stok bahan baku secara transaksional (`SELECT ... FOR UPDATE`) dan mencatat ke `riwayat_produksi`.

- **Body JSON**: `{ "id": 1, "delta": 500 }` (positif untuk tambah, negatif untuk kurangi).
- **Validasi**: `delta` tidak boleh `0`; pengurangan stok ditolak jika stok saat ini sudah `0`.

### `POST ?a=bahan_hapus`

Menghapus bahan baku beserta data terkait di `riwayat_produksi` dan `pesanan` dalam satu transaksi database.

- **Body JSON**: `{ "id": 1 }`

### `POST ?a=pesanan_hapus`

Menghapus pesanan yang masih berstatus `Menunggu`.

- **Body JSON**: `{ "id": 10 }`

### `POST ?a=status`

Memajukan status pesanan:

- `Menunggu` → `Diproduksi`: Mengecek kecukupan stok bahan baku, mengurangi `bahan_baku.stok` sebanyak `qty`, dan mencatat tahap `Mulai Produksi`.
- `Diproduksi` → `Selesai`: Mengubah status menjadi `Selesai` dan mencatat tahap `Selesai Produksi`.
- **Body JSON**: `{ "id": 10 }`

---

## Kode Error Umum

| Status HTTP | Keterangan |
| :--- | :--- |
| `400` | Input tidak valid, stok kurang, atau constraint database (`23000`) |
| `401` | Sesi belum login atau sudah kedaluwarsa (`Silakan login`) |
| `403` | Peran akun tidak memiliki izin untuk aksi tersebut (`Akses ditolak`) |
| `404` | Parameter aksi `?a=` tidak dikenal |
| `405` | Metode HTTP bukan `POST` atau `Content-Type` bukan `application/json` |
| `500` | Kesalahan koneksi atau query database |
