<?php
require_once __DIR__ . '/../fungsi.php';

// Lewat web hanya untuk admin; cron memakai: php cron/kirim_pengingat.php
if (PHP_SAPI !== 'cli') {
    wajib_peran(['admin'], base_url('login.php'));
}

// Tandai member yang masa aktifnya sudah lewat.
$koneksi->query("UPDATE members SET status = 'jatuh_tempo' WHERE status = 'aktif' AND aktif_sampai < CURDATE()");

$cfg = $koneksi->query("SELECT * FROM pengaturan_pengingat WHERE id = 1")->fetch_assoc();
$jt  = $koneksi->query("SELECT * FROM v_member_jatuh_tempo");
$terkirim = 0;

// Dipersiapkan sekali, dipakai ulang untuk semua member.
$ins = $koneksi->prepare(
    "INSERT IGNORE INTO notifikasi (member_id, tipe, kanal, jatuh_tempo, judul, isi, status_kirim, dikirim_pada)
     VALUES (?, ?, 'aplikasi', ?, ?, ?, 'terkirim', NOW())"
);
$bMember = 0; $bTipe = ''; $bJatuh = ''; $bJudul = ''; $bIsi = '';
$ins->bind_param('issss', $bMember, $bTipe, $bJatuh, $bJudul, $bIsi);

if ($cfg && $jt) {
    while ($m = $jt->fetch_assoc()) {
        $sisa = (int) $m['sisa_hari'];
        $tipe = null;
        if ($sisa === 7 && !empty($cfg['kirim_h7'])) $tipe = 'pengingat_h7';
        elseif ($sisa === 3 && !empty($cfg['kirim_h3'])) $tipe = 'pengingat_h3';
        elseif ($sisa <= 1 && !empty($cfg['kirim_h1'])) $tipe = 'pengingat_h1';

        if ($tipe) {
            $pesan = str_replace(
                ['{nama}', '{tanggal}'],
                [$m['nama'], $m['aktif_sampai']],
                $cfg['template_pesan']
            );
            $judul = 'Pengingat Masa Aktif Membership (' . strtoupper(str_replace('pengingat_', 'H-', $tipe)) . ')';
            $bMember = (int) $m['member_id'];
            $bTipe   = $tipe;
            $bJatuh  = $m['aktif_sampai'];
            $bJudul  = $judul;
            $bIsi    = $pesan;
            $ins->execute();
            if ($ins->affected_rows > 0) {
                $terkirim++;
            }
        }
    }
}

if (isset($_GET['manual'])) {
    flash('success', "Proses pengingat selesai. {$terkirim} notifikasi baru dikirim.");
    go('../admin/pengingat/index.php');
}

echo "Pengingat selesai dijalankan (" . date('Y-m-d H:i:s') . "). Terkirim: {$terkirim}\n";
