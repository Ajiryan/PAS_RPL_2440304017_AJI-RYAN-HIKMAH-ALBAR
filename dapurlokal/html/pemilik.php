<?php require __DIR__ . '/../api/auth.php'; jaga('pemilik'); ?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rekap Bahan, Riwayat &amp; Laporan Pesanan — DapurLokal</title>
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
        <a href="admin.php" class="nav-link">Stok &amp; Produksi</a>
        <a href="pemilik.php" class="nav-link active">Rekap &amp; Laporan</a>
      </nav>
    </div>
  </header>

  <main class="page">
    <section class="mast">
      <div>
        <div class="mast-kicker">Pemilik Usaha · Rekap Bahan, Riwayat &amp; Laporan</div>
        <h1>Evaluasi pemakaian bahan &amp; laporan pesanan</h1>
      </div>
      <div class="btn-row">
        <button type="button" class="btn btn-ghost btn-sm" onclick="exportOrdersCSV()">Export Pesanan</button>
        <button type="button" class="btn btn-ghost btn-sm" onclick="exportBahanCSV()">Export Bahan</button>
        <button type="button" class="btn btn-ghost btn-sm" onclick="exportRiwayatCSV()">Export Riwayat</button>
        <button type="button" class="btn btn-moss btn-sm" onclick="window.print()">Cetak Laporan</button>
      </div>
    </section>

    <div class="kpi-bar">
      <div class="kpi">
        <div class="kpi-label">Total Pesanan</div>
        <div class="kpi-val" id="ow-k-orders">0</div>
      </div>
      <div class="kpi">
        <div class="kpi-label">Produksi Selesai</div>
        <div class="kpi-val" id="ow-k-done">0</div>
      </div>
      <div class="kpi">
        <div class="kpi-label">Akumulasi Bahan Terpakai</div>
        <div class="kpi-val" id="ow-k-used">0 unit</div>
      </div>
      <div class="kpi">
        <div class="kpi-label">Total Nilai Pesanan</div>
        <div class="kpi-val" id="ow-k-omzet">Rp 0</div>
      </div>
    </div>

    <div class="owner-grid">
      <section class="sheet">
        <div class="sheet-head">
          <h2 class="sheet-title">Rekap Pemakaian &amp; Sisa Bahan Baku</h2>
          <span class="sheet-note">Per bahan baku lokal</span>
        </div>
        <div class="table-scroll">
          <table>
            <thead>
              <tr>
                <th>Bahan Baku</th>
                <th>Total Terpakai</th>
                <th>Sisa Stok</th>
              </tr>
            </thead>
            <tbody id="own-recap-body"></tbody>
          </table>
        </div>
      </section>

      <section class="sheet">
        <div class="sheet-head">
          <h2 class="sheet-title">Riwayat Produksi</h2>
          <span class="sheet-note">Jejak proses &amp; stok</span>
        </div>
        <div class="table-scroll">
          <table>
            <thead>
              <tr>
                <th>ID</th>
                <th>Jam</th>
                <th>Bahan &amp; Pesanan</th>
                <th>Tahap</th>
                <th>Jumlah</th>
              </tr>
            </thead>
            <tbody id="own-history-body"></tbody>
          </table>
        </div>
      </section>
    </div>

    <section class="sheet">
      <div class="sheet-head">
        <h2 class="sheet-title">Laporan Pesanan</h2>
        <div class="btn-row">
          <button type="button" class="cat-pill active" data-own-st="Semua"
            onclick="setOwnerStatusFilter('Semua')">Semua</button>
          <button type="button" class="cat-pill" data-own-st="Menunggu"
            onclick="setOwnerStatusFilter('Menunggu')">Menunggu</button>
          <button type="button" class="cat-pill" data-own-st="Diproduksi"
            onclick="setOwnerStatusFilter('Diproduksi')">Diproduksi</button>
          <button type="button" class="cat-pill" data-own-st="Selesai"
            onclick="setOwnerStatusFilter('Selesai')">Selesai</button>
        </div>
      </div>
      <div class="table-scroll">
        <table>
          <thead>
            <tr>
              <th>Kode</th>
              <th>Pelanggan</th>
              <th>Bahan Baku</th>
              <th>Jumlah</th>
              <th>Total</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody id="own-report-body"></tbody>
        </table>
      </div>
    </section>
  </main>

  <div id="toast" class="toast"></div>
  <script src="../js/app.js"></script>
</body>

</html>