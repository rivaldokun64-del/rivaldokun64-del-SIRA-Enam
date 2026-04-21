<?php
require_once '../config.php';
requireAdmin();

$today = date('Y-m-d');
$tgl   = $_GET['tgl']   ?? $today;
$pol   = $_GET['poli']  ?? '';
$jenis = $_GET['jenis'] ?? '';

$w = ["DATE(created_at)=:tgl"];
$p = [':tgl' => $tgl];
if ($pol)   { $w[] = "poli_kode=:p"; $p[':p'] = $pol; }
if ($jenis) { $w[] = "jenis_kunjungan=:j"; $p[':j'] = $jenis; }

$stmt = $pdo->prepare("SELECT * FROM antrian WHERE " . implode(' AND ', $w) . " ORDER BY created_at");
$stmt->execute($p);
$data = $stmt->fetchAll();

$stx = $pdo->prepare("SELECT status, COUNT(*) c FROM antrian WHERE " . implode(' AND ', $w) . " GROUP BY status");
$stx->execute($p);
$sv = $stx->fetchAll(PDO::FETCH_KEY_PAIR);

$polis = $pdo->query("SELECT * FROM poli ORDER BY nama")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Laporan Antrian — <?= tglIndo($tgl) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
@media print {
  .no-print { display: none !important; }
  .container { max-width: 100% !important; padding: 0 !important; }
  body { font-size: 11px; background: white; }
  .card { border: 1px solid #ccc !important; box-shadow: none !important; }
}
</style>
</head>
<body class="bg-light">
<div class="container py-3">

  <!-- Toolbar -->
  <div class="no-print mb-3 d-flex flex-wrap gap-2 align-items-center">
    <a href="index.php" class="btn btn-outline-secondary btn-sm">
      <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
    <form method="GET" class="d-flex gap-2 align-items-center ms-auto flex-wrap">
      <input type="date" name="tgl" value="<?= $tgl ?>" class="form-control form-control-sm">
      <select name="poli" class="form-select form-select-sm">
        <option value="">Semua Poli</option>
        <?php foreach ($polis as $pl): ?>
        <option value="<?= $pl['kode'] ?>" <?= $pol === $pl['kode'] ? 'selected' : '' ?>><?= $pl['nama'] ?></option>
        <?php endforeach; ?>
      </select>
      <select name="jenis" class="form-select form-select-sm">
        <option value="">Semua Jenis</option>
        <option value="BPJS" <?= $jenis === 'BPJS' ? 'selected' : '' ?>>BPJS</option>
        <option value="Umum" <?= $jenis === 'Umum' ? 'selected' : '' ?>>Umum</option>
      </select>
      <button type="submit" class="btn btn-primary btn-sm">Tampilkan</button>
    </form>
    <button onclick="window.print()" class="btn btn-success btn-sm">
      <i class="bi bi-printer-fill me-1"></i>Cetak / PDF
    </button>
  </div>

  <!-- Header Laporan -->
  <div class="text-center mb-4">
    <h4 class="fw-bold mb-0"><?= FASKES_NAME ?></h4>
    <p class="text-muted mb-0"><?= FASKES_ALAMAT ?> — Telp: <?= FASKES_TELP ?></p>
    <hr class="my-2">
    <h5 class="fw-bold">LAPORAN DATA KUNJUNGAN PASIEN</h5>
    <p class="text-muted mb-0">
      Tanggal: <?= tglIndo($tgl) ?>
      <?= $pol ? ' | Poli: ' . $pol : '' ?>
      <?= $jenis ? ' | Jenis: ' . $jenis : '' ?>
    </p>
  </div>

  <!-- Ringkasan -->
  <div class="row g-2 mb-4">
    <div class="col-6 col-md-3">
      <div class="card border-0 shadow-sm text-center py-2">
        <div class="fs-3 fw-bold"><?= array_sum($sv) ?></div>
        <small class="text-muted">Total Pasien</small>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card border-0 shadow-sm text-center py-2">
        <div class="fs-3 fw-bold text-success"><?= $sv['selesai'] ?? 0 ?></div>
        <small class="text-muted">Selesai</small>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card border-0 shadow-sm text-center py-2">
        <div class="fs-3 fw-bold text-warning"><?= $sv['menunggu'] ?? 0 ?></div>
        <small class="text-muted">Menunggu</small>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="card border-0 shadow-sm text-center py-2">
        <div class="fs-3 fw-bold text-danger"><?= $sv['batal'] ?? 0 ?></div>
        <small class="text-muted">Batal</small>
      </div>
    </div>
  </div>

  <!-- Tabel -->
  <div class="card border shadow-sm mb-4">
    <div class="card-body p-0">
      <table class="table table-bordered table-sm mb-0" style="font-size:.85rem">
        <thead class="table-dark text-center">
          <tr>
            <th>#</th>
            <th>No. Antrian</th>
            <th>Nama Pasien</th>
            <th>Tgl Lahir</th>
            <th>JK</th>
            <th>Poli</th>
            <th>Jenis</th>
            <th>Status</th>
            <th>Jam Daftar</th>
            <th>Jam Selesai</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($data)): ?>
          <tr><td colspan="10" class="text-center py-4 text-muted">Tidak ada data</td></tr>
          <?php else: ?>
          <?php foreach ($data as $i => $a): ?>
          <tr>
            <td class="text-center"><?= $i + 1 ?></td>
            <td class="text-center fw-bold text-primary"><?= $a['nomor_antrian'] ?></td>
            <td><?= sanitize($a['nama_pasien']) ?></td>
            <td class="text-center"><?= $a['tanggal_lahir'] ? tglIndo($a['tanggal_lahir']) : '-' ?></td>
            <td class="text-center"><?= $a['jenis_kelamin'] ?></td>
            <td><?= $a['poli_nama'] ?></td>
            <td class="text-center">
              <span class="badge bg-<?= $a['jenis_kunjungan'] === 'BPJS' ? 'success' : 'secondary' ?>">
                <?= $a['jenis_kunjungan'] ?>
              </span>
            </td>
            <td class="text-center"><?= badge($a['status']) ?></td>
            <td class="text-center"><?= date('H:i', strtotime($a['created_at'])) ?></td>
            <td class="text-center">
              <?= $a['waktu_selesai'] ? date('H:i', strtotime($a['waktu_selesai'])) : '-' ?>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
        <tfoot class="table-light">
          <tr>
            <td colspan="7" class="text-end fw-semibold">Total Pasien:</td>
            <td colspan="3" class="fw-bold"><?= count($data) ?> orang</td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>

  <!-- Tanda Tangan -->
  <div class="row">
    <div class="col-md-4 offset-md-8">
      <p class="mb-1 text-center">Mengetahui,</p>
      <p class="mb-0 text-center">Kepala <?= FASKES_NAME ?></p>
      <br><br><br>
      <p class="mb-0 text-center fw-bold" style="border-top:1px solid #333;padding-top:4px">
        ( __________________________ )
      </p>
    </div>
  </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
