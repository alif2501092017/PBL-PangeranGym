<?php
// Proses POST dilakukan sebelum header dimuat supaya redirect (header Location) aman.
require_once __DIR__ . '/../../fungsi.php';
wajib_peran(['owner'], base_url('login.php'));

$id = (int) ($_GET['id'] ?? 0);

// Hanya akun admin/kasir yang boleh diubah lewat halaman ini.
$st = $koneksi->prepare("SELECT id, nama, email, no_hp, role FROM users WHERE id = ? AND role IN ('admin','kasir') LIMIT 1");
$st->bind_param('i', $id);
$st->execute();
$akun = $st->get_result()->fetch_assoc();

if (!$akun) {
    flash('error', 'Akun admin tidak ditemukan.');
    go('index.php');
}

$error = '';
$nama  = $akun['nama'];
$email = $akun['email'];
$noHp = $akun['no_hp'] ?? '';
$role = $akun['role'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $nama   = trim($_POST['nama'] ?? '');
    $email  = strtolower(trim($_POST['email'] ?? ''));
    $noHp = trim($_POST['no_hp'] ?? '');
    $role = $_POST['role'] ?? '';
    $pass   = $_POST['password'] ?? '';
    $pass2  = $_POST['password2'] ?? '';
    $noHpDb = $noHp === '' ? null : $noHp;

    if ($nama === '' || mb_strlen($nama) > 100) {
        $error = 'Nama wajib diisi dan maksimal 100 karakter.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
        $error = 'Email tidak valid atau melebihi 120 karakter.';
    } elseif ($noHp !== '' && !preg_match('/^[0-9+\- ]{8,20}$/', $noHp)) {
        $error = 'No. HP harus berisi 8–20 angka, spasi, atau tanda +/-.';
    } elseif (!in_array($role, ['admin', 'kasir'], true)) {
        $error = 'Peran akun tidak valid.';
    } elseif ($pass !== '' && strlen($pass) < 8) {
        $error = 'Kata sandi baru minimal 8 karakter.';
    } elseif ($pass !== $pass2) {
        $error = 'Konfirmasi kata sandi tidak sama.';
    } else {
        $cek = $koneksi->prepare("SELECT id FROM users WHERE email = ? AND id <> ? LIMIT 1");
        $cek->bind_param('si', $email, $id);
        $cek->execute();
        if ($cek->get_result()->fetch_assoc()) {
            $error = 'Username (email) sudah dipakai akun lain.';
        } else {
            $koneksi->begin_transaction();
            try {
                if ($pass !== '') {
                    $hash = password_hash($pass, PASSWORD_DEFAULT);
                    $up = $koneksi->prepare(
                        "UPDATE users SET nama = ?, email = ?, no_hp = ?, role = ?, password = ? WHERE id = ? AND role IN ('admin','kasir')"
                    );
                    $up->bind_param('sssssi', $nama, $email, $noHpDb, $role, $hash, $id);
                } else {
                    $up = $koneksi->prepare(
                        "UPDATE users SET nama = ?, email = ?, no_hp = ?, role = ? WHERE id = ? AND role IN ('admin','kasir')"
                    );
                    $up->bind_param('ssssi', $nama, $email, $noHpDb, $role, $id);
                }
                $up->execute();
                if ($email !== $akun['email'] || $pass !== '') {
                    $reset = $koneksi->prepare(
                        'DELETE FROM password_reset_tokens WHERE email = ? OR email = ?'
                    );
                    $reset->bind_param('ss', $akun['email'], $email);
                    $reset->execute();
                }
                $koneksi->commit();

                flash('success', 'Akun ' . $nama . ' berhasil diperbarui.');
                go('index.php');
            } catch (mysqli_sql_exception $ex) {
                $koneksi->rollback();
                if ($ex->getCode() === 1062) {
                    $error = 'Username (email) sudah dipakai akun lain.';
                } else {
                    error_log('Gagal mengubah akun admin: ' . $ex->getMessage());
                    $error = 'Gagal menyimpan perubahan. Coba lagi.';
                }
            }
        }
    }
}

$page_title = 'Ubah Akun Admin — Pangeran Gym';
require_once __DIR__ . '/../../includes/header_owner.php';
?>
<div class="mb-3">
  <a href="index.php" class="btn btn-outline-light btn-sm">&larr; Kembali ke Daftar Admin</a>
</div>

<div class="row">
  <div class="col-lg-6">
    <div class="card card-pg">
      <div class="card-header fw-bold">Ubah Akun <?= e(ucfirst($akun['role'])) ?></div>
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
            <label for="password" class="form-label small">Kata sandi baru <span class="text-secondary">(kosongkan jika tidak diubah)</span></label>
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
