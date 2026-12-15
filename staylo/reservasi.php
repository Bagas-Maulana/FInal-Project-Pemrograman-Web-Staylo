<?php
require 'config.php'; login_required(); $judul = 'Reservasi';
$q = trim($_GET['q'] ?? ''); $status = $_GET['status'] ?? '';
$sql = "SELECT r.*, k.nomor, t.nama AS tipe FROM reservasi r JOIN kamar k ON k.id=r.kamar_id JOIN tipe_kamar t ON t.id=k.tipe_id
        WHERE (r.nama_tamu LIKE ? OR r.telepon LIKE ? OR k.nomor LIKE ?)";
$p = ["%$q%", "%$q%", "%$q%"];
if ($status !== '') { $sql .= ' AND r.status=?'; $p[] = $status; }
$st = $pdo->prepare($sql . ' ORDER BY r.id DESC'); $st->execute($p); $rows = $st->fetchAll();
function aksi($id, $a, $label, $cls, $msg) {
    return "<form method='post' action='status.php' class='d-inline' onsubmit=\"return confirm('$msg')\"><input type='hidden' name='csrf' value='" . csrf() . "'><input type='hidden' name='id' value='$id'><input type='hidden' name='aksi' value='$a'><button class='btn btn-sm btn-$cls'>$label</button></form> ";
}
include 'includes/header.php'; ?>
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
  <h1 class="h4 mb-0">Reservasi</h1>
  <div class="d-flex flex-wrap gap-2">
    <form class="d-flex gap-2"><input name="q" value="<?= e($q) ?>" class="form-control" placeholder="Cari tamu, telepon, kamar">
      <select name="status" class="form-select"><option value="">Semua status</option>
      <?php foreach (['Dipesan','Check-in','Check-out','Batal'] as $s): ?><option <?= $status === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select>
      <button class="btn btn-outline-secondary">Cari</button></form>
    <a href="reservasi_form.php" class="btn btn-primary text-nowrap">Buat reservasi</a>
  </div>
</div>
<div class="card p-3"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
<thead><tr><th>Tamu</th><th>Kamar</th><th>Check-in</th><th>Check-out</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr><td><div class="fw-bold"><?= e($r['nama_tamu']) ?></div><div class="small text-muted"><?= e($r['telepon']) ?></div></td>
<td><?= e($r['nomor']) ?> <span class="small text-muted"><?= e($r['tipe']) ?></span></td><td><?= e($r['checkin']) ?></td><td><?= e($r['checkout']) ?></td><td><?= rp($r['total']) ?></td><td><?= badge($r['status']) ?></td>
<td class="text-nowrap text-end">
<?php if ($r['status'] === 'Dipesan') echo aksi($r['id'], 'checkin', 'Check-in', 'success', 'Check-in tamu ini?') . aksi($r['id'], 'batal', 'Batalkan', 'outline-warning', 'Batalkan reservasi?');
      if ($r['status'] === 'Check-in') echo aksi($r['id'], 'checkout', 'Check-out', 'secondary', 'Check-out tamu ini?'); ?>
  <a href="reservasi_form.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
  <form method="post" action="hapus.php" class="d-inline" onsubmit="return confirm('Hapus reservasi ini?')">
    <input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="t" value="reservasi"><input type="hidden" name="id" value="<?= $r['id'] ?>">
    <button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="7" class="text-center text-muted">Tidak ada reservasi yang cocok.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php include 'includes/footer.php'; ?>
