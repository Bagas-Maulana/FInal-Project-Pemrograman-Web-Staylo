<?php
require 'config.php'; login_required();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: dashboard.php'); exit; }
csrf_check();
$tabel = ['tipe'=>['tipe_kamar','tipe.php'], 'kamar'=>['kamar','kamar.php'], 'reservasi'=>['reservasi','reservasi.php']];
$t = $tabel[$_POST['t'] ?? ''] ?? die('Permintaan tidak valid.');
try {
    $pdo->prepare("DELETE FROM {$t[0]} WHERE id=?")->execute([(int)$_POST['id']]);
    flash('Data berhasil dihapus.');
} catch (PDOException $ex) {
    flash('Data tidak bisa dihapus karena masih dipakai data lain.', 'danger');
}
header('Location: ' . $t[1]);
