<?php
header('Content-Type: application/json');

function out(mixed $d, int $c = 200) { http_response_code($c); echo json_encode($d); exit; }
function gagal(string $m, int $c = 400) { out(['error' => $m], $c); }
function q(string $sql, array $p = []) { global $db; $s = $db->prepare($sql); $s->execute($p); return $s; }
function teks(string $k) { global $in; return trim(str_replace(['<', '>', '"', "'", '`'], '', (string)($in[$k] ?? ''))); }
function angka(string $k) { global $in; return (int)($in[$k] ?? 0); }
function wajib(string $k) { $v = teks($k); if ($v === '') gagal("Isian $k wajib diisi"); return $v; }
function positif(string $k) { $v = angka($k); if ($v < 1) gagal("Isian $k minimal 1"); return $v; }
function peran(string $r) { global $user; if ($user['role'] !== $r) gagal('Akses ditolak', 403); }
function catat(?int $pesanan, ?int $bahan, string $tahap, int $jumlah, int $sisa) {
    q('INSERT INTO riwayat_produksi (pesanan_id,bahan_id,tahap,jumlah,sisa) VALUES (?,?,?,?,?)', [$pesanan, $bahan, $tahap, $jumlah, $sisa]);
}

function migrasi(PDO $db) {
    $kolom = array_column($db->query('SHOW COLUMNS FROM pesanan')->fetchAll(), 'Field');
    if (!in_array('pelanggan', $kolom, true)) {
        $db->exec("ALTER TABLE pesanan ADD COLUMN pelanggan VARCHAR(100) NOT NULL DEFAULT '' AFTER user_id");
    }
    if (!in_array('bahan_id', $kolom, true)) {
        if (in_array('produk_id', $kolom, true)) {
            $fks = $db->query("SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
                WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='pesanan' AND COLUMN_NAME='produk_id'
                AND REFERENCED_TABLE_NAME IS NOT NULL")->fetchAll();
            foreach ($fks as $fk) {
                $db->exec('ALTER TABLE pesanan DROP FOREIGN KEY `' . str_replace('`', '', $fk['CONSTRAINT_NAME']) . '`');
            }
            $db->exec('DELETE FROM riwayat_produksi WHERE pesanan_id IS NOT NULL');
            $db->exec('DELETE FROM pesanan');
            $db->exec('ALTER TABLE pesanan DROP COLUMN produk_id');
        }
        $db->exec('ALTER TABLE pesanan ADD COLUMN bahan_id INT NOT NULL AFTER pelanggan');
        $db->exec('ALTER TABLE pesanan ADD FOREIGN KEY (bahan_id) REFERENCES bahan_baku(id)');
        $db->exec('DROP TABLE IF EXISTS resep');
        $db->exec('DROP TABLE IF EXISTS produk');
    }
}

try {
    require __DIR__ . '/auth.php';
    migrasi($db);
    $a = $_GET['a'] ?? '';
    $in = [];
    if ($a !== 'data') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !str_starts_with($_SERVER['CONTENT_TYPE'] ?? '', 'application/json')) gagal('Permintaan tidak valid', 405);
        $in = json_decode(file_get_contents('php://input'), true) ?: [];
    }

    if ($a === 'daftar') {
        $pass = (string)($in['password'] ?? '');
        if (strlen($pass) < 6) gagal('Password minimal 6 karakter');
        if (q('SELECT 1 FROM users WHERE username=?', [wajib('username')])->fetch()) gagal('Username sudah dipakai');
        q('INSERT INTO users (nama,username,password,role) VALUES (?,?,?,?)', [wajib('nama'), wajib('username'), password_hash($pass, PASSWORD_DEFAULT), 'pelanggan']);
        out(['ok' => true]);
    }
    if ($a === 'login') {
        $u = q('SELECT * FROM users WHERE username=?', [teks('username')])->fetch();
        if (!$u || !password_verify((string)($in['password'] ?? ''), $u['password'])) gagal('Username atau password salah');
        mulai_sesi((int)$u['id']);
        out(['role' => $u['role']]);
    }
    if ($a === 'logout') { hapus_sesi(); out(['ok' => true]); }

    $user = user_aktif();
    if ($a === 'data') {
        $d = ['user' => $user, 'bahan' => [], 'pesanan' => [], 'riwayat' => []];
        $milik = !$user || $user['role'] === 'pelanggan';
        $d['bahan'] = $milik
            ? q('SELECT id,nama,kategori,satuan,asal,harga,stok FROM bahan_baku ORDER BY nama')->fetchAll()
            : q('SELECT b.*, COALESCE((SELECT -SUM(jumlah) FROM riwayat_produksi h WHERE h.bahan_id=b.id AND h.pesanan_id IS NOT NULL),0) terpakai FROM bahan_baku b ORDER BY b.nama')->fetchAll();
        if ($user) {
            $d['pesanan'] = q('SELECT o.*, COALESCE(NULLIF(o.pelanggan,""), u.nama) pelanggan, b.nama bahan, b.satuan FROM pesanan o JOIN users u ON u.id=o.user_id
                JOIN bahan_baku b ON b.id=o.bahan_id' . ($milik ? ' WHERE o.user_id=?' : '') . ' ORDER BY o.id DESC', $milik ? [$user['id']] : [])->fetchAll();
            if (!$milik) {
                $d['riwayat'] = q('SELECT h.*, b.nama bahan, b.satuan FROM riwayat_produksi h LEFT JOIN bahan_baku b ON b.id=h.bahan_id ORDER BY h.id DESC')->fetchAll();
            }
        }
        out($d);
    }
    if (!$user) gagal('Silakan login', 401);

    switch ($a) {

    case 'pesan':
        peran('pelanggan');
        $pelanggan = wajib('pelanggan');
        $b = q('SELECT * FROM bahan_baku WHERE id=?', [angka('bahan_id')])->fetch();
        if (!$b) gagal('Bahan baku tidak ditemukan');
        $n = positif('qty');
        if ($n > 50000) gagal('Maksimal 50000 unit');
        q('INSERT INTO pesanan (user_id,pelanggan,bahan_id,qty,catatan,total) VALUES (?,?,?,?,?,?)', [$user['id'], $pelanggan, $b['id'], $n, teks('catatan'), $n * $b['harga']]);
        break;

    case 'bahan_tambah':
        peran('produksi');
        q('INSERT INTO bahan_baku (nama,kategori,satuan,asal,harga,stok) VALUES (?,?,?,?,?,?)',
            [wajib('nama'), teks('kategori'), teks('satuan'), teks('asal'), positif('harga'), positif('stok')]);
        break;

    case 'bahan_stok':
        peran('produksi');
        $delta = angka('delta');
        if ($delta === 0) gagal('Jumlah penyesuaian stok minimal 1');
        $db->beginTransaction();
        $b = q('SELECT * FROM bahan_baku WHERE id=? FOR UPDATE', [angka('id')])->fetch();
        if (!$b) gagal('Bahan tidak ditemukan');
        if ($delta < 0 && (int)$b['stok'] === 0) gagal('Stok sudah habis');
        $baru = max(0, (int)$b['stok'] + $delta);
        $perubahan = $baru - (int)$b['stok'];
        q('UPDATE bahan_baku SET stok=? WHERE id=?', [$baru, $b['id']]);
        catat(null, $b['id'], $perubahan >= 0 ? 'Penambahan Stok' : 'Pengurangan Stok', $perubahan, $baru);
        $db->commit();
        break;

    case 'bahan_ubah': // stok & satuan tidak diubah di sini agar riwayat tetap cocok
        peran('produksi');
        q('UPDATE bahan_baku SET nama=?, kategori=?, asal=?, harga=? WHERE id=?',
            [wajib('nama'), teks('kategori'), teks('asal'), positif('harga'), angka('id')]);
        break;

    case 'bahan_hapus':
        peran('produksi');
        $id = angka('id');
        $db->beginTransaction();
        q('DELETE FROM riwayat_produksi WHERE bahan_id=? OR pesanan_id IN (SELECT id FROM pesanan WHERE bahan_id=?)', [$id, $id]);
        q('DELETE FROM pesanan WHERE bahan_id=?', [$id]);
        q('DELETE FROM bahan_baku WHERE id=?', [$id]);
        $db->commit();
        break;

    case 'pesanan_hapus':
        peran('produksi');
        q("DELETE FROM pesanan WHERE id=? AND status='Menunggu'", [angka('id')]);
        break;

    case 'status':
        peran('produksi');
        $db->beginTransaction();
        $o = q('SELECT * FROM pesanan WHERE id=? FOR UPDATE', [angka('id')])->fetch();
        if (!$o) gagal('Pesanan tidak ditemukan');
        if ($o['status'] === 'Menunggu') {
            $b = q('SELECT * FROM bahan_baku WHERE id=? FOR UPDATE', [$o['bahan_id']])->fetch();
            if (!$b) gagal('Bahan baku tidak ditemukan');
            $butuh = (int)$o['qty'];
            if ((int)$b['stok'] < $butuh) gagal("Stok {$b['nama']} kurang: butuh $butuh {$b['satuan']}, sisa {$b['stok']} {$b['satuan']}");
            q('UPDATE bahan_baku SET stok=stok-? WHERE id=?', [$butuh, $b['id']]);
            catat($o['id'], $b['id'], 'Mulai Produksi', -$butuh, (int)$b['stok'] - $butuh);
            q("UPDATE pesanan SET status='Diproduksi' WHERE id=?", [$o['id']]);
        } elseif ($o['status'] === 'Diproduksi') {
            q("UPDATE pesanan SET status='Selesai' WHERE id=?", [$o['id']]);
            catat($o['id'], null, 'Selesai Produksi', 0, 0);
        }
        $db->commit();
        break;

    default:
        gagal('Aksi tidak dikenal', 404);
    }
    out(['ok' => true]);
} catch (PDOException $e) {
    if (isset($db) && $db->inTransaction()) $db->rollBack();
    gagal($e->getCode() === '23000' ? 'Data masih dipakai atau tidak valid' : 'Kesalahan database, cek MySQL dan database.sql', $e->getCode() === '23000' ? 400 : 500);
}
