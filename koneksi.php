<?php
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

$host = "localhost";
$username = "root";
$password = "";
$database = "pangeran_gym";

// Opsional: salin config.local.php.example menjadi config.local.php untuk memakai
// user/sandi database sendiri tanpa mengubah file ini.
if (is_file(__DIR__ . '/config.local.php')) {
    $cfg = require __DIR__ . '/config.local.php';
    $host     = $cfg['host'] ?? $host;
    $username = $cfg['username'] ?? $username;
    $password = $cfg['password'] ?? $password;
    $database = $cfg['database'] ?? $database;
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $koneksi = new mysqli($host, $username, $password, $database);
} catch (mysqli_sql_exception $e) {
    error_log('Koneksi database gagal: ' . $e->getMessage());
    http_response_code(500);
    exit('Layanan sedang tidak tersedia. Silakan coba beberapa saat lagi.');
}

if ($koneksi->connect_error) {
    die("Koneksi database gagal: " . $koneksi->connect_error);
}
$koneksi->set_charset("utf8mb4");
function redirect($url, $tipe, $teks)
{
    $_SESSION['pesan'] = [
        'tipe' => $tipe,
        'teks' => $teks
    ];
    header("Location: $url");
    exit;
}
