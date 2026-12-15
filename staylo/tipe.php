<?php
require 'config.php'; login_required(); $judul = 'Tipe Kamar';
$q = trim($_GET['q'] ?? '');
$st = $pdo->prepare("SELECT * FROM tipe_kamar WHERE nama LIKE ? OR deskripsi LIKE ? ORDER BY id DESC");
$st->execute(["%$q%", "%$q%"]); $rows = $st->fetchAll();
include 'includes/header.php'; ?>
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
  <h1 class="h4 mb-0">Tipe Kamar</h1>
  <div class="d-flex gap-2">
    <form class="d-flex gap-2"><input name="q" value="<?= e($q) ?>" class="form-control" placeholder="Cari tipe kamar"><button class="btn btn-outline-secondary">Cari</button></form>
    <a href="tipe_form.php" class="btn btn-primary text-nowrap">Tambah tipe</a>
  </div>
</div>
<div class="card p-3"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
<thead><tr><th>Nama</th><th>Kapasitas</th><th>Harga / malam</th><th>Deskripsi</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr><td class="fw-bold"><?= e($r['nama']) ?></td><td><?= $r['kapasitas'] ?> orang</td><td><?= rp($r['harga']) ?></td><td><?= e($r['deskripsi']) ?></td>
<td class="text-nowrap text-end">
  <a href="tipe_form.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
  <form method="post" action="hapus.php" class="d-inline" onsubmit="return confirm('Hapus tipe kamar ini?')">
    <input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="t" value="tipe"><input type="hidden" name="id" value="<?= $r['id'] ?>">
    <button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="5" class="text-center text-muted">Tidak ada data.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php include 'includes/footer.php'; ?>
