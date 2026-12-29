<?php
require_once __DIR__ . '/../../fungsi.php';
wajib_peran(['owner'], base_url('login.php'));

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    go('index.php');
}

csrf_check();
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    flash('error', 'Data member tidak valid.');
    go('index.php');
}

$koneksi->begin_transaction();
try {
    $check = $koneksi->prepare(
        "SELECT m.id, m.user_id, u.nama, u.email, u.status_akun
         FROM members m
         JOIN users u ON u.id = m.user_id
         WHERE m.id = ? AND u.role = 'member'
         FOR UPDATE"
    );
    $check->bind_param('i', $id);
    $check->execute();
    $member = $check->get_result()->fetch_assoc();
    if (!$member) {
        $koneksi->rollback();
        flash('error', 'Data member tidak ditemukan.');
        go('index.php');
    }

    $archiveMember = $koneksi->prepare("UPDATE members SET status = 'nonaktif' WHERE id = ?");
    $archiveMember->bind_param('i', $id);
    $archiveMember->execute();

    $archiveUser = $koneksi->prepare("UPDATE users SET status_akun = 'nonaktif' WHERE id = ? AND role = 'member'");
    $archiveUser->bind_param('i', $member['user_id']);
    $archiveUser->execute();
    $reset = $koneksi->prepare('DELETE FROM password_reset_tokens WHERE email = ?');
    $reset->bind_param('s', $member['email']);
    $reset->execute();
    $koneksi->commit();

    flash('success', 'Member ' . $member['nama'] . ' berhasil diarsipkan. Riwayat transaksi tetap tersimpan.');
    go('index.php');
} catch (mysqli_sql_exception $ex) {
    $koneksi->rollback();
    error_log('Gagal mengarsipkan member: ' . $ex->getMessage());
    flash('error', 'Gagal mengarsipkan member. Silakan coba lagi.');
    go('index.php');
}
