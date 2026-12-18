<?php
$page_title = 'Dashboard Admin — Pangeran Gym';
require_once __DIR__ . '/../includes/header_admin.php';

$totMember = (int) ($koneksi->query("SELECT COUNT(*) c FROM members")->fetch_assoc()['c'] ?? 0);
$aktifMember = (int) ($koneksi->query("SELECT COUNT(*) c FROM members WHERE status = 'aktif'")->fetch_assoc()['c'] ?? 0);
$pendingPay = (int) ($koneksi->query("SELECT COUNT(*) c FROM pembayaran WHERE status = 'menunggu'")->fetch_assoc()['c'] ?? 0);
$jatuhTempo = (int) ($koneksi->query("SELECT COUNT(*) c FROM v_member_jatuh_tempo")->fetch_assoc()['c'] ?? 0);

$recentPay = $koneksi->query(
  "SELECT p.*, m.no_member, u.nama AS nama_member, pk.nama AS nama_paket
     FROM pembayaran p
     JOIN members m ON m.id = p.member_id
     JOIN users u ON u.id = m.user_id
     LEFT JOIN paket pk ON pk.id = p.paket_id
     ORDER BY p.created_at DESC
     LIMIT 5"
);
?>
<section class="admin-dashboard" aria-labelledby="admin-dashboard-title">
  <header class="admin-dashboard__header">
    <div>
      <p class="admin-dashboard__eyebrow">Pangeran Gym / Operasional</p>
      <h1 id="admin-dashboard-title" class="admin-dashboard__title">Dashboard Admin</h1>
    </div>
    <div class="admin-dashboard__actions">
      <a href="pembayaran/tunai.php" class="btn btn-admin-primary">Pembayaran Tunai</a>
      <a href="pembayaran/index.php" class="btn btn-admin-secondary">Verifikasi</a>
    </div>
  </header>

  <div class="admin-metrics" aria-label="Ringkasan operasional">
    <a class="admin-metric" href="member/index.php">
      <span class="admin-metric__label">Total Member</span>
      <strong class="admin-metric__value"><?= $totMember ?></strong>
      <span class="admin-metric__meta">Seluruh status keanggotaan</span>
    </a>
    <a class="admin-metric" href="member/index.php">
      <span class="admin-metric__label">Member Aktif</span>
      <strong class="admin-metric__value"><?= $aktifMember ?></strong>
      <span class="admin-metric__meta">Memiliki masa aktif</span>
    </a>
    <a class="admin-metric admin-metric--priority" href="pembayaran/index.php">
      <span class="admin-metric__label">Menunggu Verifikasi</span>
      <strong class="admin-metric__value"><?= $pendingPay ?></strong>
      <span class="admin-metric__meta">Butuh tindak lanjut</span>
    </a>
    <a class="admin-metric" href="member/index.php">
      <span class="admin-metric__label">Jatuh Tempo</span>
      <strong class="admin-metric__value"><?= $jatuhTempo ?></strong>
      <span class="admin-metric__meta">Dalam 7 hari</span>
    </a>
  </div>

  <section class="admin-transactions" aria-labelledby="recent-transactions-title">
    <header class="admin-transactions__header">
      <div>
        <p class="admin-transactions__eyebrow">Aktivitas terbaru</p>
        <h2 id="recent-transactions-title">Transaksi Pembayaran</h2>
      </div>
      <a href="pembayaran/index.php" class="admin-transactions__link">Lihat Semua</a>
    </header>
    <div class="table-responsive admin-table-wrap">
      <table class="table table-pg table-hover align-middle mb-0 admin-table">
        <thead>
          <tr>
            <th>No. Member</th>
            <th>Nama</th>
            <th>Paket</th>
            <th>Total</th>
            <th>Status</th>
            <th>Tanggal</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($recentPay && $recentPay->num_rows > 0): ?>
            <?php while ($r = $recentPay->fetch_assoc()): ?>
              <tr>
                <td><?= e($r['no_member']) ?></td>
                <td><?= e($r['nama_member']) ?></td>
                <td><?= e($r['nama_paket'] ?? ucfirst($r['jenis'])) ?></td>
                <td><?= rupiah($r['total']) ?></td>
                <td>
                  <?php
                  $badge = match ($r['status']) {
                    'disetujui' => 'success',
                    'ditolak' => 'danger',
                    default => 'warning text-dark',
                  };
                  ?>
                  <span class="badge bg-<?= $badge ?>"><?= e(ucfirst($r['status'])) ?></span>
                </td>
                <td class="small text-secondary"><?= e($r['created_at']) ?></td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" class="text-center text-secondary py-4">Belum ada transaksi pembayaran.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>