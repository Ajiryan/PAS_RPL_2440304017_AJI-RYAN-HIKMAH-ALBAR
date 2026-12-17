# Paket Pengumpulan PAS RPL 2026 — `2440304017`

- **Nama:** Aji Ryan Hikmah Albar
- **NPM:** `2440304017`
- **Proyek:** Nomor 17 — Sistem Manajemen Produksi Makanan Lokal (*DapurLokal*)
- **Tema:** Tema 4 — Technopreneurship dan Usaha
- **Program Studi:** Sarjana Teknik Komputer, Fakultas Teknik, Universitas Borneo Tarakan
- **Repositori GitHub:** `https://github.com/Ajiryan/PAS_RPL_2440304017_AJI-RYAN-HIKMAH-ALBAR`

---

## Struktur Folder Pengumpulan

| Folder / File | Isi |
| :--- | :--- |
| `01_LAPORAN/` | `2440304017_Aji Ryan Hikmah Albar_PAS.docx` dan `.pdf` — Laporan lengkap (Ringkasan, BAB I–VII, Daftar Pustaka, Lampiran, 5 diagram UML, dan tangkapan layar uji) |
| `02_REQUIREMENT/` | `REQUIREMENT_AND_CHARTER` — Project Charter (Lampiran A), Pemangku Kepentingan (Lampiran B), 8 FR dan 4 NFR (Lampiran C) |
| `03_UML_ARSITEKTUR/` | `UML_DAN_ARSITEKTUR` + 5 gambar diagram `.png` (Use Case, Activity, Sequence, ERD, Arsitektur) |
| `04_PRODUK_SOURCE/` | Folder `dapurlokal/` (kode sumber PHP, HTML, CSS, JavaScript, `database.sql`) dan `README.md` cara menjalankan |
| `05_TEST_EVIDENCE/` | `PENGUJIAN_DAN_TRACEABILITY` — 15 kasus uji (14 PASS, 1 FAIL) dan matriks keterlacakan + 12 tangkapan layar bukti (`EV-01` s.d. `EV-12`) |
| `06_RISK_MAINTENANCE/` | `RISIKO_DAN_CHANGE_REQUEST` — 4 risiko utama (Lampiran F) dan Change Request `CR-01` (Lampiran G) |
| `07_GIT_EVIDENCE/` | `GIT_LOG_DAN_KONTRIBUSI` — Log kontribusi dan panduan bukti repositori (Lampiran H) |
| `08_PRESENTASI/` | `SLIDE_PRESENTASI_OUTLINE` — Kerangka 6 bagian, skenario demo, dan persiapan tanya jawab |
| `09_REFLEKSI/` | `REFLEKSI_INDIVIDU` — Refleksi individu mahasiswa (Lampiran I) |

Setiap dokumen `.docx` tersedia pula dalam `.pdf`.

---

## Ringkasan Capaian

- 8 kebutuhan fungsional (FR-01 s.d. FR-08) dan 4 nonfungsional (NFR-01 s.d. NFR-04).
- 5 diagram desain: Use Case, Activity, Sequence, ERD (4 tabel), Arsitektur 3 lapis.
- 15 kasus uji: **14 PASS**, **1 FAIL** (TC-14 → cacat terbuka DEF-01, tata letak seluler 390 px).
- 4 risiko utama (R-01 s.d. R-04) dan 1 permintaan perubahan (CR-01).
- Penggunaan AI diakui secara terbuka pada subbab 6.4 laporan.

---

## Dokumentasi Tambahan

- [Cara Menjalankan Aplikasi](dapurlokal/dapurlokal/README.md) — Prasyarat Laragon, impor `database.sql`, dan akun demo.
- [Arsitektur Sistem](docs/ARSITEKTUR.md) — Alur aplikasi, otorisasi peran, keamanan sesi (`auth.php`), dan struktur frontend.
- [Dokumentasi Database](docs/DATABASE.md) — ERD, detail tabel, relasi `ON DELETE CASCADE`, dan migrasi otomatis.
- [Dokumentasi API](docs/API.md) — Spesifikasi endpoint `api/api.php?a=...`, payload JSON, validasi, dan kode HTTP.
- [Panduan Pengguna](docs/PANDUAN_PENGGUNA.md) — Petunjuk penggunaan untuk pelanggan, bagian produksi, dan pemilik usaha.
- [Changelog](CHANGELOG.md) — Catatan perubahan proyek.

