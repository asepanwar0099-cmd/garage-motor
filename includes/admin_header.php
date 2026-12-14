<?php
$settings = db()->query('SELECT * FROM pengaturan_showroom LIMIT 1')->fetch();
$user = $_SESSION['user'];
?>
<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title ?? 'Admin') ?> | Garage Motor</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Rajdhani:wght@600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css" rel="stylesheet">
<link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet"></head>
<body class="admin-body">
<div class="admin-shell">
<aside class="sidebar">
  <a class="brand" href="dashboard.php"><i class="bi bi-lightning-charge-fill"></i> GARAGE MOTOR</a>
  <nav class="nav flex-column">
    <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <?php if (in_array($user['role'], ['owner','admin_gudang'])): ?>
    <a href="barang_masuk.php"><i class="bi bi-box-arrow-in-down"></i> Barang Masuk</a>
    <a href="stok.php"><i class="bi bi-bicycle"></i> Stok & Rekondisi</a>
    <?php endif; ?>
    <?php if (in_array($user['role'], ['owner','admin_penjualan'])): ?>
    <a href="booking.php"><i class="bi bi-calendar-check"></i> Booking</a>
    <a href="penjualan.php"><i class="bi bi-cash-coin"></i> Kasir Penjualan</a>
    <?php endif; ?>
    <a href="laporan.php"><i class="bi bi-bar-chart"></i> Laporan</a>
    <?php if ($user['role'] === 'owner'): ?>
    <a href="pengaturan.php"><i class="bi bi-gear"></i> Pengaturan</a>
    <a href="users.php"><i class="bi bi-person-gear"></i> Manajemen User</a>
    <?php endif; ?>
  </nav>
  <div class="sidebar-user"><strong><?= e($user['nama_lengkap']) ?></strong><small><?= e($user['role']) ?></small></div>
</aside>
<main class="admin-main">
