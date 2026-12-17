<?php require __DIR__ . '/../api/auth.php'; jaga('pelanggan'); ?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pemesanan &amp; Status Produksi — DapurLokal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="../css/base.css">
  <link rel="stylesheet" href="../css/pesan.css">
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
        <a href="pesan.php" class="nav-link active">Pemesanan &amp; Status</a>
        <a href="admin.php" class="nav-link">Stok &amp; Produksi</a>
        <a href="pemilik.php" class="nav-link">Rekap &amp; Laporan</a>
      </nav>
    </div>
  </header>

  <main class="page">
    <section class="mast">
      <div>
        <div class="mast-kicker">Pelanggan · Pemesanan &amp; Status Produksi</div>
        <h1>Buat pesanan &amp; pantau status produksi</h1>
      </div>
      <p class="mast-sub">Setiap pesanan masuk ke antrean produksi dan statusnya diperbarui secara langsung oleh bagian
        produksi.</p>
    </section>

    <div class="order-layout">
      <section class="sheet">
        <div class="sheet-head">
          <h2 class="sheet-title">Form Pemesanan</h2>
          <span class="sheet-note">Akun pelanggan</span>
        </div>
        <div class="sheet-body">
          <form id="ord-form">
            <div class="field">
              <label for="ord-customer">Nama Pelanggan / Usaha</label>
              <input type="text" id="ord-customer" class="input" placeholder="Contoh: Warung Bu Narti" required>
            </div>
            <div class="field">
              <label for="ord-prod">Bahan Baku Lokal</label>
              <select id="ord-prod" class="select" required></select>
            </div>
            <div class="field-grid-2">
              <div class="field">
                <label for="ord-qty">Jumlah Pesanan</label>
                <input type="number" id="ord-qty" class="input mono" min="1" max="50000" value="100" required>
              </div>
              <div class="field">
                <label for="ord-note">Catatan Produksi</label>
                <input type="text" id="ord-note" class="input" placeholder="Bersih sisik / giling halus">
              </div>
            </div>

            <div class="receipt">
              <div class="receipt-row">
                <span>Harga satuan</span>
                <span class="mono" id="rc-unit">Rp 0</span>
              </div>
              <div class="receipt-row">
                <span>Stok tersedia</span>
                <span class="mono" id="rc-stock">-</span>
              </div>
              <div class="receipt-row receipt-total">
                <span>Estimasi Total</span>
                <span id="rc-total">Rp 0</span>
              </div>
            </div>

            <button type="submit" class="btn btn-moss btn-full">Kirim Pesanan ke Produksi</button>
          </form>
        </div>
      </section>

      <section class="sheet">
        <div class="sheet-head">
          <h2 class="sheet-title">Status Produksi Pesanan</h2>
          <input type="text" id="ord-track-search" class="input input-compact"
            placeholder="Cari kode / nama / status..." aria-label="Cari kode, nama, atau status pesanan">
        </div>
        <div class="table-scroll">
          <table>
            <thead>
              <tr>
                <th>Kode</th>
                <th>Pelanggan</th>
                <th>Bahan &amp; Qty</th>
                <th>Total</th>
                <th>Status Produksi</th>
              </tr>
            </thead>
            <tbody id="ord-history-body"></tbody>
          </table>
        </div>
      </section>
    </div>
  </main>

  <div id="toast" class="toast"></div>
  <script src="../js/app.js"></script>
</body>

</html>