<?php
require_once '../config.php';
requireAdmin();

$today  = date('Y-m-d');
$ftgl   = $_GET['tgl']    ?? $today;
$fpoli  = $_GET['poli']   ?? '';
$fstat  = $_GET['status'] ?? '';
$fjenis = $_GET['jenis']  ?? '';
$sort   = in_array($_GET['sort'] ?? '', ['nomor_antrian','nama_pasien','poli_nama','status','created_at']) ? $_GET['sort'] : 'created_at';
$order  = ($_GET['order'] ?? '') === 'asc' ? 'ASC' : 'DESC';
$norder = $order === 'ASC' ? 'desc' : 'asc';

$w = ["DATE(created_at)=:tgl"];
$p = [':tgl' => $ftgl];
if ($fpoli)  { $w[] = "poli_kode=:poli";       $p[':poli']  = $fpoli; }
if ($fstat)  { $w[] = "status=:s";              $p[':s']     = $fstat; }
if ($fjenis) { $w[] = "jenis_kunjungan=:j";     $p[':j']     = $fjenis; }

$sql  = "SELECT * FROM antrian WHERE " . implode(' AND ', $w) . " ORDER BY $sort $order";
$stmt = $pdo->prepare($sql);
$stmt->execute($p);
$rows = $stmt->fetchAll();

$polis  = $pdo->query("SELECT * FROM poli ORDER BY nama")->fetchAll();
$stx    = $pdo->prepare("SELECT status, COUNT(*) c FROM antrian WHERE " . implode(' AND ', $w) . " GROUP BY status");
$stx->execute($p);
$sv     = $stx->fetchAll(PDO::FETCH_KEY_PAIR);
$qs     = http_build_query(['tgl'=>$ftgl,'poli'=>$fpoli,'status'=>$fstat,'jenis'=>$fjenis]);

function sl($col, $lbl, $sort, $order, $norder, $qs) {
    $arr = $sort === $col ? ($order === 'ASC' ? ' ▲' : ' ▼') : '';
    $no  = $sort === $col ? $norder : 'desc';
    return "<a href='?{$qs}&sort={$col}&order={$no}' class='text-decoration-none text-white'>{$lbl}{$arr}</a>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Panel — SIMANTRI</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="../assets/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark py-2 shadow-sm" style="background:linear-gradient(135deg,#1a56db,#0f3460)">
  <div class="container-fluid px-4">
    <span class="navbar-brand fw-bold">
      <i class="bi bi-hospital-fill me-2"></i>SIMANTRI Admin
    </span>
    <div class="d-flex align-items-center gap-2">
      <span class="text-white-50 small d-none d-md-inline">
        <i class="bi bi-person-circle me-1"></i><?= $_SESSION['admin_name'] ?>
      </span>
      <a href="../display.php" target="_blank" class="btn btn-outline-light btn-sm">
        <i class="bi bi-tv me-1"></i><span class="d-none d-md-inline">Display TV</span>
      </a>
      <a href="laporan.php" class="btn btn-outline-light btn-sm">
        <i class="bi bi-file-earmark-bar-graph me-1"></i><span class="d-none d-md-inline">Laporan</span>
      </a>
      <a href="../index.php" class="btn btn-outline-light btn-sm">
        <i class="bi bi-house me-1"></i>
      </a>
      <a href="logout.php" class="btn btn-danger btn-sm">
        <i class="bi bi-box-arrow-right me-1"></i>Keluar
      </a>
    </div>
  </div>
</nav>

<div class="container-fluid px-4 py-3">

  <!-- Statistik -->
  <div class="row g-2 mb-3">
    <?php
    $stats_cfg = ['menunggu'=>['warning','Menunggu'],'dipanggil'=>['primary','Dipanggil'],'dilayani'=>['info','Dilayani'],'selesai'=>['success','Selesai'],'batal'=>['danger','Batal']];
    foreach ($stats_cfg as $k => [$c, $l]):
    ?>
    <div class="col-6 col-md-2">
      <div class="card border-0 shadow-sm border-top border-<?= $c ?> border-3">
        <div class="card-body py-2 text-center">
          <div class="fs-4 fw-bold text-<?= $c ?>"><?= $sv[$k] ?? 0 ?></div>
          <small class="text-muted"><?= $l ?></small>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
    <div class="col-6 col-md-2">
      <div class="card border-0 shadow-sm border-top border-dark border-3">
        <div class="card-body py-2 text-center">
          <div class="fs-4 fw-bold"><?= array_sum($sv) ?></div>
          <small class="text-muted">Total</small>
        </div>
      </div>
    </div>
  </div>

  <!-- Filter -->
  <div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-2 px-3">
      <form method="GET" class="row g-2 align-items-end">
        <div class="col-6 col-md-2">
          <label class="form-label small mb-1 fw-medium">Tanggal</label>
          <input type="date" name="tgl" value="<?= $ftgl ?>" class="form-control form-control-sm">
        </div>
        <div class="col-6 col-md-2">
          <label class="form-label small mb-1 fw-medium">Poli</label>
          <select name="poli" class="form-select form-select-sm">
            <option value="">— Semua Poli —</option>
            <?php foreach ($polis as $pl): ?>
            <option value="<?= $pl['kode'] ?>" <?= $fpoli === $pl['kode'] ? 'selected' : '' ?>>
              <?= $pl['nama'] ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-6 col-md-2">
          <label class="form-label small mb-1 fw-medium">Status</label>
          <select name="status" class="form-select form-select-sm">
            <option value="">— Semua —</option>
            <?php foreach (['menunggu','dipanggil','dilayani','selesai','batal'] as $ss): ?>
            <option value="<?= $ss ?>" <?= $fstat === $ss ? 'selected' : '' ?>><?= ucfirst($ss) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-6 col-md-2">
          <label class="form-label small mb-1 fw-medium">Jenis</label>
          <select name="jenis" class="form-select form-select-sm">
            <option value="">— Semua —</option>
            <option value="BPJS" <?= $fjenis === 'BPJS' ? 'selected' : '' ?>>BPJS</option>
            <option value="Umum" <?= $fjenis === 'Umum' ? 'selected' : '' ?>>Umum</option>
          </select>
        </div>
        <div class="col-auto">
          <button type="submit" class="btn btn-primary btn-sm">
            <i class="bi bi-funnel-fill me-1"></i>Filter
          </button>
          <a href="index.php" class="btn btn-outline-secondary btn-sm ms-1">Reset</a>
        </div>
        <div class="col-auto ms-auto">
          <a href="laporan.php?<?= $qs ?>" class="btn btn-success btn-sm">
            <i class="bi bi-printer-fill me-1"></i>Cetak Laporan
          </a>
        </div>
      </form>
    </div>
  </div>

  <!-- Tabel Antrian -->
  <div class="card border-0 shadow-sm">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-dark">
            <tr>
              <th><?= sl('nomor_antrian','No. Antrian',$sort,$order,$norder,$qs) ?></th>
              <th><?= sl('nama_pasien','Nama Pasien',$sort,$order,$norder,$qs) ?></th>
              <th class="d-none d-md-table-cell"><?= sl('poli_nama','Poli',$sort,$order,$norder,$qs) ?></th>
              <th class="d-none d-lg-table-cell">Jenis</th>
              <th><?= sl('status','Status',$sort,$order,$norder,$qs) ?></th>
              <th><?= sl('created_at','Jam',$sort,$order,$norder,$qs) ?></th>
              <th class="text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($rows)): ?>
            <tr>
              <td colspan="7" class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-2 d-block mb-2 opacity-50"></i>
                Tidak ada data untuk filter ini
              </td>
            </tr>
            <?php else: ?>
            <?php foreach ($rows as $a): ?>
            <tr>
              <td>
                <span class="fw-bold text-primary fs-6"><?= $a['nomor_antrian'] ?></span>
              </td>
              <td>
                <div class="fw-semibold"><?= sanitize($a['nama_pasien']) ?></div>
                <small class="text-muted"><?= $a['no_hp'] ?? '' ?></small>
              </td>
              <td class="d-none d-md-table-cell">
                <small><?= $a['poli_nama'] ?></small>
              </td>
              <td class="d-none d-lg-table-cell">
                <span class="badge bg-<?= $a['jenis_kunjungan'] === 'BPJS' ? 'success' : 'secondary' ?>">
                  <?= $a['jenis_kunjungan'] ?>
                </span>
              </td>
              <td><?= badge($a['status']) ?></td>
              <td><small><?= date('H:i', strtotime($a['created_at'])) ?></small></td>
              <td class="text-center">
                <div class="btn-group btn-group-sm">
                  <?php if ($a['status'] === 'menunggu'): ?>
                  <a href="panggil.php?id=<?= $a['id'] ?>&<?= $qs ?>"
                     class="btn btn-primary" title="Panggil Pasien"
                     onclick="return confirm('Panggil pasien ini ke poli?')">
                    <i class="bi bi-megaphone-fill"></i>
                  </a>
                  <?php endif; ?>
                  <?php if (in_array($a['status'], ['dipanggil','dilayani'])): ?>
                  <a href="selesai.php?id=<?= $a['id'] ?>&<?= $qs ?>"
                     class="btn btn-success" title="Tandai Selesai">
                    <i class="bi bi-check2-circle"></i>
                  </a>
                  <?php endif; ?>
                  <a href="../tiket.php?id=<?= $a['id'] ?>" target="_blank"
                     class="btn btn-outline-info" title="Lihat & Cetak Tiket">
                    <i class="bi bi-printer"></i>
                  </a>
                  <?php if ($a['status'] === 'menunggu'): ?>
                  <a href="selesai.php?id=<?= $a['id'] ?>&action=batal&<?= $qs ?>"
                     class="btn btn-outline-danger" title="Batalkan"
                     onclick="return confirm('Batalkan antrian ini?')">
                    <i class="bi bi-x-circle"></i>
                  </a>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
    <div class="card-footer text-muted small d-flex justify-content-between align-items-center">
      <span>Menampilkan <strong><?= count($rows) ?></strong> data</span>
      <span><?= tglIndo($ftgl) ?></span>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
