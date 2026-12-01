<?php
require_once __DIR__ . '/functions.php';

// Setiap halaman mengisi $halaman ('beranda', 'menu', 'tentang', 'kontak') dan $judul sebelum memanggil header.
$halaman = $halaman ?? '';
$judul   = isset($judul) ? $judul . ' | ' . $site['nama'] : $site['nama'] . ' - ' . $site['tagline'];

$navigasi = [
    'beranda' => ['index.php',   'Beranda'],
    'menu'    => ['menu.php',    'Menu'],
    'tentang' => ['tentang.php', 'Tentang Kami'],
    'kontak'  => ['kontak.php',  'Kontak & Lokasi'],
];
$logo = is_file(__DIR__ . '/../assets/img/logo.png');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?></title>
    <meta name="description" content="NemoeRasa menjual minuman kopi, non-kopi, dan jajanan untuk pelajar, mahasiswa, dan pekerja.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<a class="lewati" href="#konten">Langsung ke konten</a>

<header class="header">
    <div class="wadah header-isi">
        <a class="logo" href="index.php" aria-label="<?= e($site['nama']) ?> - Beranda">
            <?php if ($logo): ?>
                <img src="assets/img/logo.png" alt="Logo <?= e($site['nama']) ?>">
            <?php else: ?>
                <span class="logo-kotak">LOGO <?= e($site['nama']) ?></span>
            <?php endif; ?>
        </a>

        <button class="nav-tombol" type="button" aria-expanded="false" aria-controls="nav-utama">
            <span class="sr">Buka menu navigasi</span>
            <span class="garis" aria-hidden="true"></span>
        </button>

        <nav id="nav-utama" class="nav" aria-label="Navigasi utama">
            <?php foreach ($navigasi as $kunci => [$url, $teks]): ?>
                <a href="<?= e($url) ?>"<?= $halaman === $kunci ? ' class="aktif" aria-current="page"' : '' ?>><?= e($teks) ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>

<main id="konten">
