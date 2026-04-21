<?php
require_once '../config.php';
requireAdmin();
$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $s = $pdo->prepare("SELECT * FROM antrian WHERE id=?");
    $s->execute([$id]);
    $a = $s->fetch();
    if ($a && $a['status'] === 'menunggu') {
        $pdo->prepare("UPDATE antrian SET status='dipanggil', waktu_panggil=NOW(), panggil_ke=panggil_ke+1, petugas=? WHERE id=?")
            ->execute([$_SESSION['admin_name'], $id]);
    }
}
$qs = http_build_query(array_diff_key($_GET, ['id' => 1]));
header('Location: index.php?' . $qs);
exit;
?>
