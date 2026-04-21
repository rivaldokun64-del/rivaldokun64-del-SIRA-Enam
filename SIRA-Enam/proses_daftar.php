<?php
require_once 'config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }

$nama     = sanitize($_POST['nama_pasien'] ?? '');
$tgl      = $_POST['tanggal_lahir'] ?? null;
$jk       = in_array($_POST['jenis_kelamin'], ['L','P']) ? $_POST['jenis_kelamin'] : 'L';
$jenis    = in_array($_POST['jenis_kunjungan'], ['Umum','BPJS']) ? $_POST['jenis_kunjungan'] : 'Umum';
$bpjs     = sanitize($_POST['no_bpjs'] ?? '');
$rm       = sanitize($_POST['no_rm'] ?? '');
$hp       = sanitize($_POST['no_hp'] ?? '');
$keluhan  = sanitize($_POST['keluhan'] ?? '');
$pk       = strtoupper(sanitize($_POST['poli_kode'] ?? ''));

if (empty($nama) || empty($pk)) {
    $_SESSION['error'] = 'Nama pasien dan pilihan poli wajib diisi!';
    header('Location: index.php'); exit;
}

$ps = $pdo->prepare("SELECT * FROM poli WHERE kode=? AND aktif=1");
$ps->execute([$pk]);
$pd = $ps->fetch();
if (!$pd) {
    $_SESSION['error'] = 'Poli tidak ditemukan atau tidak aktif!';
    header('Location: index.php'); exit;
}

$nomor = genNomor($pk, $pdo);
$ins = $pdo->prepare("INSERT INTO antrian
    (nomor_antrian,nama_pasien,tanggal_lahir,jenis_kelamin,jenis_kunjungan,
     no_bpjs,no_rm,no_hp,keluhan,poli_kode,poli_nama,status,created_at)
    VALUES (?,?,?,?,?,?,?,?,?,?,?,'menunggu',NOW())");
$ins->execute([$nomor,$nama,$tgl?:null,$jk,$jenis,$bpjs,$rm,$hp,$keluhan,$pk,$pd['nama']]);
$new_id = $pdo->lastInsertId();

$_SESSION['success'] = 'Pendaftaran berhasil! Nomor antrian: <strong>'.$nomor.'</strong>';
header('Location: tiket.php?id='.$new_id);
exit;
?>
