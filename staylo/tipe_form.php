<?php
require 'config.php'; login_required();
$id = (int)($_GET['id'] ?? 0);
$d = ['nama'=>'','kapasitas'=>2,'harga'=>'','deskripsi'=>''];
if ($id) { $st = $pdo->prepare('SELECT * FROM tipe_kamar WHERE id=?'); $st->execute([$id]); $d = $st->fetch() ?: die('Data tidak ditemukan.'); }
$err = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $d = ['nama'=>trim($_POST['nama']), 'kapasitas'=>(int)$_POST['kapasitas'], 'harga'=>(int)$_POST['harga'], 'deskripsi'=>trim($_POST['deskripsi'])];
    if ($d['nama'] === '') $err[] = 'Nama wajib diisi.';
    if ($d['kapasitas'] < 1) $err[] = 'Kapasitas minimal 1.';
    if ($d['harga'] < 1) $err[] = 'Harga harus lebih dari 0.';
    if (!$err) {
        $v = array_values($d);
        if ($id) { $v[] = $id; $pdo->prepare('UPDATE tipe_kamar SET nama=?,kapasitas=?,harga=?,deskripsi=? WHERE id=?')->execute($v); }
        else $pdo->prepare('INSERT INTO tipe_kamar (nama,kapasitas,harga,deskripsi) VALUES (?,?,?,?)')->execute($v);
        flash('Tipe kamar disimpan.'); header('Location: tipe.php'); exit;
    }
}
$judul = $id ? 'Edit Tipe Kamar' : 'Tambah Tipe Kamar'; include 'includes/header.php'; ?>
<h1 class="h4 mb-3"><?= $judul ?></h1>
<?php foreach ($err as $x): ?><div class="alert alert-danger"><?= e($x) ?></div><?php endforeach; ?>
<div class="card p-4" style="max-width:620px"><form method="post" class="needs-validation" novalidate>
<input type="hidden" name="csrf" value="<?= csrf() ?>">
<div class="mb-3"><label class="form-label">Nama tipe</label><input name="nama" class="form-control" value="<?= e($d['nama']) ?>" required maxlength="50"><div class="invalid-feedback">Nama wajib diisi.</div></div>
<div class="row"><div class="col-6 mb-3"><label class="form-label">Kapasitas (orang)</label><input type="number" name="kapasitas" min="1" max="10" class="form-control" value="<?= e($d['kapasitas']) ?>" required></div>
<div class="col-6 mb-3"><label class="form-label">Harga per malam (Rp)</label><input type="number" name="harga" min="1" class="form-control" value="<?= e($d['harga']) ?>" required><div class="invalid-feedback">Isi harga yang valid.</div></div></div>
<div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="deskripsi" rows="3" class="form-control"><?= e($d['deskripsi']) ?></textarea></div>
<button class="btn btn-primary">Simpan</button> <a href="tipe.php" class="btn btn-light">Batal</a>
</form></div>
<?php include 'includes/footer.php'; ?>
