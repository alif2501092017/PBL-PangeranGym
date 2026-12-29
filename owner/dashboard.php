<?php
$page_title = 'Dashboard Owner — Pangeran Gym';
require_once __DIR__ . '/../includes/header_owner.php';

$totMember = (int) ($koneksi->query("SELECT COUNT(*) c FROM members")->fetch_assoc()['c'] ?? 0);
$aktifMember = (int) ($koneksi->query("SELECT COUNT(*) c FROM members WHERE status = 'aktif'")->fetch_assoc()['c'] ?? 0);
$nonaktif = (int) ($koneksi->query("SELECT COUNT(*) c FROM members WHERE status = 'nonaktif'")->fetch_assoc()['c'] ?? 0);
$totAdmin = (int) ($koneksi->query("SELECT COUNT(*) c FROM users WHERE role IN ('admin','kasir')")->fetch_assoc()['c'] ?? 0);
?>
<div class="mb-4">
  <h1 class="h3 fw-bold mb-1">Dashboard Owner</h1>
  <p class="text-secondary small mb-0">Selamat datang, <?= e($u['nama']) ?>. Pantau member dan kelola akun admin
    Pangeran Gym.</p>
</div>

<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <div class="card card-pg h-100">
      <div class="card-body">
        <div class="text-secondary small">Total Member</div>
        <div class="fs-3 fw-bold mt-1"><?= $totMember ?></div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="card card-pg h-100">
      <div class="card-body">
        <div class="text-secondary small">Member Aktif</div>
        <div class="fs-3 fw-bold text-success mt-1"><?= $aktifMember ?></div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="card card-pg h-100">
      <div class="card-body">
        <div class="text-secondary small">Member Tidak Aktif</div>
        <div class="fs-3 fw-bold text-danger mt-1"><?= $nonaktif ?></div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="card card-pg h-100">
      <div class="card-body">
        <div class="text-secondary small">Akun Admin &amp; Kasir</div>
        <div class="fs-3 fw-bold mt-1"><?= $totAdmin ?></div>
      </div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-md-6">
    <div class="card card-pg h-100">
      <div class="card-body">
        <h2 class="h5 fw-bold">Kelola Admin</h2>
        <p class="text-secondary small">Tambah, ubah, dan hapus akun admin atau kasir.</p>
        <a href="kelola_admin/index.php" class="btn btn-pg btn-sm">Buka</a>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card card-pg h-100">
      <div class="card-body">
        <h2 class="h5 fw-bold">Kelola Member</h2>
        <p class="text-secondary small">Tambah, ubah, arsipkan member, dan kelola status keanggotaan.</p>
        <a href="kelola_member/index.php" class="btn btn-pg btn-sm">Buka</a>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>