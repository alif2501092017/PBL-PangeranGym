<?php
$page_title = 'Pembayaran Tunai — Pangeran Gym';
require_once __DIR__ . '/../../includes/header_admin.php';

$members = $koneksi->query(
    "SELECT m.id, m.no_member, m.status, m.aktif_sampai, u.nama
     FROM members m
     JOIN users u ON u.id = m.user_id
     ORDER BY u.nama ASC"
);
$pakets = $koneksi->query("SELECT * FROM paket WHERE aktif = 1 ORDER BY durasi_bulan ASC");
$biayaDaftarDefault = (float) get_pengaturan($koneksi, 'biaya_pendaftaran', '50000');

// Cari id metode tunai
$metodeRes = $koneksi->query("SELECT id FROM metode_pembayaran WHERE tipe = 'tunai' AND aktif = 1 LIMIT 1")->fetch_assoc();
$metodeTunaiId = (int) ($metodeRes['id'] ?? 3);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $memberId = (int) ($_POST['member_id'] ?? 0);
    $paketId  = (int) ($_POST['paket_id'] ?? 0);
    $jenis    = ($_POST['jenis'] ?? 'bulanan') === 'pertama' ? 'pertama' : 'bulanan';
    $adminId  = (int) user_login()['id'];

    try {
        $koneksi->begin_transaction();

        // Kunci data member agar dua transaksi bersamaan tidak mengaktifkan masa aktif ganda.
        $stMem = $koneksi->prepare("SELECT * FROM members WHERE id = ? FOR UPDATE");
        $stMem->bind_param('i', $memberId);
        $stMem->execute();
        $mem = $stMem->get_result()->fetch_assoc();

        $stPkt = $koneksi->prepare("SELECT * FROM paket WHERE id = ? AND aktif = 1 LIMIT 1");
        $stPkt->bind_param('i', $paketId);
        $stPkt->execute();
        $pkt = $stPkt->get_result()->fetch_assoc();

        $stMetode = $koneksi->prepare("SELECT id FROM metode_pembayaran WHERE id = ? AND tipe = 'tunai' AND aktif = 1 LIMIT 1");
        $stMetode->bind_param('i', $metodeTunaiId);
        $stMetode->execute();
        $metodeValid = $stMetode->get_result()->fetch_assoc();

        if (!$mem || !$pkt || !$metodeValid) {
            throw new RuntimeException('Member, paket, atau metode pembayaran tidak valid.');
        }

        $cek = $koneksi->prepare("SELECT id FROM pembayaran WHERE member_id = ? AND status = 'disetujui' LIMIT 1");
        $cek->bind_param('i', $memberId);
        $cek->execute();
        $sudahPernahBayar = (bool) $cek->get_result()->fetch_assoc();

        $cekPending = $koneksi->prepare("SELECT id FROM pembayaran WHERE member_id = ? AND status = 'menunggu' LIMIT 1");
        $cekPending->bind_param('i', $memberId);
        $cekPending->execute();
        $adaPending = (bool) $cekPending->get_result()->fetch_assoc();

        $cekGanda = $koneksi->prepare("SELECT id FROM pembayaran WHERE member_id = ? AND metode_id = ? AND created_at > NOW() - INTERVAL 1 MINUTE LIMIT 1");
        $cekGanda->bind_param('ii', $memberId, $metodeTunaiId);
        $cekGanda->execute();
        if ($cekGanda->get_result()->fetch_assoc()) {
            throw new RuntimeException('Pembayaran tunai member ini baru saja dicatat. Cek riwayat sebelum mengulang.');
        }

        if ($adaPending) {
            throw new RuntimeException('Member masih memiliki pembayaran yang menunggu verifikasi.');
        }
        if ($jenis === 'pertama' && $sudahPernahBayar) {
            throw new RuntimeException('Pembayaran pertama sudah pernah dilakukan. Pilih perpanjangan bulanan.');
        }
        if ($jenis === 'bulanan' && !$sudahPernahBayar) {
            throw new RuntimeException('Member belum memiliki pembayaran pertama. Pilih pendaftaran pertama.');
        }

        $mulai = (!empty($mem['aktif_sampai']) && $mem['aktif_sampai'] >= date('Y-m-d'))
            ? date('Y-m-d', strtotime($mem['aktif_sampai'] . ' +1 day'))
            : date('Y-m-d');
        $akhir = date('Y-m-d', strtotime($mulai . ' +' . (int) $pkt['durasi_bulan'] . ' months'));

        $biayaDaftar = $jenis === 'pertama' ? $biayaDaftarDefault : 0.0;
        $jumlah = (float) $pkt['harga'];
        $total  = $jumlah + $biayaDaftar;
        $noStruk = 'STR-' . date('YmdHis') . '-' . $memberId;

        $ins = $koneksi->prepare(
            "INSERT INTO pembayaran
             (member_id, paket_id, metode_id, jenis, periode_mulai, periode_akhir, biaya_pendaftaran, jumlah, total, status, jatuh_tempo, dibuat_oleh, diverifikasi_oleh, diverifikasi_pada, no_struk)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'disetujui', ?, ?, ?, NOW(), ?)"
        );
        $ins->bind_param(
            'iiisssdddsiis',
            $memberId,
            $paketId,
            $metodeTunaiId,
            $jenis,
            $mulai,
            $akhir,
            $biayaDaftar,
            $jumlah,
            $total,
            $akhir,
            $adminId,
            $adminId,
            $noStruk
        );
        $ins->execute();

        $upM = $koneksi->prepare("UPDATE members SET status = 'aktif', paket_id = ?, aktif_sampai = ? WHERE id = ?");
        $upM->bind_param('isi', $paketId, $akhir, $memberId);
        $upM->execute();

        $koneksi->commit();
        flash('success', 'Pembayaran tunai berhasil dicatat (' . $noStruk . '). Masa aktif sampai ' . $akhir . '.');
        go('index.php');
    } catch (Throwable $e) {
        try { $koneksi->rollback(); } catch (Throwable $ignored) {}
        error_log((string) $e);
        $sebab = ($e instanceof RuntimeException && !($e instanceof mysqli_sql_exception))
            ? $e->getMessage() : 'Terjadi kesalahan sistem.';
        flash('error', 'Gagal mencatat pembayaran tunai: ' . $sebab);
        go('tunai.php'); // tanpa ini pesan baru muncul di halaman berikutnya
    }
}
?>
<div class="row justify-content-center">
  <div class="col-lg-6">
    <div class="card card-pg">
      <div class="card-header fw-bold">Input Pembayaran Tunai di Kasir</div>
      <div class="card-body">
        <form method="post">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

          <div class="mb-3">
            <label class="form-label">Pilih Member</label>
            <select name="member_id" class="form-select" required>
              <option value="">-- Pilih Member --</option>
              <?php while ($m = $members->fetch_assoc()): ?>
                <option value="<?= (int) $m['id'] ?>">
                  <?= e($m['no_member']) ?> — <?= e($m['nama']) ?> (<?= e($m['status']) ?>)
                </option>
              <?php endwhile; ?>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Jenis Pembayaran</label>
            <select name="jenis" class="form-select">
              <option value="bulanan">Perpanjangan Bulanan</option>
              <option value="pertama">Pendaftaran Pertama (+ Biaya Daftar <?= rupiah($biayaDaftarDefault) ?>)</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Paket Membership</label>
            <select name="paket_id" class="form-select" required>
              <?php while ($p = $pakets->fetch_assoc()): ?>
                <option value="<?= (int) $p['id'] ?>">
                  <?= e($p['nama']) ?> — <?= rupiah($p['harga']) ?> (<?= (int) $p['durasi_bulan'] ?> Bulan)
                </option>
              <?php endwhile; ?>
            </select>
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-pg">Simpan &amp; Aktifkan Member</button>
            <a href="index.php" class="btn btn-outline-light">Batal</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
