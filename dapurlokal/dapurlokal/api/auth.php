<?php
// Keamanan sesi login, dipakai oleh API dan semua halaman yang dibatasi
const BATAS_DIAM = 1800; // logout otomatis setelah 30 menit tidak aktif
const HALAMAN = ['pelanggan' => 'pesan.php', 'produksi' => 'admin.php', 'pemilik' => 'pemilik.php'];

ini_set('session.use_strict_mode', '1');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Strict', 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();
header('Cache-Control: no-store');
require_once __DIR__ . '/config.php';

function hapus_sesi() {
    $_SESSION = [];
    $c = session_get_cookie_params();
    unset($c['lifetime']);
    setcookie(session_name(), '', ['expires' => time() - 3600] + $c);
    session_destroy();
}

function mulai_sesi(int $id) {
    session_regenerate_id(true); // cegah session fixation
    $_SESSION = ['uid' => $id, 'aktif' => time(), 'agen' => hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '')];
}

// Mengembalikan data user jika sesi masih sah, selain itu null
function user_aktif() {
    global $db;
    if (!isset($_SESSION['uid'])) return null;
    if (time() - $_SESSION['aktif'] > BATAS_DIAM || $_SESSION['agen'] !== hash('sha256', $_SERVER['HTTP_USER_AGENT'] ?? '')) {
        hapus_sesi();
        return null;
    }
    // peran selalu dibaca ulang dari database, bukan dari browser
    $s = $db->prepare('SELECT id,nama,username,role FROM users WHERE id=?');
    $s->execute([$_SESSION['uid']]);
    $u = $s->fetch();
    if (!$u) { hapus_sesi(); return null; }
    $_SESSION['aktif'] = time();
    return $u;
}

// Penjaga halaman: hanya peran yang sesuai yang boleh membuka
function jaga(string $role) {
    $u = user_aktif();
    if (!$u) { header('Location: login.html'); exit; }
    if ($u['role'] !== $role) { header('Location: ' . HALAMAN[$u['role']]); exit; }
}
