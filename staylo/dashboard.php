<?php
require 'config.php'; login_required(); $judul = 'Dashboard';
$q = fn($sql) => (int)$pdo->query($sql)->fetchColumn();
$s = [
  ['Total kamar', $q("SELECT COUNT(*) FROM kamar"), ''],
  ['Kamar terisi', $q("SELECT COUNT(DISTINCT kamar_id) FROM reservasi WHERE status='Check-in'"), ''],
  ['Check-in hari ini', $q("SELECT COUNT(*) FROM reservasi WHERE checkin=CURDATE() AND status IN ('Dipesan','Check-in')"), ''],
  ['Pendapatan (selesai)', rp($q("SELECT COALESCE(SUM(total),0) FROM reservasi WHERE status='Check-out'")), 'brass'],
];
$terbaru = $pdo->query("SELECT r.*, k.nomor FROM reservasi r JOIN kamar k ON k.id=r.kamar_id ORDER BY r.id DESC LIMIT 5")->fetchAll();
include 'includes/header.php'; ?>
<h1 class="h4 mb-3">Dashboard</h1>
<div class="row g-3 mb-4">
<?php foreach ($s as [$l, $v, $c]): ?>
  <div class="col-6 col-lg-3"><div class="card stat <?= $c ?> p-3"><div class="text-muted small"><?= $l ?></div><div class="num"><?= $v ?></div></div></div>
<?php endforeach; ?>
</div>
<div class="card p-3">
  <div class="d-flex justify-content-between mb-2"><h2 class="h6 mb-0">Reservasi terbaru</h2><a href="reservasi_form.php" class="btn btn-sm btn-primary">Buat reservasi</a></div>
  <div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead><tr><th>Tamu</th><th>Kamar</th><th>Check-in</th><th>Check-out</th><th>Total</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($terbaru as $r): ?>
      <tr><td><?= e($r['nama_tamu']) ?></td><td><?= e($r['nomor']) ?></td><td><?= e($r['checkin']) ?></td><td><?= e($r['checkout']) ?></td><td><?= rp($r['total']) ?></td><td><?= badge($r['status']) ?></td></tr>
    <?php endforeach; if (!$terbaru): ?><tr><td colspan="6" class="text-center text-muted">Belum ada reservasi.</td></tr><?php endif; ?>
    </tbody></table></div>
</div>
<?php include 'includes/footer.php'; ?>
