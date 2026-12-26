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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $nama   = trim($_POST['nama'] ?? '');
    $email  = strtolower(trim($_POST['email'] ?? ''));
    $pass   = $_POST['password'] ?? '';
    $pass2  = $_POST['password2'] ?? '';

    if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Nama wajib diisi dan username harus berupa email yang valid.';
    } elseif ($pass !== '' && strlen($pass) < 6) {
        $error = 'Kata sandi baru minimal 6 karakter.';
    } elseif ($pass !== $pass2) {
        $error = 'Konfirmasi kata sandi tidak sama.';
    } else {
        $cek = $koneksi->prepare("SELECT id FROM users WHERE email = ? AND id <> ? LIMIT 1");
        $cek->bind_param('si', $email, $id);
        $cek->execute();
        if ($cek->get_result()->fetch_assoc()) {
            $error = 'Username (email) sudah dipakai akun lain.';
        } else {
            if ($pass !== '') {
                $hash = password_hash($pass, PASSWORD_DEFAULT);
                $up = $koneksi->prepare("UPDATE users SET nama = ?, email = ?, password = ? WHERE id = ?");
                $up->bind_param('sssi', $nama, $email, $hash, $id);
            } else {
                $up = $koneksi->prepare("UPDATE users SET nama = ?, email = ? WHERE id = ?");
                $up->bind_param('ssi', $nama, $email, $id);
            }
            if ($up->execute()) {
                flash('success', 'Akun ' . $nama . ' berhasil diperbarui.');
                go('index.php');
            }
            $error = 'Gagal menyimpan perubahan. Coba lagi.';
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
            <label class="form-label small">Nama</label>
            <input type="text" name="nama" class="form-control" value="<?= e($nama) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label small">Username (email untuk login)</label>
            <input type="email" name="email" class="form-control" value="<?= e($email) ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-label small">Kata sandi baru <span class="text-secondary">(kosongkan jika tidak diubah)</span></label>
            <input type="password" name="password" class="form-control" minlength="6">
          </div>
          <div class="mb-3">
            <label class="form-label small">Ulangi kata sandi baru</label>
            <input type="password" name="password2" class="form-control" minlength="6">
          </div>
          <button type="submit" class="btn btn-pg w-100">Simpan Perubahan</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
