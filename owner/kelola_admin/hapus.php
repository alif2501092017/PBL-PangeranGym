<?php
require_once __DIR__ . '/../../fungsi.php';
wajib_peran(['owner'], base_url('login.php'));

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    go('index.php');
}

csrf_check();
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    flash('error', 'Akun admin tidak valid.');
    go('index.php');
}

$koneksi->begin_transaction();
try {
    $check = $koneksi->prepare("SELECT id, nama, email FROM users WHERE id = ? AND role IN ('admin','kasir') FOR UPDATE");
    $check->bind_param('i', $id);
    $check->execute();
    $akun = $check->get_result()->fetch_assoc();
    if (!$akun) {
        $koneksi->rollback();
        flash('error', 'Akun admin tidak ditemukan.');
        go('index.php');
    }

    $delete = $koneksi->prepare("DELETE FROM users WHERE id = ? AND role IN ('admin','kasir')");
    $delete->bind_param('i', $id);
    $delete->execute();
    $reset = $koneksi->prepare('DELETE FROM password_reset_tokens WHERE email = ?');
    $reset->bind_param('s', $akun['email']);
    $reset->execute();
    $koneksi->commit();

    flash('success', 'Akun ' . $akun['nama'] . ' berhasil dihapus.');
    go('index.php');
} catch (mysqli_sql_exception $ex) {
    $koneksi->rollback();
    error_log('Gagal menghapus akun admin: ' . $ex->getMessage());
    flash('error', 'Gagal menghapus akun admin. Silakan coba lagi.');
    go('index.php');
}
