<?php
require_once '../config.php';
requireAdmin();
$id     = (int)($_GET['id'] ?? 0);
$action = ($_GET['action'] ?? '') === 'batal' ? 'batal' : 'selesai';
if ($id) {
    $pdo->prepare("UPDATE antrian SET status=?, waktu_selesai=NOW() WHERE id=?")
        ->execute([$action, $id]);
}
$qs = http_build_query(array_diff_key($_GET, ['id' => 1, 'action' => 1]));
header('Location: index.php?' . $qs);
exit;
?>
