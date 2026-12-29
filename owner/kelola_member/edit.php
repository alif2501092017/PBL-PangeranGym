<?php
require_once __DIR__ . '/../../fungsi.php';
wajib_peran(['owner'], base_url('login.php'));

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    flash('error', 'Data member tidak valid.');
    go('index.php');
}

$st = $koneksi->prepare(
    "SELECT m.id, m.status, m.aktif_sampai, u.id AS user_id, u.nama, u.email, u.no_hp
     FROM members m
     JOIN users u ON u.id = m.user_id
     WHERE m.id = ? AND u.role = 'member'
     LIMIT 1"
);
$st->bind_param('i', $id);
$st->execute();
$member = $st->get_result()->fetch_assoc();
if (!$member) {
    flash('error', 'Data member tidak ditemukan.');
    go('index.php');
}

$error = '';
$nama = $member['nama'];
$email = $member['email'];
$noHp = $member['no_hp'] ?? '';
$status = $member['status'];
$aktifSampai = $member['aktif_sampai'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $nama = trim($_POST['nama'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $noHp = trim($_POST['no_hp'] ?? '');
    $status = $_POST['status'] ?? '';
    $aktifSampai = trim($_POST['aktif_sampai'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';
    $noHpDb = $noHp === '' ? null : $noHp;
    $aktifSampaiDb = $aktifSampai === '' ? null : $aktifSampai;

    if ($nama === '' || mb_strlen($nama) > 100) {
        $error = 'Nama wajib diisi dan maksimal 100 karakter.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
        $error = 'Email tidak valid atau melebihi 120 karakter.';
    } elseif ($noHp !== '' && !preg_match('/^[0-9+\- ]{8,20}$/', $noHp)) {
        $error = 'No. HP harus berisi 8–20 angka, spasi, atau tanda +/-.';
    } elseif (!in_array($status, ['menunggu', 'aktif', 'jatuh_tempo', 'nonaktif'], true)) {
        $error = 'Status keanggotaan tidak valid.';
    } elseif ($aktifSampai !== '' && (
        !($tanggal = DateTime::createFromFormat('!Y-m-d', $aktifSampai)) ||
        $tanggal->format('Y-m-d') !== $aktifSampai
    )) {
        $error = 'Tanggal aktif sampai tidak valid.';
    } elseif ($password !== '' && strlen($password) < 8) {
        $error = 'Kata sandi baru minimal 8 karakter.';
    } elseif ($password !== $password2) {
        $error = 'Konfirmasi kata sandi tidak sama.';
    } else {
        $check = $koneksi->prepare("SELECT id FROM users WHERE email = ? AND id <> ? LIMIT 1");
        $check->bind_param('si', $email, $member['user_id']);
        $check->execute();
        if ($check->get_result()->fetch_assoc()) {
            $error = 'Email sudah digunakan akun lain.';
        } else {
            $akunStatus = $status === 'nonaktif' ? 'nonaktif' : 'aktif';
            $koneksi->begin_transaction();
            try {
                if ($password !== '') {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $updateUser = $koneksi->prepare(
                        "UPDATE users SET nama = ?, email = ?, no_hp = ?, status_akun = ?, password = ?
                         WHERE id = ? AND role = 'member'"
                    );
                    $updateUser->bind_param(
                        'sssssi',
                        $nama,
                        $email,
                        $noHpDb,
                        $akunStatus,
                        $hash,
                        $member['user_id']
                    );
                } else {
                    $updateUser = $koneksi->prepare(
                        "UPDATE users SET nama = ?, email = ?, no_hp = ?, status_akun = ?
                         WHERE id = ? AND role = 'member'"
                    );
                    $updateUser->bind_param(
                        'ssssi',
                        $nama,
                        $email,
                        $noHpDb,
                        $akunStatus,
                        $member['user_id']
                    );
                }
                $updateUser->execute();

                $updateMember = $koneksi->prepare(
                    'UPDATE members SET status = ?, aktif_sampai = ? WHERE id = ?'
                );
                $updateMember->bind_param('ssi', $status, $aktifSampaiDb, $id);
                $updateMember->execute();
                if ($email !== $member['email'] || $password !== '') {
                    $reset = $koneksi->prepare(
                        'DELETE FROM password_reset_tokens WHERE email = ? OR email = ?'
                    );
                    $reset->bind_param('ss', $member['email'], $email);
                    $reset->execute();
                }
                $koneksi->commit();

                flash('success', 'Data member ' . $nama . ' berhasil diperbarui.');
                go('index.php');
            } catch (mysqli_sql_exception $ex) {
                $koneksi->rollback();
                if ($ex->getCode() === 1062) {
                    $error = 'Email sudah digunakan akun lain.';
                } else {
                    error_log('Gagal mengubah data member: ' . $ex->getMessage());
                    $error = 'Gagal menyimpan perubahan. Silakan coba lagi.';
                }
            }
        }
    }
}

$page_title = 'Ubah Member — Pangeran Gym';
require_once __DIR__ . '/../../includes/header_owner.php';
?>
<div class="mb-3">
  <a href="index.php" class="btn btn-outline-light btn-sm">&larr; Kembali ke Daftar Member</a>
</div>

<div class="row">
  <div class="col-lg-7">
    <div class="card card-pg">
      <div class="card-header fw-bold">Ubah Data Member</div>
      <div class="card-body">
        <?php if ($error): ?>
          <div class="alert alert-danger py-2 small"><?= e($error) ?></div>
        <?php endif; ?>
        <form method="post" autocomplete="off">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <div class="mb-3">
            <label for="nama" class="form-label small">Nama lengkap</label>
            <input id="nama" type="text" name="nama" class="form-control" maxlength="100" value="<?= e($nama) ?>" required>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label small">Email untuk login</label>
            <input id="email" type="email" name="email" class="form-control" maxlength="120" value="<?= e($email) ?>" required>
          </div>
          <div class="mb-3">
            <label for="no_hp" class="form-label small">No. HP (opsional)</label>
            <input id="no_hp" type="text" name="no_hp" class="form-control" maxlength="20" value="<?= e($noHp) ?>">
          </div>
          <div class="mb-3">
            <label for="status" class="form-label small">Status keanggotaan</label>
            <select id="status" name="status" class="form-select" required>
              <?php foreach (['menunggu', 'aktif', 'jatuh_tempo', 'nonaktif'] as $pilihanStatus): ?>
                <option value="<?= e($pilihanStatus) ?>" <?= $status === $pilihanStatus ? 'selected' : '' ?>>
                  <?= e(ucfirst(str_replace('_', ' ', $pilihanStatus))) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label for="aktif_sampai" class="form-label small">Aktif sampai (opsional)</label>
            <input id="aktif_sampai" type="date" name="aktif_sampai" class="form-control" value="<?= e($aktifSampai) ?>">
          </div>
          <div class="mb-3">
            <label for="password" class="form-label small">Kata sandi baru (kosongkan jika tidak diubah)</label>
            <input id="password" type="password" name="password" class="form-control" minlength="8">
          </div>
          <div class="mb-3">
            <label for="password2" class="form-label small">Ulangi kata sandi baru</label>
            <input id="password2" type="password" name="password2" class="form-control" minlength="8">
          </div>
          <button type="submit" class="btn btn-pg w-100">Simpan Perubahan</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
