<?php
$page_title = 'Kelola Member — Pangeran Gym';
require_once __DIR__ . '/../../includes/header_owner.php';

$statusList = ['menunggu', 'aktif', 'jatuh_tempo', 'nonaktif'];
$q = trim($_GET['q'] ?? '');
$statusFilter = $_GET['status'] ?? '';

$sql = "SELECT m.id, m.no_member, m.status, m.aktif_sampai, u.nama, u.email, u.no_hp, u.status_akun, pk.nama AS nama_paket
        FROM members m
        JOIN users u ON u.id = m.user_id
        LEFT JOIN paket pk ON pk.id = m.paket_id
        WHERE 1=1";
$params = [];
$types = '';
// Filter berdasarkan pencarian nama, email, atau no_member.
if ($q !== '') {
  $sql .= " AND (u.nama LIKE ? OR u.email LIKE ? OR m.no_member LIKE ?)";
  $like = "%{$q}%";
  $params[] = $like;
  $params[] = $like;
  $params[] = $like;
  $types .= 'sss';
}
if ($statusFilter !== '' && in_array($statusFilter, $statusList, true)) {
  $sql .= " AND m.status = ?";
  $params[] = $statusFilter;
  $types .= 's';
}
$sql .= " ORDER BY m.id DESC";
require_once __DIR__ . '/../../includes/paginasi.php';
$sql .= " LIMIT 51 OFFSET " . ((halaman_sekarang() - 1) * 50);

$st = $koneksi->prepare($sql);
if ($params) {
  $st->bind_param($types, ...$params);
}
$st->execute();
$rows = $st->get_result();
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <h1 class="h4 fw-bold mb-0">Daftar Member</h1>
  <div class="owner-member-toolbar">
    <form method="get" class="owner-member-filter">
      <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari nama / no member..."
        value="<?= e($q) ?>">
      <select name="status" class="form-select form-select-sm">
        <option value="">Semua Status</option>
        <?php foreach ($statusList as $opt): ?>
          <option value="<?= $opt ?>" <?= $statusFilter === $opt ? 'selected' : '' ?>>
            <?= ucfirst(str_replace('_', ' ', $opt)) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="btn btn-pg btn-sm">Filter</button>
    </form>
    <a href="tambah.php" class="btn btn-pg btn-sm">Tambah Member</a>
  </div>
</div>

<div class="card card-pg">
  <div class="table-responsive">
    <table class="table table-pg table-hover align-middle mb-0">
      <thead>
        <tr>
          <th>No. Member</th>
          <th>Nama</th>
          <th>Kontak</th>
          <th>Paket</th>
          <th>Aktif Sampai</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($rows && $rows->num_rows > 0): ?>
          <?php $n = 0;
          while ($n++ < 50 && ($r = $rows->fetch_assoc())): ?>
            <tr>
              <td class="fw-semibold"><?= e($r['no_member']) ?></td>
              <td><?= e($r['nama']) ?></td>
              <td class="small">
                <div><?= e($r['email']) ?></div>
                <div class="text-secondary"><?= e($r['no_hp'] ?? '-') ?></div>
              </td>
              <td><?= e($r['nama_paket'] ?? '-') ?></td>
              <td><?= e($r['aktif_sampai'] ?? '-') ?></td>
              <td>
                <?php
                $b = match ($r['status']) {
                  'aktif' => 'success',
                  'jatuh_tempo' => 'warning text-dark',
                  'nonaktif' => 'danger',
                  default => 'secondary',
                };
                ?>
                <span class="badge bg-<?= $b ?>"><?= e(ucfirst(str_replace('_', ' ', $r['status']))) ?></span>
                <?php if ($r['status_akun'] === 'nonaktif'): ?>
                  <span class="badge bg-dark">Diarsipkan</span>
                <?php endif; ?>
              </td>
              <td class="text-end">
                <div class="d-inline-flex align-items-center gap-1">
                  <a href="edit.php?id=<?= (int) $r['id'] ?>" class="btn btn-outline-light btn-sm owner-table-action">Ubah</a>
                  <?php if ($r['status_akun'] !== 'nonaktif'): ?>
                    <form method="post" action="hapus.php" class="m-0"
                      onsubmit="return confirm('Arsipkan member ini? Riwayat pembayaran tetap tersimpan.');">
                      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                      <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                      <button type="submit" class="btn btn-outline-danger btn-sm owner-table-action">Arsipkan</button>
                    </form>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="7" class="text-center text-secondary py-4">Tidak ada data member ditemukan.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php tombol_halaman($rows->num_rows > 50); ?>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>