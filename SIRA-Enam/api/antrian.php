<?php
require_once '../config.php';
header('Content-Type: application/json');
header('Cache-Control: no-cache');

$action = $_GET['action'] ?? 'live';
$today  = date('Y-m-d');

if ($action === 'live') {
    $s = $pdo->query("SELECT nomor_antrian, nama_pasien, poli_nama, status
        FROM antrian WHERE DATE(created_at)='$today'
        AND status IN ('menunggu','dipanggil','dilayani')
        ORDER BY created_at DESC LIMIT 10");
    $rows = [];
    foreach ($s as $r) {
        $bc = ['menunggu'=>'warning text-dark','dipanggil'=>'primary','dilayani'=>'info'];
        $r['badge'] = '<span class="badge bg-'.($bc[$r['status']] ?? 'secondary').'">'.ucfirst($r['status']).'</span>';
        $rows[] = $r;
    }
    echo json_encode(['rows' => $rows]);
}

if ($action === 'display') {
    $dipanggil = $pdo->query("SELECT * FROM antrian WHERE status IN ('dipanggil','dilayani') AND DATE(created_at)='$today' ORDER BY waktu_panggil DESC LIMIT 4")->fetchAll();
    $menunggu  = $pdo->query("SELECT * FROM antrian WHERE status='menunggu' AND DATE(created_at)='$today' ORDER BY created_at LIMIT 10")->fetchAll();
    $stats     = $pdo->query("SELECT status, COUNT(*) c FROM antrian WHERE DATE(created_at)='$today' GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
    echo json_encode(compact('dipanggil', 'menunggu', 'stats'));
}
?>
