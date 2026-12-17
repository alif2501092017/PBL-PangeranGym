<?php
// Pakai dari terminal:  php tools/buat_owner.php owner@contoh.com "Nama Owner" [sandi]
// Menggantikan langkah manual database/tambah_owner.sql (aman dijalankan berulang).
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once __DIR__ . '/../fungsi.php';

$email = strtolower(trim($argv[1] ?? ''));
$nama  = trim($argv[2] ?? 'Owner Pangeran Gym');
$sandi = $argv[3] ?? bin2hex(random_bytes(6));
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($sandi) < 6) {
    exit("Pemakaian: php tools/buat_owner.php email \"Nama\" [sandi minimal 6 karakter]\n");
}

$koneksi->query("ALTER TABLE users MODIFY role ENUM('owner','admin','kasir','member') NOT NULL DEFAULT 'member'");

$st = $koneksi->prepare('SELECT role FROM users WHERE email = ?');
$st->bind_param('s', $email);
$st->execute();
$ada = $st->get_result()->fetch_assoc();
if ($ada && $ada['role'] !== 'owner') {
    exit("Email itu sudah dipakai akun {$ada['role']}. Pilih email lain.\n");
}

$hash = password_hash($sandi, PASSWORD_DEFAULT);
$hp   = null;
$st = $koneksi->prepare("INSERT INTO users (nama, email, no_hp, password, role) VALUES (?, ?, ?, ?, 'owner')
    ON DUPLICATE KEY UPDATE nama = VALUES(nama), password = VALUES(password)");
$st->bind_param('ssss', $nama, $email, $hp, $hash);
$st->execute();
echo "Owner siap. Email: $email  Sandi: $sandi\n";
