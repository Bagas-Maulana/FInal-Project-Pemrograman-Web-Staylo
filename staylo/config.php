<?php
session_start();
try {
    $pdo = new PDO('mysql:host=localhost;dbname=staylo;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $ex) {
    die('Koneksi database gagal. Pastikan MySQL di XAMPP aktif dan database "staylo" sudah diimpor.');
}
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rp($n) { return 'Rp ' . number_format((int)$n, 0, ',', '.'); }
function login_required() { if (empty($_SESSION['user'])) { header('Location: login.php'); exit; } }
function csrf() { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16)); return $_SESSION['csrf']; }
function csrf_check() { if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) die('Token tidak valid.'); }
function flash($msg = null, $type = 'success') {
    if ($msg !== null) { $_SESSION['flash'] = [$msg, $type]; return ''; }
    if (empty($_SESSION['flash'])) return '';
    [$m, $t] = $_SESSION['flash']; unset($_SESSION['flash']);
    return "<div class='alert alert-$t alert-dismissible fade show'>" . e($m) . "<button class='btn-close' data-bs-dismiss='alert'></button></div>";
}
function badge($s) {
    $c = ['Dipesan'=>'warning text-dark','Check-in'=>'success','Check-out'=>'secondary','Batal'=>'danger','Tersedia'=>'success','Maintenance'=>'danger'];
    return "<span class='badge bg-" . ($c[$s] ?? 'secondary') . "'>" . e($s) . "</span>";
}
