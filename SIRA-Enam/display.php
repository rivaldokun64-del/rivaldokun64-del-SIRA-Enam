<?php
require_once 'config.php';
$today     = date('Y-m-d');
$dipanggil = $pdo->query("SELECT * FROM antrian WHERE status IN ('dipanggil','dilayani') AND DATE(created_at)='$today' ORDER BY waktu_panggil DESC LIMIT 6")->fetchAll();
$menunggu  = $pdo->query("SELECT * FROM antrian WHERE status='menunggu' AND DATE(created_at)='$today' ORDER BY created_at LIMIT 12")->fetchAll();
$selesai   = $pdo->query("SELECT COUNT(*) FROM antrian WHERE status='selesai' AND DATE(created_at)='$today'")->fetchColumn();
$total     = $pdo->query("SELECT COUNT(*) FROM antrian WHERE DATE(created_at)='$today'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Display Antrian — <?= FASKES_NAME ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
body { background: #060f2a; color: #fff; font-family: 'Segoe UI', system-ui, sans-serif; height: 100vh; overflow: hidden; }
.hdr { background: linear-gradient(135deg, #1a3a8f, #060f2a); padding: .9rem 2rem; border-bottom: 1px solid rgba(255,255,255,.1); display: flex; align-items: center; justify-content: space-between; }
.hdr h4 { font-size: 1.3rem; font-weight: 700; margin: 0; }
.clock { font-size: 2rem; font-weight: 800; color: #60a5fa; font-variant-numeric: tabular-nums; }
.main { display: grid; grid-template-columns: 3fr 2fr; gap: 1rem; padding: 1rem 1.5rem; height: calc(100vh - 72px); }
.section-title { font-size: .75rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; padding: .4rem .9rem; border-radius: 20px; display: inline-block; margin-bottom: .75rem; }
.t-green { background: rgba(34,197,94,.2); color: #4ade80; }
.t-yellow { background: rgba(250,204,21,.2); color: #fde047; }
.called-grid { display: grid; grid-template-columns: 1fr 1fr; gap: .75rem; }
.called-card { border-radius: 16px; padding: 1.25rem; border: 1px solid rgba(255,255,255,.12); background: rgba(255,255,255,.06); }
.called-card.top { background: rgba(34,197,94,.12); border-color: rgba(34,197,94,.4); animation: glow 2.5s ease-in-out infinite; }
@keyframes glow { 0%,100%{box-shadow:0 0 0 0 rgba(74,222,128,.3)} 50%{box-shadow:0 0 0 14px rgba(74,222,128,0)} }
.big-num { font-size: 4.5rem; font-weight: 900; line-height: 1; color: #fff; text-shadow: 0 0 40px rgba(96,165,250,.7); }
.big-num.sm { font-size: 2.8rem; }
.poli-tag { font-size: .7rem; text-transform: uppercase; letter-spacing: .08em; color: #94a3b8; margin-bottom: .3rem; }
.pasien-name { font-size: .95rem; font-weight: 600; margin-top: .4rem; }
.status-pill { font-size: .7rem; padding: .2rem .65rem; border-radius: 12px; display: inline-block; margin-top: .35rem; }
.sp-masuk { background: rgba(74,222,128,.25); color: #4ade80; }
.sp-siap  { background: rgba(96,165,250,.25); color: #60a5fa; }
.empty-box { border: 2px dashed rgba(255,255,255,.12); border-radius: 16px; display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 180px; color: rgba(255,255,255,.3); }
.wait-list { display: flex; flex-direction: column; gap: .4rem; overflow: hidden; }
.wait-row { display: flex; align-items: center; gap: .75rem; background: rgba(255,255,255,.05); border-radius: 10px; padding: .55rem .9rem; border: 1px solid rgba(255,255,255,.07); }
.wait-no  { font-size: 1.05rem; font-weight: 800; color: #93c5fd; min-width: 62px; }
.wait-info .name { font-size: .85rem; font-weight: 600; }
.wait-info .poli { font-size: .7rem; color: #94a3b8; }
.stats { display: grid; grid-template-columns: repeat(3,1fr); gap: .6rem; margin-top: .8rem; }
.stat-box { background: rgba(255,255,255,.07); border-radius: 10px; text-align: center; padding: .6rem .4rem; }
.stat-box .val { font-size: 1.8rem; font-weight: 800; line-height: 1; }
.stat-box .lbl { font-size: .65rem; text-transform: uppercase; letter-spacing: .08em; color: #94a3b8; margin-top: 2px; }
.c-blue { color: #60a5fa; } .c-yellow { color: #fde047; } .c-green { color: #4ade80; }
</style>
</head>
<body>

<div class="hdr">
  <div>
    <h4><span style="color:#60a5fa">&#x2b59;</span> <?= FASKES_NAME ?></h4>
    <div style="font-size:.75rem;color:#64748b"><?= FASKES_ALAMAT ?></div>
  </div>
  <div class="text-end">
    <div class="clock" id="jam">--:--:--</div>
    <div style="font-size:.75rem;color:#64748b"><?= tglIndo(date('Y-m-d')) ?></div>
  </div>
</div>

<div class="main">
  <!-- Kiri: Dipanggil -->
  <div>
    <span class="section-title t-green">&#x25cf; Sedang Dipanggil</span>
    <?php if (empty($dipanggil)): ?>
      <div class="empty-box">
        <div style="font-size:2.5rem;margin-bottom:.5rem">&#x1f4cb;</div>
        <div>Belum ada pasien dipanggil</div>
      </div>
    <?php else: ?>
      <div class="called-grid">
        <?php foreach ($dipanggil as $i => $a): ?>
        <div class="called-card <?= $i === 0 ? 'top' : '' ?>">
          <div class="poli-tag"><?= $a['poli_nama'] ?></div>
          <div class="big-num <?= $i > 0 ? 'sm' : '' ?>"><?= $a['nomor_antrian'] ?></div>
          <div class="pasien-name"><?= sanitize($a['nama_pasien']) ?></div>
          <?php if ($i === 0): ?>
            <span class="status-pill sp-masuk">&#x2714; Silakan Masuk</span>
          <?php else: ?>
            <span class="status-pill sp-siap">Bersiap-siap</span>
          <?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="stats">
      <div class="stat-box"><div class="val c-blue"><?= $total ?></div><div class="lbl">Total</div></div>
      <div class="stat-box"><div class="val c-yellow"><?= count($menunggu) ?></div><div class="lbl">Menunggu</div></div>
      <div class="stat-box"><div class="val c-green"><?= $selesai ?></div><div class="lbl">Selesai</div></div>
    </div>
  </div>

  <!-- Kanan: Menunggu -->
  <div>
    <span class="section-title t-yellow">&#x23f3; Antrian Berikutnya</span>
    <div class="wait-list">
      <?php if (empty($menunggu)): ?>
        <div class="empty-box"><div>Tidak ada antrian</div></div>
      <?php else: ?>
        <?php foreach ($menunggu as $a): ?>
        <div class="wait-row">
          <div class="wait-no"><?= $a['nomor_antrian'] ?></div>
          <div class="wait-info">
            <div class="name"><?= sanitize($a['nama_pasien']) ?></div>
            <div class="poli"><?= $a['poli_nama'] ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
function tick() { document.getElementById('jam').textContent = new Date().toLocaleTimeString('id-ID'); }
setInterval(tick, 1000); tick();
setTimeout(() => location.reload(), 15000);
</script>
</body>
</html>
