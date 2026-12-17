<?php
require_once __DIR__ . '/../../fungsi.php';
wajib_peran(['admin', 'kasir'], base_url('login.php'));

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    go('index.php');
}

csrf_check();
$id = (int) ($_POST['id'] ?? 0);
$aksi = $_POST['aksi'] ?? '';
$alasan = trim($_POST['alasan'] ?? '');
$adminId = user_login()['id'];

$st = $koneksi->prepare(
    "SELECT p.*, m.aktif_sampai
     FROM pembayaran p
     JOIN members m ON m.id = p.member_id
     WHERE p.id = ? LIMIT 1"
);
$st->bind_param('i', $id);
$st->execute();
$pay = $st->get_result()->fetch_assoc();

if (!$pay || $pay['status'] !== 'menunggu') {
    flash('error', 'Transaksi tidak valid atau sudah diproses.');
    go('index.php');
}

try {
    $koneksi->begin_transaction();

    if ($aksi === 'setujui') {
        $noStruk = 'STR-' . date('Ymd') . '-' . str_pad((string) $id, 5, '0', STR_PAD_LEFT);
        $up = $koneksi->prepare(
            "UPDATE pembayaran
             SET status = 'disetujui', diverifikasi_oleh = ?, diverifikasi_pada = NOW(), no_struk = ?
             WHERE id = ? AND status = 'menunggu'"
        );
        $up->bind_param('isi', $adminId, $noStruk, $id);
        $up->execute();
        if ($up->affected_rows !== 1) {
            throw new RuntimeException('Transaksi sudah diproses pengguna lain.');
        }

        // Update status member & tanggal aktif_sampai
        $upM = $koneksi->prepare(
            "UPDATE members
             SET status = 'aktif',
                 paket_id = COALESCE(?, paket_id),
                 aktif_sampai = ?
             WHERE id = ?"
        );
        $upM->bind_param('isi', $pay['paket_id'], $pay['periode_akhir'], $pay['member_id']);
        $upM->execute();

        // Kirim notifikasi ke member
        $judul = 'Pembayaran Disetujui (' . $noStruk . ')';
        $isi = 'Pembayaran Anda sebesar ' . rupiah($pay['total']) . ' telah diverifikasi. Keanggotaan aktif sampai ' . $pay['periode_akhir'] . '.';
        $nt = $koneksi->prepare(
            "INSERT INTO notifikasi (member_id, pembayaran_id, tipe, kanal, judul, isi, status_kirim, dikirim_pada)
             VALUES (?, ?, 'pembayaran_terverifikasi', 'aplikasi', ?, ?, 'terkirim', NOW())"
        );
        $nt->bind_param('iiss', $pay['member_id'], $id, $judul, $isi);
        $nt->execute();

        flash('success', 'Pembayaran disetujui dan keanggotaan member telah diaktifkan.');
    } elseif ($aksi === 'tolak') {
        $alasanFinal = mb_substr($alasan !== '' ? $alasan : 'Bukti pembayaran tidak valid.', 0, 255);
        $up = $koneksi->prepare(
            "UPDATE pembayaran
             SET status = 'ditolak', alasan_tolak = ?, diverifikasi_oleh = ?, diverifikasi_pada = NOW()
             WHERE id = ? AND status = 'menunggu'"
        );
        $up->bind_param('sii', $alasanFinal, $adminId, $id);
        $up->execute();
        if ($up->affected_rows !== 1) {
            throw new RuntimeException('Transaksi sudah diproses pengguna lain.');
        }

        $judul = 'Pembayaran Ditolak';
        $isi = 'Mohon maaf, pembayaran Anda ditolak. Alasan: ' . $alasanFinal;
        $nt = $koneksi->prepare(
            "INSERT INTO notifikasi (member_id, pembayaran_id, tipe, kanal, judul, isi, status_kirim, dikirim_pada)
             VALUES (?, ?, 'pembayaran_ditolak', 'aplikasi', ?, ?, 'terkirim', NOW())"
        );
        $nt->bind_param('iiss', $pay['member_id'], $id, $judul, $isi);
        $nt->execute();

        flash('success', 'Pembayaran ditolak dan notifikasi telah dikirim ke member.');
    }

    $koneksi->commit();
} catch (Throwable $e) {
    $koneksi->rollback();
    error_log((string) $e);
    flash('error', 'Pembayaran tidak dapat diproses. Muat ulang daftar lalu cek statusnya.');
}

go('index.php');
