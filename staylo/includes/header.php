<?php $cur = basename($_SERVER['SCRIPT_NAME']); $nav = ['dashboard.php'=>'Dashboard','reservasi.php'=>'Reservasi','kamar.php'=>'Kamar','tipe.php'=>'Tipe Kamar']; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul ?? 'Staylo') ?> | Staylo</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark staylo-nav">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">Staylo</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav me-auto">
        <?php foreach ($nav as $f => $l): ?>
        <li class="nav-item"><a class="nav-link <?= strpos($cur, explode('.', $f)[0]) === 0 ? 'active' : '' ?>" href="<?= $f ?>"><?= $l ?></a></li>
        <?php endforeach; ?>
      </ul>
      <span class="text-white-50 me-3 small">Halo, <?= e($_SESSION['user']['nama']) ?></span>
      <a class="btn btn-sm btn-outline-light" href="logout.php">Keluar</a>
    </div>
  </div>
</nav>
<main class="container py-4">
<?= flash() ?>
