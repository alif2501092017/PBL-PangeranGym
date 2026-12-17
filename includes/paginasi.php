<?php
function halaman_sekarang(): int
{
    return max(1, min(100000, (int) ($_GET['hal'] ?? 1)));
}

function tombol_halaman(bool $adaLagi): void
{
    $hal = halaman_sekarang();
    if ($hal === 1 && !$adaLagi) return;
    echo '<div class="d-flex justify-content-between my-3">';
    echo $hal > 1 ? '<a class="btn btn-outline-light btn-sm" href="?' . e(http_build_query(['hal' => $hal - 1] + $_GET)) . '">&larr; Sebelumnya</a>' : '<span></span>';
    echo $adaLagi ? '<a class="btn btn-outline-light btn-sm" href="?' . e(http_build_query(['hal' => $hal + 1] + $_GET)) . '">Berikutnya &rarr;</a>' : '<span></span>';
    echo '</div>';
}
