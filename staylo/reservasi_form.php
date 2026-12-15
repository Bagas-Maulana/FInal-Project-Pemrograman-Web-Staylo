<?php
require 'config.php'; login_required();
$id = (int)($_GET['id'] ?? 0);
$d = ['kamar_id'=>'','nama_tamu'=>'','telepon'=>'','email'=>'','jumlah_tamu'=>1,'checkin'=>date('Y-m-d'),'checkout'=>date('Y-m-d', strtotime('+1 day'))];
if ($id) { $st = $pdo->prepare('SELECT * FROM reservasi WHERE id=?'); $st->execute([$id]); $d = $st->fetch() ?: die('Data tidak ditemukan.'); }
$kamar = $pdo->query("SELECT k.id,k.nomor,k.status,t.nama,t.harga,t.kapasitas FROM kamar k JOIN tipe_kamar t ON t.id=k.tipe_id ORDER BY k.nomor")->fetchAll();
$err = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $d = ['kamar_id'=>(int)$_POST['kamar_id'], 'nama_tamu'=>trim($_POST['nama_tamu']), 'telepon'=>trim($_POST['telepon']), 'email'=>trim($_POST['email']),
          'jumlah_tamu'=>(int)$_POST['jumlah_tamu'], 'checkin'=>$_POST['checkin'], 'checkout'=>$_POST['checkout']];
    $k = null; foreach ($kamar as $x) if ($x['id'] == $d['kamar_id']) $k = $x;
    if (!$k) $err[] = 'Pilih kamar.';
    if ($d['nama_tamu'] === '') $err[] = 'Nama tamu wajib diisi.';
    if (!preg_match('/^[0-9+]{8,15}$/', $d['telepon'])) $err[] = 'Telepon harus 8-15 digit angka.';
    if ($d['email'] !== '' && !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $err[] = 'Format email tidak valid.';
    if ($d['checkout'] <= $d['checkin']) $err[] = 'Check-out harus setelah check-in.';
    if ($k) {
        if ($k['status'] === 'Maintenance') $err[] = 'Kamar sedang maintenance.';
        if ($d['jumlah_tamu'] < 1 || $d['jumlah_tamu'] > $k['kapasitas']) $err[] = "Jumlah tamu maksimal {$k['kapasitas']} orang untuk kamar ini.";
        $c = $pdo->prepare("SELECT COUNT(*) FROM reservasi WHERE kamar_id=? AND id<>? AND status IN ('Dipesan','Check-in') AND checkin < ? AND checkout > ?");
        $c->execute([$d['kamar_id'], $id, $d['checkout'], $d['checkin']]);
        if ($c->fetchColumn()) $err[] = 'Kamar sudah dipesan pada tanggal tersebut.';
    }
    if (!$err) {
        $malam = (new DateTime($d['checkin']))->diff(new DateTime($d['checkout']))->days;
        $v = [$d['kamar_id'], $d['nama_tamu'], $d['telepon'], $d['email'] ?: null, $d['jumlah_tamu'], $d['checkin'], $d['checkout'], $malam * $k['harga']];
        if ($id) { $v[] = $id; $pdo->prepare('UPDATE reservasi SET kamar_id=?,nama_tamu=?,telepon=?,email=?,jumlah_tamu=?,checkin=?,checkout=?,total=? WHERE id=?')->execute($v); }
        else $pdo->prepare('INSERT INTO reservasi (kamar_id,nama_tamu,telepon,email,jumlah_tamu,checkin,checkout,total) VALUES (?,?,?,?,?,?,?,?)')->execute($v);
        flash('Reservasi disimpan.'); header('Location: reservasi.php'); exit;
    }
}
$judul = $id ? 'Edit Reservasi' : 'Buat Reservasi'; include 'includes/header.php'; ?>
<h1 class="h4 mb-3"><?= $judul ?></h1>
<?php foreach ($err as $x): ?><div class="alert alert-danger"><?= e($x) ?></div><?php endforeach; ?>
<div class="card p-4" style="max-width:720px"><form method="post" class="needs-validation" novalidate>
<input type="hidden" name="csrf" value="<?= csrf() ?>">
<div class="row">
  <div class="col-md-6 mb-3"><label class="form-label">Nama tamu</label><input name="nama_tamu" class="form-control" value="<?= e($d['nama_tamu']) ?>" required maxlength="100"><div class="invalid-feedback">Nama wajib diisi.</div></div>
  <div class="col-md-6 mb-3"><label class="form-label">Telepon</label><input name="telepon" class="form-control" value="<?= e($d['telepon']) ?>" required pattern="[0-9+]{8,15}"><div class="invalid-feedback">Isi 8-15 digit angka.</div></div>
  <div class="col-md-6 mb-3"><label class="form-label">Email (opsional)</label><input type="email" name="email" class="form-control" value="<?= e($d['email']) ?>"><div class="invalid-feedback">Format email tidak valid.</div></div>
  <div class="col-md-6 mb-3"><label class="form-label">Jumlah tamu</label><input type="number" name="jumlah_tamu" min="1" max="10" class="form-control" value="<?= e($d['jumlah_tamu']) ?>" required></div>
  <div class="col-12 mb-3"><label class="form-label">Kamar</label><select name="kamar_id" class="form-select" required><option value="" data-harga="0">Pilih kamar</option>
  <?php foreach ($kamar as $k): if ($k['status'] === 'Maintenance' && $d['kamar_id'] != $k['id']) continue; ?>
    <option value="<?= $k['id'] ?>" data-harga="<?= $k['harga'] ?>" <?= $d['kamar_id'] == $k['id'] ? 'selected' : '' ?>><?= e($k['nomor']) ?> - <?= e($k['nama']) ?> (maks <?= $k['kapasitas'] ?> orang, <?= rp($k['harga']) ?>)</option>
  <?php endforeach; ?></select><div class="invalid-feedback">Pilih kamar.</div></div>
  <div class="col-md-6 mb-3"><label class="form-label">Check-in</label><input type="date" name="checkin" class="form-control" value="<?= e($d['checkin']) ?>" required></div>
  <div class="col-md-6 mb-3"><label class="form-label">Check-out</label><input type="date" name="checkout" class="form-control" value="<?= e($d['checkout']) ?>" required><div class="invalid-feedback">Check-out harus setelah check-in.</div></div>
</div>
<p class="text-muted">Estimasi biaya: <strong id="estimasi">-</strong></p>
<button class="btn btn-primary">Simpan</button> <a href="reservasi.php" class="btn btn-light">Batal</a>
</form></div>
<?php include 'includes/footer.php'; ?>
