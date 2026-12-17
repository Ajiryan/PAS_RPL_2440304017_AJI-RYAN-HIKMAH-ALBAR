<?php require __DIR__ . '/../api/auth.php'; jaga('produksi'); ?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Stok &amp; Bagian Produksi — DapurLokal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="../css/base.css">
  <link rel="stylesheet" href="../css/ops.css">
</head>

<body>
  <header class="topbar">
    <div class="topbar-inner">
      <a href="index.html" class="brand">
        <span class="brand-name">DapurLokal</span>
        <span class="brand-tag">Manajemen Produksi</span>
      </a>
      <nav class="nav-links" aria-label="Navigasi Utama">
        <a href="index.html" class="nav-link">Daftar Produk</a>
        <a href="pesan.php" class="nav-link">Pemesanan &amp; Status</a>
        <a href="admin.php" class="nav-link active">Stok &amp; Produksi</a>
        <a href="pemilik.php" class="nav-link">Rekap &amp; Laporan</a>
      </nav>
    </div>
  </header>

  <main class="page">
    <section class="mast">
      <div>
        <div class="mast-kicker">Bagian Produksi &amp; Stok</div>
        <h1>Stok bahan baku, pengurangan bahan &amp; status produksi</h1>
      </div>
    </section>

    <div class="kpi-bar">
      <div class="kpi">
        <div class="kpi-label">Jenis Bahan Baku</div>
        <div class="kpi-val" id="k-items">0</div>
      </div>
      <div class="kpi">
        <div class="kpi-label">Stok Menipis</div>
        <div class="kpi-val" id="k-low">0</div>
      </div>
      <div class="kpi">
        <div class="kpi-label">Sedang Diproduksi</div>
        <div class="kpi-val" id="k-proc">0</div>
      </div>
      <div class="kpi">
        <div class="kpi-label">Total Nilai Pesanan</div>
        <div class="kpi-val" id="k-omzet">Rp 0</div>
      </div>
    </div>

    <div class="admin-grid">
      <section class="sheet">
        <div class="sheet-head">
          <h2 class="sheet-title">Tambah Bahan Baku Lokal</h2>
          <span class="sheet-note">Masuk stok &amp; katalog</span>
        </div>
        <div class="sheet-body">
          <form id="adm-add-form">
            <div class="field">
              <label for="adm-name">Nama Bahan Baku Lokal</label>
              <input type="text" id="adm-name" class="input" placeholder="Contoh: Udang Segar Tambak" required>
            </div>
            <div class="field-grid-2">
              <div class="field">
                <label for="adm-cat">Kategori</label>
                <select id="adm-cat" class="select">
                  <option value="Hasil Laut">Hasil Laut</option>
                  <option value="Tepung &amp; Umbi">Tepung &amp; Umbi</option>
                  <option value="Rempah &amp; Cabai">Rempah &amp; Cabai</option>
                  <option value="Kelapa &amp; Nira">Kelapa &amp; Nira</option>
                </select>
              </div>
              <div class="field">
                <label for="adm-unit">Satuan</label>
                <select id="adm-unit" class="select">
                  <option value="g">g</option>
                  <option value="kg">kg</option>
                  <option value="ml">ml</option>
                  <option value="ikat">ikat</option>
                </select>
              </div>
            </div>
            <div class="field-grid-2">
              <div class="field">
                <label for="adm-stock">Stok Awal</label>
                <input type="number" id="adm-stock" class="input mono" min="1" value="1000" required>
              </div>
              <div class="field">
                <label for="adm-price">Harga / Satuan (Rp)</label>
                <input type="number" id="adm-price" class="input mono" min="1" value="20" required>
              </div>
            </div>
            <div class="field">
              <label for="adm-origin">Asal Bahan Lokal</label>
              <input type="text" id="adm-origin" class="input" placeholder="Contoh: Nelayan pesisir lokal">
            </div>
            <button type="submit" class="btn btn-moss btn-full">+ Simpan Bahan Baku</button>
            <button type="reset" class="btn btn-ghost btn-full" hidden>Batal Ubah</button>
          </form>
        </div>
      </section>

      <div>
        <section class="sheet">
          <div class="sheet-head">
            <h2 class="sheet-title">Stok Bahan Baku &amp; Penyesuaian</h2>
            <span class="sheet-note">Tambah / kurangi stok / hapus</span>
          </div>
          <div class="table-scroll">
            <table>
              <thead>
                <tr>
                  <th>Bahan Baku</th>
                  <th>Sisa Stok</th>
                  <th>Harga</th>
                  <th>Status</th>
                  <th>Atur Stok</th>
                </tr>
              </thead>
              <tbody id="adm-stock-body"></tbody>
            </table>
          </div>
        </section>

        <section class="sheet">
          <div class="sheet-head">
            <h2 class="sheet-title">Status Produksi &amp; Pengurangan Bahan</h2>
            <div class="btn-row">
              <input type="text" id="adm-search-ord" class="input input-compact" placeholder="Cari kode / pelanggan..."
                aria-label="Cari kode atau nama pelanggan">
              <button type="button" class="cat-pill active" data-st="Semua"
                onclick="setAdminStatusFilter('Semua')">Semua</button>
              <button type="button" class="cat-pill" data-st="Menunggu"
                onclick="setAdminStatusFilter('Menunggu')">Menunggu</button>
              <button type="button" class="cat-pill" data-st="Diproduksi"
                onclick="setAdminStatusFilter('Diproduksi')">Diproduksi</button>
              <button type="button" class="cat-pill" data-st="Selesai"
                onclick="setAdminStatusFilter('Selesai')">Selesai</button>
            </div>
          </div>
          <div class="table-scroll">
            <table>
              <thead>
                <tr>
                  <th>Kode</th>
                  <th>Pelanggan</th>
                  <th>Bahan &amp; Qty</th>
                  <th>Status</th>
                  <th>Aksi Produksi</th>
                </tr>
              </thead>
              <tbody id="adm-orders-body"></tbody>
            </table>
          </div>
        </section>
      </div>
    </div>

    <section class="sheet">
      <div class="sheet-head">
        <h2 class="sheet-title">Log Pengurangan Bahan &amp; Aktivitas Produksi</h2>
        <span class="sheet-note">10 catatan terbaru</span>
      </div>
      <div class="table-scroll">
        <table>
          <thead>
            <tr>
              <th>Jam</th>
              <th>Kode</th>
              <th>Tahap &amp; Bahan</th>
              <th>Perubahan &amp; Sisa Stok</th>
            </tr>
          </thead>
          <tbody id="adm-history-body"></tbody>
        </table>
      </div>
    </section>
  </main>

  <div id="toast" class="toast"></div>
  <script src="../js/app.js"></script>
</body>

</html>