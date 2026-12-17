<?php
// Penjaga halaman untuk sesi autentikasi versi terbaru.
// Sebagian besar halaman memakai wajib_peran() melalui header masing-masing.
require_once __DIR__ . '/fungsi.php';

if (!user_login()) {
    go(base_url('login.php'));
}
