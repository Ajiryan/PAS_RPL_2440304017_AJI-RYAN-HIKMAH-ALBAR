# Panduan Pengguna — DapurLokal

Panduan ini menjelaskan alur penggunaan aplikasi **DapurLokal** untuk setiap peran pengguna.

---

## 1. Login & Pendaftaran Akun

1. Buka beranda [`html/index.html`](../dapurlokal/html/index.html), lalu klik tombol **Login** di pojok kanan atas header (atau buka langsung [`html/login.html`](../dapurlokal/html/login.html)).
2. Untuk masuk menggunakan akun yang sudah ada, masukkan **Username** dan **Password**, lalu klik **Masuk**.
3. Untuk membuat akun pelanggan baru:
   - Klik tautan **Belum punya akun? Daftar pelanggan**.
   - Isi **Nama**, **Username**, dan **Password** (minimal 6 karakter), lalu klik **Daftar**.

---

## 2. Panduan Pelanggan

1. Setelah login, Anda diarahkan ke **Daftar Produk / Katalog Bahan Baku** ([`html/index.html`](../dapurlokal/html/index.html)).
2. Gunakan kolom pencarian atau tombol kategori (`Semua`, `Hasil Laut`, `Tepung & Umbi`, `Rempah & Cabai`, `Kelapa & Nira`) untuk mencari bahan baku.
3. Klik **Pesan →** pada kartu bahan baku atau buka menu **Pemesanan & Status** ([`html/pesan.php`](../dapurlokal/html/pesan.php)).
4. Pada **Form Pemesanan**:
   - Ketik **Nama Pelanggan / Usaha** (misalnya: `Warung Bu Narti`).
   - Pilih **Bahan Baku Lokal** dan isi **Jumlah Pesanan** (`1` – `50000`).
   - Tambahkan **Catatan Produksi** jika diperlukan.
   - Periksa ringkasan **Harga satuan**, **Stok tersedia**, dan **Estimasi Total**, lalu klik **Kirim Pesanan ke Produksi**.
5. Pantau progres pesanan pada tabel **Status Produksi Pesanan** (`Menunggu` → `Diproduksi` → `Selesai`).

---

## 3. Panduan Bagian Produksi & Stok

Buka halaman **Stok & Produksi** ([`html/admin.php`](../dapurlokal/html/admin.php)):

- **Menambah Bahan Baku Baru**: Isi form **Tambah Bahan Baku Lokal** di panel kiri dan klik **+ Simpan Bahan Baku**.
- **Mengubah Data Bahan Baku**: Klik tombol **Ubah** pada baris bahan di tabel stok, edit data pada form, lalu klik **Simpan Perubahan** (atau **Batal Ubah** untuk membatalkan).
- **Menyesuaikan Stok**: Isi angka penyesuaian di kolom **Atur Stok**, lalu klik **+ Stok** untuk menambah atau **- Kurangi** untuk mengurangi.
- **Menghapus Bahan Baku**: Klik **Hapus** pada baris bahan baku dan konfirmasi dialog penghapusan.
- **Memproses Pesanan**:
  - Pada tabel **Status Produksi & Pengurangan Bahan**, gunakan filter status (`Semua`, `Menunggu`, `Diproduksi`, `Selesai`) atau kotak pencarian.
  - Klik **Mulai Produksi** pada pesanan berstatus `Menunggu` (stok bahan baku akan otomatis berkurang).
  - Klik **Tandai Selesai** pada pesanan berstatus `Diproduksi`.
- **Log Aktivitas**: Panel **Log Pengurangan Bahan & Aktivitas Produksi** menampilkan 10 catatan mutasi stok dan produksi terbaru.

---

## 4. Panduan Pemilik Usaha

Buka halaman **Rekap & Laporan** ([`html/pemilik.php`](../dapurlokal/html/pemilik.php)):

- **Ringkasan KPI**: Memantau total pesanan, jumlah produksi selesai, akumulasi unit bahan terpakai, dan total nilai pesanan.
- **Rekap & Riwayat**: Memeriksa tabel **Rekap Pemakaian & Sisa Bahan Baku** serta **Riwayat Produksi**.
- **Filter Laporan Pesanan**: Menyaring daftar pesanan berdasarkan status (`Semua`, `Menunggu`, `Diproduksi`, `Selesai`).
- **Export & Cetak**:
  - Klik **Export Pesanan**, **Export Bahan**, atau **Export Riwayat** untuk mengunduh file `.csv` siap buka di Excel/Spreadsheet.
  - Klik **Cetak Laporan** untuk mencetak laporan atau menyimpannya sebagai PDF melalui dialog cetak browser.
