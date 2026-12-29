<?php
// Tahan output agar header()/redirect tetap bisa dikirim setelah navbar dicetak.
ob_start();
require_once __DIR__ . '/koneksi.php';

function base_url(string $path = ''): string
{
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $dir = dirname($script);
    // Hapus subdirektori dikenal agar selalu mengarah ke root aplikasi
    $dir = preg_replace('#/(admin(?:/[^/]+)?|owner(?:/[^/]+)?|member|cron|includes)$#', '', $dir);
    $dir = rtrim($dir, '/');
    return $dir . '/' . ltrim($path, '/');
}

function e($s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_check(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419);
        exit('Sesi tidak valid (CSRF). Muat ulang halaman lalu coba lagi.');
    }
}

function user_login(): ?array
{
    return $_SESSION['auth'] ?? null;
}

function user(): ?array
{
    return user_login();
}

function wajib_peran(array $peran, ?string $tujuan = null): void
{
    $u = user_login();
    if (!$u || !in_array($u['role'], $peran, true)) {
        header('Location: ' . ($tujuan ?? base_url('login.php')));
        exit;
    }

    global $koneksi;
    $st = $koneksi->prepare('SELECT role, status_akun FROM users WHERE id = ? LIMIT 1');
    $st->bind_param('i', $u['id']);
    $st->execute();
    $akun = $st->get_result()->fetch_assoc();
    if (!$akun || $akun['role'] !== $u['role'] || $akun['status_akun'] !== 'aktif') {
        unset($_SESSION['auth']);
        session_regenerate_id(true);
        flash('error', 'Sesi akun tidak lagi aktif. Silakan masuk kembali.');
        header('Location: ' . ($tujuan ?? base_url('login.php')));
        exit;
    }
}

function require_role($role, ?string $redirect = null): void
{
    $roles = is_array($role) ? $role : [$role];
    wajib_peran($roles, $redirect);
}

function masuk(array $u): void
{
    session_regenerate_id(true);
    $_SESSION['auth'] = [
        'id' => (int) $u['id'],
        'nama' => $u['nama'],
        'role' => $u['role'],
    ];
    unset($_SESSION['gagal']);
}

function terlalu_banyak_gagal(): bool
{
    $f = $_SESSION['gagal'] ?? ['n' => 0, 't' => 0];
    if (time() - $f['t'] >= 300) {
        $_SESSION['gagal'] = ['n' => 0, 't' => 0];
        return false;
    }
    return $f['n'] >= 5;
}

function catat_gagal(): void
{
    $f = $_SESSION['gagal'] ?? ['n' => 0, 't' => 0];
    $_SESSION['gagal'] = ['n' => $f['n'] + 1, 't' => time()];
}

function hash_palsu(): string
{
    // Hash tetap: waktu respons sama untuk akun yang ada maupun tidak.
    return '$2y$10$GZJTLquxhb4T6oQVP83ULOSVdvF6Z1FuQf0/XBEg2ZF6ZhkodbL9W';
}

function dashboard_url(string $role): string
{
    return match ($role) {
        'owner' => base_url('owner/dashboard.php'),
        'member' => base_url('member/dashboard.php'),
        default => base_url('admin/dashboard.php'),
    };
}

function go(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function rupiah($angka): string
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

function flash(string $key, ?string $message = null)
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    if (isset($_SESSION['flash'][$key])) {
        $msg = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
    return null;
}

function upload_file($fileOrKey, string $subFolder = ''): ?string
{
    $file = is_string($fileOrKey) ? ($_FILES[$fileOrKey] ?? null) : (is_array($fileOrKey) ? $fileOrKey : null);
    if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return null;
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($ext, $allowed, true)) {
        return null;
    }
    if (($file['size'] ?? 0) > 3 * 1024 * 1024) {
        return null;
    }
    // Pastikan isinya benar-benar gambar, bukan hanya nama berekstensi gambar.
    $info = @getimagesize($file['tmp_name']);
    if (!$info || !in_array($info['mime'], ['image/jpeg', 'image/png', 'image/webp'], true)) {
        return null;
    }

    $targetDir = __DIR__ . '/uploads/' . trim($subFolder, '/');
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    $newName = uniqid('pg_', true) . '.' . $ext;
    if (move_uploaded_file($file['tmp_name'], rtrim($targetDir, '/') . '/' . $newName)) {
        return $newName;
    }
    return null;
}

function get_pengaturan(mysqli $koneksi, string $kunci, string $default = ''): string
{
    $st = $koneksi->prepare("SELECT nilai FROM pengaturan WHERE kunci = ? LIMIT 1");
    $st->bind_param('s', $kunci);
    $st->execute();
    $row = $st->get_result()->fetch_assoc();
    return $row ? (string) $row['nilai'] : $default;
}
