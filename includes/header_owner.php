<?php
require_once __DIR__ . '/../fungsi.php';
wajib_peran(['owner'], base_url('login.php'));

$u = user_login();
$page_title = $page_title ?? 'Panel Owner — Pangeran Gym';
$cur = $_SERVER['SCRIPT_NAME'] ?? '';
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($page_title) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= e(base_url('assets/style.css')) ?>?v=20261229-owner-account-ui" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100 owner-shell">
  <nav class="navbar navbar-expand-lg navbar-dark navbar-pg admin-navbar sticky-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="<?= e(base_url('owner/dashboard.php')) ?>">
        <img src="<?= e(base_url('assets/img/logopangeran.png')) ?>" alt="Logo" height="34" class="rounded">
        <span>Pangeran Gym <span class="badge badge-accent ms-1">OWNER</span></span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navOwner">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navOwner">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link <?= str_contains($cur, '/owner/dashboard.php') ? 'active fw-semibold' : '' ?>"
              href="<?= e(base_url('owner/dashboard.php')) ?>">Dashboard</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= str_contains($cur, '/owner/kelola_admin/') ? 'active fw-semibold' : '' ?>"
              href="<?= e(base_url('owner/kelola_admin/index.php')) ?>">Kelola Admin</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= str_contains($cur, '/owner/kelola_member/') ? 'active fw-semibold' : '' ?>"
              href="<?= e(base_url('owner/kelola_member/index.php')) ?>">Kelola Member</a>
          </li>
        </ul>
        <div class="d-flex align-items-center gap-2">
          <a href="<?= e(base_url('index.php#beranda')) ?>" class="btn btn-outline-light btn-sm">Beranda</a>
          <form method="post" action="<?= e(base_url('logout.php')) ?>" class="m-0">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <button type="submit" class="btn btn-pg btn-sm">Keluar (<?= e($u['nama']) ?>)</button>
          </form>
        </div>
      </div>
    </div>
  </nav>
  <main class="container admin-main flex-grow-1">
    <?php if ($msg = flash('success')): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= e($msg) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>
    <?php if ($err = flash('error')): ?>
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= e($err) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    <?php endif; ?>