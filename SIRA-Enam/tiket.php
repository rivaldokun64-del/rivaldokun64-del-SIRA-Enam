<?php
require_once 'config.php';
$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$s = $pdo->prepare("SELECT a.*, p.jadwal, p.dokter FROM antrian a LEFT JOIN poli p ON a.poli_kode=p.kode WHERE a.id=?");
$s->execute([$id]);
$t = $s->fetch();
if (!$t) { header('Location: index.php'); exit; }

$dep = $pdo->prepare("SELECT COUNT(*) FROM antrian WHERE poli_kode=? AND DATE(created_at)=DATE(?) AND status='menunggu' AND id<?");
$dep->execute([$t['poli_kode'], $t['created_at'], $id]);
$depan = $dep->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Tiket Antrian <?= $t['nomor_antrian'] ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="assets/style.css" rel="stylesheet">
<style>
@media print {
  .no-print { display: none !important; }
  body { background: white !important; }
  .card { box-shadow: none !important; border: 2px dashed #aaa !important; }
}
.ticket-num { font-size: 6rem; font-weight: 900; color: #1a56db; line-height: 1; letter-spacing: -3px; }
</style>
</head>
<body class="bg-light">
<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-sm-9 col-md-6 col-lg-5">

      <div class="card border-0 shadow-lg text-center rounded-4 overflow-hidden">
        <div class="card-header py-4 text-white" style="background:linear-gradient(135deg,#1a56db,#0f3460)">
          <i class="bi bi-hospital-fill fs-3 mb-1 d-block"></i>
          <h5 class="fw-bold mb-0"><?= FASKES_NAME ?></h5>
          <small class="opacity-75"><?= FASKES_ALAMAT ?></small>
        </div>

        <div class="card-body p-4">
          <span class="badge bg-primary px-3 py-2 mb-3 fs-6"><?= $t['poli_nama'] ?></span>
          <div class="ticket-num mb-1"><?= $t['nomor_antrian'] ?></div>
          <p class="text-muted mb-4">Nomor Antrian Anda</p>

          <table class="table table-borderless text-start small mb-3">
            <tr>
              <td class="text-muted fw-medium" style="width:40%">Nama Pasien</td>
              <td class="fw-semibold"><?= sanitize($t['nama_pasien']) ?></td>
            </tr>
            <tr>
              <td class="text-muted fw-medium">Tgl Lahir</td>
              <td><?= $t['tanggal_lahir'] ? tglIndo($t['tanggal_lahir']) : '-' ?></td>
            </tr>
            <tr>
              <td class="text-muted fw-medium">Tgl Daftar</td>
              <td><?= tglIndo($t['created_at']) ?>, <?= date('H:i', strtotime($t['created_at'])) ?> WIB</td>
            </tr>
            <tr>
              <td class="text-muted fw-medium">Dokter</td>
              <td><?= $t['dokter'] ?></td>
            </tr>
            <tr>
              <td class="text-muted fw-medium">Jadwal</td>
              <td><?= $t['jadwal'] ?></td>
            </tr>
            <tr>
              <td class="text-muted fw-medium">Jenis</td>
              <td>
                <span class="badge bg-<?= $t['jenis_kunjungan'] === 'BPJS' ? 'success' : 'secondary' ?>">
                  <?= $t['jenis_kunjungan'] ?>
                </span>
              </td>
            </tr>
            <?php if ($t['no_bpjs']): ?>
            <tr>
              <td class="text-muted fw-medium">No. BPJS</td>
              <td><?= $t['no_bpjs'] ?></td>
            </tr>
            <?php endif; ?>
          </table>

          <div class="alert alert-info py-2 px-3 small mb-2">
            <i class="bi bi-people-fill me-1"></i>
            <strong><?= $depan ?> orang</strong> masih menunggu di depan Anda
          </div>
          <div class="alert alert-warning py-2 px-3 small mb-0">
            <i class="bi bi-volume-up-fill me-1"></i>
            Perhatikan layar antrian. Hadir saat nomor Anda dipanggil.
          </div>
        </div>

        <div class="card-footer bg-light py-2 small text-muted">
          <i class="bi bi-telephone me-1"></i><?= FASKES_TELP ?>
        </div>
      </div>

      <div class="d-grid gap-2 mt-3 no-print">
        <button onclick="window.print()" class="btn btn-primary btn-lg fw-semibold">
          <i class="bi bi-printer-fill me-2"></i>Cetak Tiket
        </button>
        <a href="index.php" class="btn btn-outline-secondary">
          <i class="bi bi-arrow-left me-2"></i>Kembali ke Pendaftaran
        </a>
      </div>

    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
