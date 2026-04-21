<?php
require_once 'config.php';
$polis   = $pdo->query("SELECT * FROM poli WHERE aktif=1 ORDER BY nama")->fetchAll();
$today   = date('Y-m-d');
$total   = $pdo->query("SELECT COUNT(*) FROM antrian WHERE DATE(created_at)='$today'")->fetchColumn();
$tunggu  = $pdo->query("SELECT COUNT(*) FROM antrian WHERE DATE(created_at)='$today' AND status='menunggu'")->fetchColumn();
$selesai = $pdo->query("SELECT COUNT(*) FROM antrian WHERE DATE(created_at)='$today' AND status='selesai'")->fetchColumn();
$msg_ok  = $_SESSION['success'] ?? ''; unset($_SESSION['success']);
$msg_err = $_SESSION['error']   ?? ''; unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Pendaftaran Pasien — <?= FASKES_NAME ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="assets/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark py-3 shadow-sm" style="background:linear-gradient(135deg,#1a56db,#0f3460)">
  <div class="container">
    <span class="navbar-brand fw-bold fs-5"><i class="bi bi-hospital-fill me-2"></i><?= FASKES_NAME ?></span>
    <div class="d-flex gap-2">
      <a href="display.php" target="_blank" class="btn btn-outline-light btn-sm">
        <i class="bi bi-tv me-1"></i>Display TV
      </a>
      <a href="admin/login.php" class="btn btn-light btn-sm">
        <i class="bi bi-gear-fill me-1"></i>Admin
      </a>
    </div>
  </div>
</nav>

<div class="container py-4">
  <?php if ($msg_ok): ?>
    <div class="alert alert-success alert-dismissible fade show">
      <i class="bi bi-check-circle me-2"></i><?= $msg_ok ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>
  <?php if ($msg_err): ?>
    <div class="alert alert-danger alert-dismissible fade show">
      <i class="bi bi-exclamation-circle me-2"></i><?= $msg_err ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  <?php endif; ?>

  <!-- Statistik -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
      <div class="bg-white rounded-3 shadow-sm p-3 text-center border-top border-primary border-3">
        <div class="fs-2 fw-bold text-primary"><?= $total ?></div>
        <small class="text-muted fw-medium">Total Hari Ini</small>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="bg-white rounded-3 shadow-sm p-3 text-center border-top border-warning border-3">
        <div class="fs-2 fw-bold text-warning"><?= $tunggu ?></div>
        <small class="text-muted fw-medium">Menunggu</small>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="bg-white rounded-3 shadow-sm p-3 text-center border-top border-success border-3">
        <div class="fs-2 fw-bold text-success"><?= $selesai ?></div>
        <small class="text-muted fw-medium">Selesai</small>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="bg-white rounded-3 shadow-sm p-3 text-center border-top border-info border-3">
        <div class="fs-2 fw-bold text-info"><?= count($polis) ?></div>
        <small class="text-muted fw-medium">Poli Aktif</small>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <!-- Form Pendaftaran -->
    <div class="col-lg-7">
      <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-white border-bottom py-3">
          <h5 class="mb-0 fw-semibold">
            <i class="bi bi-person-plus-fill me-2 text-primary"></i>Form Pendaftaran Pasien
          </h5>
        </div>
        <div class="card-body p-4">
          <form action="proses_daftar.php" method="POST">
            <div class="row g-3">
              <div class="col-12">
                <label class="form-label fw-medium">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="nama_pasien" class="form-control form-control-lg" placeholder="Nama sesuai KTP" required>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-medium">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" class="form-control" max="<?= date('Y-m-d') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-medium">Jenis Kelamin <span class="text-danger">*</span></label>
                <select name="jenis_kelamin" class="form-select" required>
                  <option value="L">Laki-laki</option>
                  <option value="P">Perempuan</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-medium">Jenis Kunjungan <span class="text-danger">*</span></label>
                <select name="jenis_kunjungan" id="jk" class="form-select" required>
                  <option value="Umum">Umum / Bayar</option>
                  <option value="BPJS">BPJS Kesehatan</option>
                </select>
              </div>
              <div class="col-md-6" id="bpjsField" style="display:none">
                <label class="form-label fw-medium">No. Kartu BPJS</label>
                <input type="text" name="no_bpjs" class="form-control" placeholder="13 digit nomor BPJS" maxlength="13">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-medium">No. HP / WhatsApp</label>
                <input type="text" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-medium">No. Rekam Medis</label>
                <input type="text" name="no_rm" class="form-control" placeholder="Kosongkan jika pasien baru">
              </div>
              <div class="col-12">
                <label class="form-label fw-medium">Pilih Poli / Layanan <span class="text-danger">*</span></label>
                <div class="row g-2">
                  <?php foreach ($polis as $p): ?>
                  <div class="col-6 col-md-4">
                    <input type="radio" class="btn-check" name="poli_kode" value="<?= $p['kode'] ?>" id="poli_<?= $p['kode'] ?>" required>
                    <label class="btn btn-outline-primary w-100 text-start py-2 px-3" for="poli_<?= $p['kode'] ?>">
                      <div class="fw-semibold small"><?= $p['nama'] ?></div>
                      <div class="text-muted" style="font-size:11px"><?= $p['dokter'] ?></div>
                    </label>
                  </div>
                  <?php endforeach; ?>
                </div>
              </div>
              <div class="col-12">
                <label class="form-label fw-medium">Keluhan Utama</label>
                <textarea name="keluhan" class="form-control" rows="2" placeholder="Deskripsikan keluhan singkat..."></textarea>
              </div>
              <div class="col-12 mt-1">
                <button type="submit" class="btn btn-primary btn-lg w-100 fw-semibold py-3">
                  <i class="bi bi-ticket-perforated-fill me-2"></i>Ambil Nomor Antrian
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-5">
      <div class="card shadow-sm border-0 rounded-3 mb-3">
        <div class="card-header bg-white border-bottom py-3">
          <h6 class="mb-0 fw-semibold">
            <i class="bi bi-list-ol me-2 text-primary"></i>Antrian Aktif Hari Ini
          </h6>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
              <thead class="table-light">
                <tr><th>No.</th><th>Pasien</th><th>Poli</th><th>Status</th></tr>
              </thead>
              <tbody id="liveTb">
                <?php
                $st = $pdo->query("SELECT * FROM antrian WHERE DATE(created_at)='$today' AND status IN ('menunggu','dipanggil','dilayani') ORDER BY created_at DESC LIMIT 8");
                $cnt = 0;
                foreach ($st as $a) {
                    $cnt++;
                    echo '<tr>
                      <td class="fw-bold text-primary">'.$a['nomor_antrian'].'</td>
                      <td>'.sanitize($a['nama_pasien']).'</td>
                      <td><small>'.$a['poli_nama'].'</small></td>
                      <td>'.badge($a['status']).'</td>
                    </tr>';
                }
                if (!$cnt) echo '<tr><td colspan="4" class="text-center text-muted py-3"><small>Belum ada antrian</small></td></tr>';
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-white border-bottom py-3">
          <h6 class="mb-0 fw-semibold">
            <i class="bi bi-clock-fill me-2 text-primary"></i>Jadwal Pelayanan
          </h6>
        </div>
        <div class="list-group list-group-flush">
          <?php foreach ($polis as $p): ?>
          <div class="list-group-item px-3 py-2">
            <div class="fw-semibold small"><?= $p['nama'] ?></div>
            <small class="text-muted">
              <i class="bi bi-person-fill me-1"></i><?= $p['dokter'] ?><br>
              <i class="bi bi-clock me-1"></i><?= $p['jadwal'] ?>
            </small>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<footer class="bg-white border-top py-3 mt-4">
  <div class="container text-center text-muted small">
    &copy; <?= date('Y') ?> <strong><?= FASKES_NAME ?></strong> &mdash;
    <?= FASKES_ALAMAT ?> &mdash; Telp: <?= FASKES_TELP ?>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Toggle field BPJS
document.getElementById('jk').addEventListener('change', function () {
    document.getElementById('bpjsField').style.display = this.value === 'BPJS' ? 'block' : 'none';
});
// Live refresh antrian setiap 10 detik
setInterval(function () {
    fetch('api/antrian.php?action=live')
        .then(r => r.json())
        .then(d => {
            if (d.rows) {
                let html = d.rows.length
                    ? d.rows.map(r => `<tr>
                        <td class="fw-bold text-primary">${r.nomor_antrian}</td>
                        <td>${r.nama_pasien}</td>
                        <td><small>${r.poli_nama}</small></td>
                        <td>${r.badge}</td></tr>`).join('')
                    : '<tr><td colspan="4" class="text-center text-muted py-3"><small>Belum ada antrian</small></td></tr>';
                document.getElementById('liveTb').innerHTML = html;
            }
        }).catch(() => {});
}, 10000);
</script>
</body>
</html>
