<?php
$page_title = 'Kelola Admin — Pangeran Gym';
require_once __DIR__ . '/../../includes/header_owner.php';

$rows = $koneksi->query(
  "SELECT id, nama, email, no_hp, role, created_at
     FROM users
     WHERE role IN ('admin','kasir')
     ORDER BY id ASC"
);
?>
//kelola akun admin.
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <h1 class="h4 fw-bold mb-0">Kelola Akun Admin</h1>
</div>

<div class="card card-pg">
  <div class="table-responsive">
    <table class="table table-pg table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>Nama</th>
          <th>Username (Email)</th>
          <th>No. HP</th>
          <th>Peran</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($rows && $rows->num_rows > 0): ?>
          <?php while ($r = $rows->fetch_assoc()): ?>
            <tr>
              <td class="fw-semibold"><?= e($r['nama']) ?></td>
              <td><?= e($r['email']) ?></td>
              <td><?= e($r['no_hp'] ?? '-') ?></td>
              <td><span class="badge bg-secondary"><?= e(ucfirst($r['role'])) ?></span></td>
              <td class="text-end">
                <a href="edit.php?id=<?= (int) $r['id'] ?>" class="btn btn-outline-light btn-sm">Ubah</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="5" class="text-center text-secondary py-4">Belum ada akun admin.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>