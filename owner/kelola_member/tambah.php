<?php
require_once __DIR__ . '/../../fungsi.php';
wajib_peran(['owner'], base_url('login.php'));

$error = '';
$nama = '';
$email = '';
$noHp = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $nama = trim($_POST['nama'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $noHp = trim($_POST['no_hp'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';
    $noHpDb = $noHp === '' ? null : $noHp;

    if ($nama === '' || mb_strlen($nama) > 100) {
        $error = 'Nama wajib diisi dan maksimal 100 karakter.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
        $error = 'Email tidak valid atau melebihi 120 karakter.';
    } elseif ($noHp !== '' && !preg_match('/^[0-9+\- ]{8,20}$/', $noHp)) {
        $error = 'No. HP harus berisi 8–20 angka, spasi, atau tanda +/-.';
    } elseif (strlen($password) < 8) {
        $error = 'Kata sandi minimal 8 karakter.';
    } elseif ($password !== $password2) {
        $error = 'Konfirmasi kata sandi tidak sama.';
    } else {
        $koneksi->begin_transaction();
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $user = $koneksi->prepare(
                "INSERT INTO users (nama, email, no_hp, password, role) VALUES (?, ?, ?, ?, 'member')"
            );
            $user->bind_param('ssss', $nama, $email, $noHpDb, $hash);
            $user->execute();
            $userId = (int) $koneksi->insert_id;

            $noMember = 'PG' . date('ym') . str_pad((string) $userId, 5, '0', STR_PAD_LEFT);
            $member = $koneksi->prepare(
                "INSERT INTO members (user_id, no_member, status, tanggal_daftar) VALUES (?, ?, 'menunggu', CURDATE())"
            );
            $member->bind_param('is', $userId, $noMember);
            $member->execute();
            $reset = $koneksi->prepare('DELETE FROM password_reset_tokens WHERE email = ?');
            $reset->bind_param('s', $email);
            $reset->execute();
            $koneksi->commit();

            flash('success', 'Akun member ' . $nama . ' berhasil ditambahkan.');
            go('index.php');
        } catch (mysqli_sql_exception $ex) {
            $koneksi->rollback();
            if ($ex->getCode() === 1062) {
                $error = 'Email sudah digunakan akun lain.';
            } else {
                error_log('Gagal menambahkan akun member: ' . $ex->getMessage());
                $error = 'Gagal menyimpan akun member. Silakan coba lagi.';
            }
        }
    }
}

$page_title = 'Tambah Member — Pangeran Gym';
require_once __DIR__ . '/../../includes/header_owner.php';
?>
<div class="mb-3">
  <a href="index.php" class="btn btn-outline-light btn-sm">&larr; Kembali ke Daftar Member</a>
</div>

<div class="row">
  <div class="col-lg-6">
    <div class="card card-pg owner-account-form">
      <div class="card-header fw-bold">Tambah Member</div>
      <div class="card-body">
        <?php if ($error): ?>
          <div class="alert alert-danger py-2 small"><?= e($error) ?></div>
        <?php endif; ?>
        <p class="small text-secondary">Akun baru mendapat status keanggotaan Menunggu dan nomor member otomatis.</p>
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
            <label for="password" class="form-label small">Kata sandi (minimal 8 karakter)</label>
            <input id="password" type="password" name="password" class="form-control" minlength="8" required>
          </div>
          <div class="mb-3">
            <label for="password2" class="form-label small">Ulangi kata sandi</label>
            <input id="password2" type="password" name="password2" class="form-control" minlength="8" required>
          </div>
          <button type="submit" class="btn btn-pg w-100">Simpan Member</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
