<?php
require_once __DIR__ . '/config.php';

function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function rupiah($harga)
{
    if ($harga === null || $harga === '') {
        return 'Harga menyusul';
    }
    return 'Rp ' . number_format((int) $harga, 0, ',', '.');
}

function linkWA($pesan = '')
{
    global $site;
    $url = 'https://wa.me/' . $site['wa'];
    if ($pesan !== '') {
        $url .= '?text=' . rawurlencode($pesan);
    }
    return $url;
}

function pesanPesanan($nama, $jumlah)
{
    global $site;
    return 'Halo ' . $site['nama'] . ', saya mau pesan ' . $nama . ' x' . (int) $jumlah . '.';
}

function gambar($file, $label, $warna = '#E3E3E3', $kelas = '')
{
    $path = __DIR__ . '/../assets/img/' . $file;
    if ($file !== '' && is_file($path)) {
        return '<img class="img ' . e($kelas) . '" src="assets/img/' . e($file) . '" alt="' . e($label) . '" loading="lazy">';
    }
    return '<div class="ph ' . e($kelas) . '" style="--tint:' . e($warna) . '" role="img" aria-label="' . e($label) . '"><span>' . e($label) . '</span></div>';
}

function kartuProduk($id, $p, $kategori)
{
    $label = $kategori[$p['kategori']]['label'] ?? $p['kategori'];
    ?>
    <a class="kartu" href="detail.php?id=<?= e($id) ?>">
        <?= gambar($p['gambar'], 'Gambar ' . $p['nama'], $p['warna']) ?>
        <h3><?= e($p['nama']) ?></h3>
        <p class="kat"><?= e($label) ?></p>
        <p class="harga"><?= e(rupiah($p['harga'])) ?></p>
    </a>
    <?php
}
