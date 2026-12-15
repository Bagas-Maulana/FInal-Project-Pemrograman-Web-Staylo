<?php
require 'config.php'; login_required();
$id = (int)($_GET['id'] ?? 0);
$d = ['nomor'=>'','lantai'=>1,'tipe_id'=>'','status'=>'Tersedia'];
if ($id) { $st = $pdo->prepare('SELECT * FROM kamar WHERE id=?'); $st->execute([$id]); $d = $st->fetch() ?: die('Data tidak ditemukan.'); }
$tipe = $pdo->query('SELECT id,nama FROM tipe_kamar ORDER BY nama')->fetchAll();
$err = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $d = ['nomor'=>trim($_POST['nomor']), 'lantai'=>(int)$_POST['lantai'], 'tipe_id'=>(int)$_POST['tipe_id'], 'status'=>$_POST['status']];
    if ($d['nomor'] === '') $err[] = 'Nomor kamar wajib diisi.';
    if (!in_array($d['status'], ['Tersedia','Maintenance'])) $err[] = 'Status tidak valid.';
    if (!$d['tipe_id']) $err[] = 'Pilih tipe kamar.';
    $c = $pdo->prepare('SELECT COUNT(*) FROM kamar WHERE nomor=? AND id<>?'); $c->execute([$d['nomor'], $id]);
    if ($c->fetchColumn()) $err[] = 'Nomor kamar sudah dipakai.';
    if (!$err) {
        $v = array_values($d);
        if ($id) { $v[] = $id; $pdo->prepare('UPDATE kamar SET nomor=?,lantai=?,tipe_id=?,status=? WHERE id=?')->execute($v); }
        else $pdo->prepare('INSERT INTO kamar (nomor,lantai,tipe_id,status) VALUES (?,?,?,?)')->execute($v);
        flash('Data kamar disimpan.'); header('Location: kamar.php'); exit;
    }
}
$judul = $id ? 'Edit Kamar' : 'Tambah Kamar'; include 'includes/header.php'; ?>
<h1 class="h4 mb-3"><?= $judul ?></h1>
<?php foreach ($err as $x): ?><div class="alert alert-danger"><?= e($x) ?></div><?php endforeach; ?>
<div class="card p-4" style="max-width:620px"><form method="post" class="needs-validation" novalidate>
<input type="hidden" name="csrf" value="<?= csrf() ?>">
<div class="row"><div class="col-6 mb-3"><label class="form-label">Nomor kamar</label><input name="nomor" class="form-control" value="<?= e($d['nomor']) ?>" required maxlength="10"><div class="invalid-feedback">Nomor wajib diisi.</div></div>
<div class="col-6 mb-3"><label class="form-label">Lantai</label><input type="number" name="lantai" min="1" class="form-control" value="<?= e($d['lantai']) ?>" required></div></div>
<div class="mb-3"><label class="form-label">Tipe kamar</label><select name="tipe_id" class="form-select" required><option value="">Pilih tipe</option>
<?php foreach ($tipe as $t): ?><option value="<?= $t['id'] ?>" <?= $d['tipe_id'] == $t['id'] ? 'selected' : '' ?>><?= e($t['nama']) ?></option><?php endforeach; ?></select><div class="invalid-feedback">Pilih tipe kamar.</div></div>
<div class="mb-3"><label class="form-label">Status</label><select name="status" class="form-select">
<?php foreach (['Tersedia','Maintenance'] as $s): ?><option <?= $d['status'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></div>
<button class="btn btn-primary">Simpan</button> <a href="kamar.php" class="btn btn-light">Batal</a>
</form></div>
<?php include 'includes/footer.php'; ?>
