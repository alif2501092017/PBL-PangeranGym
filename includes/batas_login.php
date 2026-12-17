<?php
// Pembatas percobaan login di database (tidak bisa direset dengan menghapus cookie).
function kunci_login(string $identitas): string
{
    return hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . '|' . strtolower($identitas));
}

// Membuat tabel otomatis, jadi tidak perlu impor SQL manual.
function siapkan_tabel_login(mysqli $db): void
{
    $db->query('CREATE TABLE IF NOT EXISTS login_percobaan (
        kunci CHAR(64) NOT NULL PRIMARY KEY,
        jumlah INT UNSIGNED NOT NULL DEFAULT 0,
        terakhir DATETIME NOT NULL
    ) ENGINE=InnoDB');
}

function login_diblokir(mysqli $db, string $identitas): bool
{
    siapkan_tabel_login($db);
    $k = kunci_login($identitas);
    $st = $db->prepare('SELECT 1 FROM login_percobaan WHERE kunci = ? AND jumlah >= 5 AND terakhir > NOW() - INTERVAL 5 MINUTE');
    $st->bind_param('s', $k);
    $st->execute();
    return (bool) $st->get_result()->fetch_row();
}

function login_gagal(mysqli $db, string $identitas): void
{
    $k = kunci_login($identitas);
    $st = $db->prepare('INSERT INTO login_percobaan (kunci, jumlah, terakhir) VALUES (?, 1, NOW())
        ON DUPLICATE KEY UPDATE jumlah = IF(terakhir > NOW() - INTERVAL 5 MINUTE, jumlah + 1, 1), terakhir = NOW()');
    $st->bind_param('s', $k);
    $st->execute();
}

function login_berhasil(mysqli $db, string $identitas): void
{
    $k = kunci_login($identitas);
    $st = $db->prepare('DELETE FROM login_percobaan WHERE kunci = ?');
    $st->bind_param('s', $k);
    $st->execute();
}
