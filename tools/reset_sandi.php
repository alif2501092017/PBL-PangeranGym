<?php
// Pakai dari terminal: php tools/reset_sandi.php email@contoh.com
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once __DIR__ . '/../fungsi.php';

$email = strtolower(trim($argv[1] ?? ''));
$baru  = bin2hex(random_bytes(6));
$hash  = password_hash($baru, PASSWORD_DEFAULT);
$st = $koneksi->prepare('UPDATE users SET password = ? WHERE email = ?');
$st->bind_param('ss', $hash, $email);
$st->execute();
echo $st->affected_rows === 1 ? "Sandi sementara: $baru\n" : "Email tidak ditemukan.\n";
