# Arsitektur Sistem — DapurLokal

Dokumen ini menjelaskan arsitektur aplikasi **DapurLokal**, alur otorisasi per peran, serta interaksi antara frontend (`html/` + `js/app.js`) dan backend (`api/`).

---

## Gambaran Umum

DapurLokal menggunakan pola **Single-Page-per-Role** dengan backend PHP prosedural-modular dan database MySQL/MariaDB via PDO:

- **Entry point** ([`index.php`](../dapurlokal/index.php)): Mengarahkan pengunjung langsung ke beranda `html/index.html`.
- **Halaman publik/katalog**: [`html/index.html`](../dapurlokal/html/index.html) (beranda dengan tombol **Login** di pojok kanan atas header) dan [`html/login.html`](../dapurlokal/html/login.html).
- **Halaman operasional terproteksi PHP**: [`html/pesan.php`](../dapurlokal/html/pesan.php), [`html/admin.php`](../dapurlokal/html/admin.php), dan [`html/pemilik.php`](../dapurlokal/html/pemilik.php) memanggil `jaga($role)` di baris pertama sebelum HTML dikirim ke browser.
- **Satu endpoint terpusat**: [`api/api.php`](../dapurlokal/api/api.php) melayani pengambilan data (`?a=data`) dan seluruh aksi mutasi (`POST` JSON) melalui parameter query `?a=`.

---

## Alur Navigasi & Otorisasi Peran

```mermaid
flowchart TD
    A["index.php → html/index.html (Beranda)"] -->|Klik Login| B["html/login.html → api/api.php?a=login"]
    B -->|Set sesi PHP via mulai_sesi| C["html/index.html (Katalog + Menu Peran)"]
    C -->|role = pelanggan| D["html/pesan.php (jaga('pelanggan'))"]
    C -->|role = produksi| E["html/admin.php (jaga('produksi'))"]
    C -->|role = pemilik| F["html/pemilik.php (jaga('pemilik'))"]
    D & E & F -->|Fetch JSON| G["api/api.php?a=..."]
    G -->|Validasi user_aktif & peran| H[(MySQL: dapurlokal)]
```

### Keamanan Sesi ([`api/auth.php`](../dapurlokal/api/auth.php))

1. **Cookie & Session Mode**:
   - `session.use_strict_mode = 1`
   - Cookie diset `httponly = true`, `samesite = Strict`, dan `secure` mengikuti HTTPS.
   - Header `Cache-Control: no-store` mencegah cache browser menyimpan halaman sensitif.
2. **Pencegahan Session Fixation & Hijacking**:
   - `mulai_sesi(int $id)` menjalankan `session_regenerate_id(true)` saat login.
   - Menyimpan hash `sha256` dari `HTTP_USER_AGENT` di `$_SESSION['agen']` dan mengeceknya di setiap request.
3. **Idle Timeout**:
   - Konstanta `BATAS_DIAM = 1800` detik (30 menit). Jika melebihi batas, `hapus_sesi()` dijalankan otomatis.
4. **Verifikasi Peran Server-Side**:
   - `user_aktif()` selalu membaca ulang kolom `id, nama, username, role` dari tabel `users` berdasarkan `$_SESSION['uid']`.
   - `jaga(string $role)` mengarahkan ke `login.html` jika belum login, atau ke halaman default peran (`HALAMAN[$u['role']]`) jika role tidak cocok.

---

## Arsitektur Frontend ([`js/app.js`](../dapurlokal/js/app.js))

Frontend berjalan tanpa framework tambahan dengan pola reactive sederhana berbasis state:

1. **Helper Komunikasi (`api` & `aksi`)**:
   - `api(a, data)` mengirim `GET` (untuk `data`) atau `POST` JSON ke `../api/api.php?a=`. Jika status HTTP `401`, pengguna otomatis diarahkan ke `login.html`.
   - `aksi(a, data, pesan)` memanggil `api()`, memuat ulang seluruh state via `muat()`, dan menampilkan notifikasi toast (`notify()`).
2. **Sinkronisasi Navigasi & Peran**:
   - Saat `DOMContentLoaded`, `app.js` memanggil `api('data')`, menyaring tautan `.nav-links` agar hanya menampilkan halaman yang sesuai peran pengguna, dan menambahkan tombol `Logout (Nama)`.
3. **Render Bersyarat per Halaman**:
   - `#home-raw-grid` → render katalog & filter kategori di `index.html`.
   - `#ord-form` → render dropdown bahan baku, kalkulasi struk (`struk()`), dan tabel status pesanan di `pesan.php`.
   - `#adm-add-form` → render KPI, tabel stok bahan baku, antrean pesanan, mode edit bahan (`modeUbah` / `ubahBahan`), dan 10 log produksi terbaru di `admin.php`.
   - `#own-recap-body` → render KPI pemilik, rekap pemakaian bahan, riwayat produksi, laporan pesanan, dan export CSV (`unduhCSV`) di `pemilik.php`.
