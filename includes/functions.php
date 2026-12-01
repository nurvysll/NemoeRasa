<?php
require_once __DIR__ . '/config.php';

/** Escape output agar aman dari XSS */
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

/** Format harga ke Rupiah, atau teks cadangan jika belum diisi */
function rupiah($harga)
{
    if ($harga === null || $harga === '') {
        return 'Harga menyusul';
    }
    return 'Rp ' . number_format((int) $harga, 0, ',', '.');
}

/** Link WhatsApp dengan pesan otomatis */
function linkWA($pesan = '')
{
    global $site;
    $url = 'https://wa.me/' . $site['wa'];
    if ($pesan !== '') {
        $url .= '?text=' . rawurlencode($pesan);
    }
    return $url;
}

/** Pesan otomatis pemesanan */
function pesanPesanan($nama, $jumlah)
{
    global $site;
    return 'Halo ' . $site['nama'] . ', saya mau pesan ' . $nama . ' x' . (int) $jumlah . '.';
}

/**
 * Tampilkan gambar produk. Jika file belum ada di assets/img/,
 * tampil kotak placeholder berwarna sesuai wireframe.
 */
function gambar($file, $label, $warna = '#E3E3E3', $kelas = '')
{
    $path = __DIR__ . '/../assets/img/' . $file;
    if ($file !== '' && is_file($path)) {
        return '<img class="img ' . e($kelas) . '" src="assets/img/' . e($file) . '" alt="' . e($label) . '" loading="lazy">';
    }
    return '<div class="ph ' . e($kelas) . '" style="--tint:' . e($warna) . '" role="img" aria-label="' . e($label) . '"><span>' . e($label) . '</span></div>';
}

/** Cetak kartu produk (dipakai di Beranda, Menu, dan Detail) */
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
