<?php
require_once __DIR__ . '/../../fungsi.php';
wajib_peran(['owner'], base_url('login.php'));

$error = '';
$nama = '';
$email = '';
$noHp = '';
$role = 'admin';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $nama = trim($_POST['nama'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $noHp = trim($_POST['no_hp'] ?? '');
    $role = $_POST['role'] ?? '';
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';
    $noHpDb = $noHp === '' ? null : $noHp;

    if ($nama === '' || mb_strlen($nama) > 100) {
        $error = 'Nama wajib diisi dan maksimal 100 karakter.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
        $error = 'Email tidak valid atau melebihi 120 karakter.';
    } elseif ($noHp !== '' && !preg_match('/^[0-9+\- ]{8,20}$/', $noHp)) {
        $error = 'No. HP harus berisi 8–20 angka, spasi, atau tanda +/-.';
    } elseif (!in_array($role, ['admin', 'kasir'], true)) {
        $error = 'Peran akun tidak valid.';
    } elseif (strlen($password) < 8) {
        $error = 'Kata sandi minimal 8 karakter.';
    } elseif ($password !== $password2) {
        $error = 'Konfirmasi kata sandi tidak sama.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $koneksi->begin_transaction();
        try {
            $st = $koneksi->prepare(
                "INSERT INTO users (nama, email, no_hp, password, role) VALUES (?, ?, ?, ?, ?)"
            );
            $st->bind_param('sssss', $nama, $email, $noHpDb, $hash, $role);
            $st->execute();
            $reset = $koneksi->prepare('DELETE FROM password_reset_tokens WHERE email = ?');
            $reset->bind_param('s', $email);
            $reset->execute();
            $koneksi->commit();

            flash('success', 'Akun ' . $nama . ' berhasil ditambahkan.');
            go('index.php');
        } catch (mysqli_sql_exception $ex) {
            $koneksi->rollback();
            if ($ex->getCode() === 1062) {
                $error = 'Email sudah digunakan akun lain.';
            } else {
                error_log('Gagal menambahkan akun admin: ' . $ex->getMessage());
                $error = 'Gagal menyimpan akun. Silakan coba lagi.';
            }
        }
    }
}

$page_title = 'Tambah Admin — Pangeran Gym';
require_once __DIR__ . '/../../includes/header_owner.php';
?>
<div class="mb-3">
  <a href="index.php" class="btn btn-outline-light btn-sm">&larr; Kembali ke Daftar Admin</a>
</div>

<div class="row">
  <div class="col-lg-6">
    <div class="card card-pg owner-account-form">
      <div class="card-header fw-bold">Tambah Akun Admin</div>
      <div class="card-body">
        <?php if ($error): ?>
          <div class="alert alert-danger py-2 small"><?= e($error) ?></div>
        <?php endif; ?>
        <form method="post" autocomplete="off">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <div class="mb-3">
            <label for="nama" class="form-label small">Nama</label>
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
            <label for="role" class="form-label small">Peran</label>
            <select id="role" name="role" class="form-select" required>
              <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>Admin</option>
              <option value="kasir" <?= $role === 'kasir' ? 'selected' : '' ?>>Kasir</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="password" class="form-label small">Kata sandi (minimal 8 karakter)</label>
            <input id="password" type="password" name="password" class="form-control" minlength="8" required>
          </div>
          <div class="mb-3">
            <label for="password2" class="form-label small">Ulangi kata sandi</label>
            <input id="password2" type="password" name="password2" class="form-control" minlength="8" required>
          </div>
          <button type="submit" class="btn btn-pg w-100">Simpan Admin</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
