<?php
require 'config.php'; login_required();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: reservasi.php'); exit; }
csrf_check();
$map = ['checkin'=>['Check-in','Dipesan'], 'checkout'=>['Check-out','Check-in'], 'batal'=>['Batal','Dipesan']];
$a = $map[$_POST['aksi'] ?? ''] ?? null;
if ($a) {
    $st = $pdo->prepare('UPDATE reservasi SET status=? WHERE id=? AND status=?');
    $st->execute([$a[0], (int)$_POST['id'], $a[1]]);
    flash($st->rowCount() ? "Status diubah menjadi {$a[0]}." : 'Status tidak dapat diubah.', $st->rowCount() ? 'success' : 'warning');
}
header('Location: reservasi.php');
