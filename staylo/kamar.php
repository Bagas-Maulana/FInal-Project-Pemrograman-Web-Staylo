<?php
require 'config.php'; login_required(); $judul = 'Kamar';
$q = trim($_GET['q'] ?? '');
$st = $pdo->prepare("SELECT k.*, t.nama AS tipe, t.harga FROM kamar k JOIN tipe_kamar t ON t.id=k.tipe_id WHERE k.nomor LIKE ? OR t.nama LIKE ? OR k.status LIKE ? ORDER BY k.nomor");
$st->execute(["%$q%", "%$q%", "%$q%"]); $rows = $st->fetchAll();
include 'includes/header.php'; ?>
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
  <h1 class="h4 mb-0">Data Kamar</h1>
  <div class="d-flex gap-2">
    <form class="d-flex gap-2"><input name="q" value="<?= e($q) ?>" class="form-control" placeholder="Cari nomor, tipe, status"><button class="btn btn-outline-secondary">Cari</button></form>
    <a href="kamar_form.php" class="btn btn-primary text-nowrap">Tambah kamar</a>
  </div>
</div>
<div class="card p-3"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
<thead><tr><th>Nomor</th><th>Lantai</th><th>Tipe</th><th>Harga / malam</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr><td class="fw-bold"><?= e($r['nomor']) ?></td><td><?= $r['lantai'] ?></td><td><?= e($r['tipe']) ?></td><td><?= rp($r['harga']) ?></td><td><?= badge($r['status']) ?></td>
<td class="text-nowrap text-end">
  <a href="kamar_form.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
  <form method="post" action="hapus.php" class="d-inline" onsubmit="return confirm('Hapus kamar ini?')">
    <input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="t" value="kamar"><input type="hidden" name="id" value="<?= $r['id'] ?>">
    <button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="6" class="text-center text-muted">Tidak ada data.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php include 'includes/footer.php'; ?>
