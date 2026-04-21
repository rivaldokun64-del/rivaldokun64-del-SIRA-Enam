<?php
// ============================================
// SIMANTRI - Konfigurasi Aplikasi
// Edit bagian ini sesuai server Anda
// ============================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // username MySQL
define('DB_PASS', '');            // password MySQL
define('DB_NAME', 'simantri_db');
define('FASKES_NAME', 'Puskesmas Kecamatan');
define('FASKES_ALAMAT', 'Jl. Kesehatan No. 1, Kota Anda');
define('FASKES_TELP', '(0751) 000-0000');
define('TIMEZONE', 'Asia/Jakarta');

date_default_timezone_set(TIMEZONE);
session_start();

try {
    $pdo = new PDO(
        "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4",
        DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    die('<div style="font-family:sans-serif;padding:2rem;background:#fee;border:1px solid red;border-radius:8px;margin:2rem">
    <h3 style="color:red">❌ Koneksi Database Gagal</h3>
    <p>'.$e->getMessage().'</p>
    <p>Periksa pengaturan di <b>config.php</b></p></div>');
}

function sanitize($v) {
    return htmlspecialchars(strip_tags(trim($v)));
}

function genNomor($kode, $pdo) {
    $s = $pdo->prepare("SELECT COUNT(*) FROM antrian WHERE DATE(created_at)=? AND poli_kode=?");
    $s->execute([date('Y-m-d'), $kode]);
    return $kode . str_pad($s->fetchColumn() + 1, 3, '0', STR_PAD_LEFT);
}

function tglIndo($d) {
    if (!$d) return '-';
    $bl = ['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agt','Sep','Okt','Nov','Des'];
    $t = strtotime($d);
    return date('j',$t).' '.$bl[date('n',$t)].' '.date('Y',$t);
}

function badge($s) {
    $b = ['menunggu'=>'warning text-dark','dipanggil'=>'primary','dilayani'=>'info','selesai'=>'success','batal'=>'danger'];
    $c = $b[$s] ?? 'secondary';
    return '<span class="badge bg-'.$c.'">'.ucfirst($s).'</span>';
}

function isAdmin() { return isset($_SESSION['admin_id']); }

function requireAdmin() {
    if (!isAdmin()) { header('Location: ../admin/login.php'); exit; }
}
?>
