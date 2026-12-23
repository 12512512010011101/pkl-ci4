<?php
$role = session('role');
$menu = $role === 'pembimbing'
    ? ['dashboard' => 'Dashboard', 'students' => 'Siswa', 'companies' => 'Tempat PKL', 'attendance' => 'Absensi', 'journals' => 'Jurnal', 'leaves' => 'Izin', 'assessments' => 'Penilaian', 'reports' => 'Laporan']
    : ['dashboard' => 'Dashboard', 'attendance' => 'Absensi', 'journals' => 'Jurnal', 'leaves' => 'Izin'];
// Ikon menu (hanya tampilan)
$ikon = [
    'dashboard' => '🏠', 'students' => '👥', 'companies' => '🏢', 'attendance' => '📍',
    'journals' => '📒', 'leaves' => '📨', 'assessments' => '🏆', 'reports' => '📋',
];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Manajemen PKL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <style>@media print { .no-print { display: none !important; } }</style>
</head>
<body class="bg-light">

<!-- Bar atas: tombol menu di kiri -->
<nav class="navbar bg-dark navbar-dark topbar no-print">
  <div class="container-fluid justify-content-start gap-2">
    <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas"
            data-bs-target="#menuUtama" aria-controls="menuUtama" aria-label="Buka menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <a class="navbar-brand fw-bold mb-0" href="<?= site_url('dashboard') ?>">Sistem PKL</a>
  </div>
</nav>

<!-- Menu geser dari kiri, penuh dari atas sampai bawah -->
<div class="offcanvas offcanvas-start side-menu no-print" tabindex="-1" id="menuUtama" aria-labelledby="menuUtamaLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title fw-bold" id="menuUtamaLabel">Sistem PKL</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup menu"></button>
  </div>

  <div class="offcanvas-body">
    <div class="menu-user">
      <div class="avatar"><?= esc(strtoupper(mb_substr((string) session('name'), 0, 1))) ?></div>
      <div class="min-w-0">
        <div class="fw-semibold text-white text-truncate"><?= esc(session('name')) ?></div>
        <span class="badge bg-secondary"><?= $role === 'pembimbing' ? 'Pembimbing' : 'Siswa' ?></span>
      </div>
    </div>

    <ul class="nav flex-column side-nav">
      <?php foreach ($menu as $path => $label): ?>
        <li class="nav-item">
          <a class="nav-link <?= url_is($path . '*') ? 'active' : '' ?>" href="<?= site_url($path) ?>">
            <span class="side-ico"><?= $ikon[$path] ?? '•' ?></span><?= $label ?>
          </a>
        </li>
      <?php endforeach ?>
    </ul>

    <form method="post" action="<?= site_url('logout') ?>" class="side-logout">
      <?= csrf_field() ?>
      <button class="btn btn-outline-light w-100">Keluar</button>
    </form>
  </div>
</div>

<main class="container py-4">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif ?>
    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger"><ul class="mb-0">
            <?php foreach (session()->getFlashdata('errors') as $e): ?><li><?= esc($e) ?></li><?php endforeach ?>
        </ul></div>
    <?php endif ?>

    <?= $this->renderSection('content') ?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>