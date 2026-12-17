// DapurLokal: frontend yang terhubung ke backend PHP (api/api.php)
let state, filter = 'Semua', homeCat = 'Semua', toastTimer;
const $ = (id) => document.getElementById(id);
const rp = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID');
const halaman = location.pathname.split('/').pop();

async function api(a, data) {
  const res = await fetch('../api/api.php?a=' + a, data === undefined ? {} : {
    method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data)
  });
  const hasil = await res.json().catch(() => ({ error: 'Server PHP bermasalah' }));
  if (res.status === 401) location.href = 'login.html';
  if (!res.ok || hasil.error) throw new Error(hasil.error);
  return hasil;
}

function notify(msg, err = false) {
  const el = $('toast');
  el.textContent = msg;
  el.className = 'toast show' + (err ? ' err' : '');
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => el.classList.remove('show'), 3200);
}

async function muat() {
  state = await api('data');
  render();
}

// kirim perubahan, lalu muat ulang data
async function aksi(a, data, pesan = 'Tersimpan') {
  try { await api(a, data); await muat(); notify(pesan); return true; }
  catch (e) { notify(e.message, true); return false; }
}

const tag = (s) => `<span class="tag tag-${{ Menunggu: 'wait', Diproduksi: 'proc', Selesai: 'done' }[s]}">${s}</span>`;
const isi = (id, baris, kolom) => { $(id).innerHTML = baris.join('') || `<tr><td colspan="${kolom}">Belum ada data.</td></tr>`; };
const tombol = (teks, klik, cls = 'btn-ghost') => `<button type="button" class="btn ${cls} btn-sm" onclick="${klik}">${teks}</button>`;
const opsi = (id, list) => {
  const el = $(id), lama = el.value;
  el.innerHTML = list.map(x => `<option value="${x.id}">${x.nama}</option>`).join('');
  if (list.some(x => x.id == lama)) el.value = lama;
};

function struk() {
  const b = state.bahan.find(x => x.id == $('ord-prod').value);
  const qty = Math.max(0, Number($('ord-qty').value) || 0);
  $('rc-unit').textContent = b ? `${rp(b.harga)} / ${b.satuan}` : 'Rp 0';
  $('rc-stock').textContent = b ? `${b.stok} ${b.satuan}` : '-';
  $('rc-total').textContent = rp(b ? b.harga * qty : 0);
}

const setHomeCat = (c) => { homeCat = c; render(); };

const render = () => {
  const { bahan, pesanan, riwayat } = state;
  const omzet = rp(pesanan.reduce((s, o) => s + Number(o.total), 0));
  const jumlah = (s) => pesanan.filter(o => o.status === s).length;

  if ($('home-raw-grid')) {
    const cats = ['Semua', ...new Set(bahan.map(b => b.kategori).filter(Boolean))];
    $('home-cats').innerHTML = cats.map(c =>
      `<button type="button" class="cat-pill ${homeCat === c ? 'active' : ''}" onclick="setHomeCat('${c}')">${c}</button>`).join('');
    const q = $('home-search').value.toLowerCase();
    const thumbMap = { 'Hasil Laut': 'laut', 'Tepung & Umbi': 'tepung', 'Rempah & Cabai': 'rempah', 'Kelapa & Nira': 'kelapa' };
    const list = bahan.filter(b => (homeCat === 'Semua' || b.kategori === homeCat) && `${b.nama} ${b.asal || ''} ${b.kategori || ''}`.toLowerCase().includes(q));
    $('home-count').textContent = list.length + ' bahan';
    $('home-raw-grid').innerHTML = list.map(b => {
      const tc = thumbMap[b.kategori] || 'umum';
      return `<article class="c-card">
        <div class="c-thumb c-thumb-${tc}">
          <div class="c-thumb-top"><span class="c-cat-tag">${b.kategori || 'Umum'}</span><span class="c-code-pill">BHN-${b.id}</span></div>
          <div><h2 class="c-title">${b.nama}</h2><p class="c-origin">${b.asal || 'Produsen lokal'}</p></div>
        </div>
        <div class="c-body"><div class="c-price-row"><span class="c-price">${rp(b.harga)} / ${b.satuan}</span><span class="c-stock">Stok ${b.stok} ${b.satuan}</span></div>
        ${state.user?.role === 'pelanggan' ? `<a href="pesan.php?bahan=${b.id}" class="btn btn-moss btn-full">Pesan →</a>` : (!state.user ? `<a href="login.html" class="btn btn-ghost btn-full">Login untuk Pesan →</a>` : '')}</div></article>`;
    }).join('') || '<p>Belum ada bahan baku.</p>';
  }

  if ($('ord-form')) {
    opsi('ord-prod', bahan.map(b => ({ id: b.id, nama: `${b.nama} (${b.satuan}) — ${rp(b.harga)}/${b.satuan}` })));
    struk();
    const q = $('ord-track-search').value.toLowerCase();
    isi('ord-history-body', pesanan.filter(o => `ord-${o.id} ${o.pelanggan} ${o.bahan} ${o.status}`.toLowerCase().includes(q)).map(o =>
      `<tr><td>ORD-${o.id}</td><td>${o.pelanggan}</td><td>${o.bahan} × ${o.qty} ${o.satuan}</td><td>${rp(o.total)}</td><td>${tag(o.status)}</td></tr>`), 5);
  }

  if ($('adm-add-form')) {
    $('k-items').textContent = bahan.length;
    $('k-low').textContent = bahan.filter(b => b.stok <= 250).length;
    $('k-proc').textContent = jumlah('Diproduksi');
    $('k-omzet').textContent = omzet;
    isi('adm-stock-body', bahan.map(b => `<tr><td><strong>${b.nama}</strong><br>${b.kategori || 'Umum'}${b.asal ? ' · ' + b.asal : ''}</td><td>${b.stok} ${b.satuan}</td><td>${rp(b.harga)}</td>
      <td>${b.stok <= 250 ? '<span class="tag tag-low">Menipis</span>' : '<span class="tag tag-done">Aman</span>'}</td>
      <td><div class="btn-row"><input type="number" id="adj-${b.id}" class="input input-adj" min="1" value="500">
      ${tombol('+ Stok', `ubahStok(${b.id},1)`)}${tombol('- Kurangi', `ubahStok(${b.id},-1)`)}${tombol('Ubah', `ubahBahan(${b.id})`)}${tombol('Hapus', `hapus('bahan',${b.id})`, 'btn-danger')}</div></td></tr>`), 5);
    const q = $('adm-search-ord').value.toLowerCase();
    isi('adm-orders-body', pesanan.filter(o => (filter === 'Semua' || o.status === filter) && `ord-${o.id} ${o.pelanggan} ${o.bahan}`.toLowerCase().includes(q)).map(o =>
      `<tr><td>ORD-${o.id}</td><td>${o.pelanggan}</td><td>${o.bahan} × ${o.qty} ${o.satuan}${o.catatan ? '<br>' + o.catatan : ''}</td><td>${tag(o.status)}</td><td><div class="btn-row">
      ${o.status === 'Menunggu' ? tombol('Mulai Produksi', `aksi('status',{id:${o.id}})`, 'btn-moss') + tombol('Hapus', `hapus('pesanan',${o.id})`, 'btn-danger') : ''}
      ${o.status === 'Diproduksi' ? tombol('Tandai Selesai', `aksi('status',{id:${o.id}})`) : ''}</div></td></tr>`), 5);
    isi('adm-history-body', riwayat.slice(0, 10).map(h => `<tr><td>${h.waktu}</td><td>${h.pesanan_id ? 'ORD-' + h.pesanan_id : '-'}</td>
      <td>${h.bahan ? `${h.bahan} · ${h.tahap}` : h.tahap}</td><td>${h.bahan ? `${h.jumlah > 0 ? '+' + h.jumlah : h.jumlah} ${h.satuan} (sisa ${h.sisa})` : '-'}</td></tr>`), 4);
  }

  if ($('own-recap-body')) {
    $('ow-k-orders').textContent = pesanan.length;
    $('ow-k-done').textContent = jumlah('Selesai');
    $('ow-k-used').textContent = bahan.reduce((s, b) => s + Number(b.terpakai), 0) + ' unit';
    $('ow-k-omzet').textContent = omzet;
    isi('own-recap-body', bahan.map(b => `<tr><td>${b.nama}</td><td>${b.terpakai} ${b.satuan}</td><td>${b.stok} ${b.satuan}</td></tr>`), 3);
    isi('own-history-body', riwayat.map(h => `<tr><td>${h.id}</td><td>${h.waktu}</td><td>${h.bahan || ''} ${h.pesanan_id ? '(ORD-' + h.pesanan_id + ')' : ''}</td><td>${h.tahap}</td><td>${h.bahan ? h.jumlah + ' ' + h.satuan : '-'}</td></tr>`), 5);
    isi('own-report-body', pesanan.filter(o => filter === 'Semua' || o.status === filter).map(o =>
      `<tr><td>ORD-${o.id}</td><td>${o.pelanggan}</td><td>${o.bahan}</td><td>${o.qty} ${o.satuan}</td><td>${rp(o.total)}</td><td>${tag(o.status)}</td></tr>`), 6);
  }
};

const ubahStok = (id, arah) => {
  const jml = Math.abs(parseInt($('adj-' + id).value, 10) || 0);
  if (jml < 1) return notify('Jumlah penyesuaian minimal 1', true);
  return aksi('bahan_stok', { id, delta: arah * jml });
};
const hapus = (jenis, id) => confirm('Hapus data ini?') && aksi(jenis + '_hapus', { id }, 'Dihapus');

// mode ubah: form tambah dipakai ulang
const sunting = {};
const FORM = { bahan: ['adm-add-form', '+ Simpan Bahan Baku'] };
function modeUbah(jenis, id) {
  const [formId, label] = FORM[jenis];
  sunting[jenis] = id;
  $(formId).querySelector('[type=submit]').textContent = id ? 'Simpan Perubahan' : label;
  $(formId).querySelector('[type=reset]').hidden = !id;
  if (jenis === 'bahan') $('adm-stock').disabled = $('adm-unit').disabled = !!id;
}
function ubahBahan(id) {
  const b = state.bahan.find(x => x.id == id);
  $('adm-add-form').reset();
  $('adm-name').value = b.nama;
  $('adm-cat').value = b.kategori;
  $('adm-unit').value = b.satuan;
  $('adm-origin').value = b.asal;
  $('adm-price').value = b.harga;
  $('adm-stock').value = b.stok || 1;
  modeUbah('bahan', id);
  $('adm-add-form').scrollIntoView({ behavior: 'smooth' });
}

function setFilter(s, btn) {
  filter = s;
  btn.parentNode.querySelectorAll('.cat-pill').forEach(b => b.classList.toggle('active', b === btn));
  render();
}
const setAdminStatusFilter = (s) => setFilter(s, document.querySelector(`[data-st="${s}"]`));
const setOwnerStatusFilter = (s) => setFilter(s, document.querySelector(`[data-own-st="${s}"]`));

function unduhCSV(nama, rows) {
  const csv = rows.map(r => r.map(v => `"${String(v ?? '').replace(/^[=+@]|^-(?!\d)/, "'$&").replace(/"/g, '""')}"`).join(',')).join('\n');
  const a = document.createElement('a');
  a.href = URL.createObjectURL(new Blob(['\ufeff' + csv], { type: 'text/csv' }));
  a.download = nama;
  a.click();
}
const exportOrdersCSV = () => unduhCSV('laporan-pesanan.csv', [['Kode', 'Waktu', 'Pelanggan', 'Bahan Baku', 'Jumlah', 'Total', 'Status'],
  ...state.pesanan.map(o => ['ORD-' + o.id, o.created_at, o.pelanggan, o.bahan, `${o.qty} ${o.satuan}`, o.total, o.status])]);
const exportBahanCSV = () => unduhCSV('rekap-bahan.csv', [['Bahan', 'Terpakai', 'Sisa Stok', 'Satuan'],
  ...state.bahan.map(b => [b.nama, b.terpakai, b.stok, b.satuan])]);
const exportRiwayatCSV = () => unduhCSV('riwayat-produksi.csv', [['Waktu', 'Pesanan', 'Bahan', 'Tahap', 'Jumlah', 'Satuan', 'Sisa'],
  ...state.riwayat.map(h => [h.waktu, h.pesanan_id ? 'ORD-' + h.pesanan_id : '', h.bahan, h.tahap, h.jumlah, h.satuan, h.sisa])]);

function form(id, a, ambil, pesan) {
  $(id)?.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (await aksi(typeof a === 'function' ? a() : a, ambil(), pesan)) e.target.reset();
  });
}
const v = (id) => $(id).value;

document.addEventListener('DOMContentLoaded', async () => {
  if (halaman === 'login.html') return;
  try { state = await api('data'); } catch (e) { return notify(e.message, true); }

  // menu sesuai peran (beranda index.html dapat diakses sebelum login)
  const role = state.user?.role || null;
  const boleh = role
    ? ['index.html', { pelanggan: 'pesan.php', produksi: 'admin.php', pemilik: 'pemilik.php' }[role]]
    : ['index.html', 'login.html'];
  if (!boleh.includes(halaman)) return void (location.href = role ? boleh[1] : 'login.html');
  const nav = document.querySelector('.nav-links');
  nav.querySelectorAll('a').forEach(a => {
    const href = a.getAttribute('href');
    if (boleh.includes(href)) a.hidden = false;
    else a.remove();
  });
  if (state.user) {
    $('nav-login')?.remove();
    nav.insertAdjacentHTML('beforeend', `<a href="#" class="nav-link" id="logout">Logout (${state.user.nama})</a>`);
    $('logout').onclick = async (e) => { e.preventDefault(); await api('logout', {}); location.href = 'login.html'; };
  }
  const cta = $('home-cta');
  if (cta) {
    if (role === 'pelanggan') { cta.href = 'pesan.php'; cta.textContent = 'Pemesanan →'; }
    else if (role) cta.hidden = true;
  }

  if ($('ord-form') && state.user.nama && state.user.nama !== 'Pelanggan') {
    $('ord-customer').value = state.user.nama;
  }
  render();
  const pilih = new URLSearchParams(location.search).get('bahan') || new URLSearchParams(location.search).get('produk');
  if (pilih && $('ord-prod')) { $('ord-prod').value = pilih; struk(); }

  ['home-search', 'ord-track-search', 'adm-search-ord'].forEach(id => $(id)?.addEventListener('input', render));
  $('ord-prod')?.addEventListener('change', struk);
  $('ord-qty')?.addEventListener('input', struk);
  $('ord-form')?.addEventListener('reset', () => setTimeout(() => {
    if (state.user.nama && state.user.nama !== 'Pelanggan') $('ord-customer').value = state.user.nama;
    struk();
  }, 0));
  form('ord-form', 'pesan', () => ({ pelanggan: v('ord-customer'), bahan_id: v('ord-prod'), qty: v('ord-qty'), catatan: v('ord-note') }), 'Pesanan terkirim');
  form('adm-add-form', () => sunting.bahan ? 'bahan_ubah' : 'bahan_tambah', () => ({ id: sunting.bahan, nama: v('adm-name'), kategori: v('adm-cat'), satuan: v('adm-unit'), asal: v('adm-origin'), harga: v('adm-price'), stok: v('adm-stock') }));
  Object.entries(FORM).forEach(([jenis, [formId]]) => $(formId)?.addEventListener('reset', () => modeUbah(jenis, null)));
});
