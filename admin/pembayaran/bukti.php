<?php
require_once __DIR__ . '/../../fungsi.php';
wajib_peran(['admin', 'kasir'], base_url('login.php'));

$id = (int) ($_GET['id'] ?? 0);
$st = $koneksi->prepare('SELECT bukti_transfer FROM pembayaran WHERE id = ?');
$st->bind_param('i', $id);
$st->execute();
$nama = basename((string) ($st->get_result()->fetch_assoc()['bukti_transfer'] ?? ''));
$path = __DIR__ . '/../../uploads/bukti/' . $nama;
$info = ($nama !== '' && is_file($path)) ? getimagesize($path) : false;
if (!$info) { http_response_code(404); exit('Bukti tidak ditemukan.'); }

ob_end_clean();
header('Content-Type: ' . $info['mime']);
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');
readfile($path);
