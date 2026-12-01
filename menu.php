<?php
$halaman = 'menu';
$judul   = 'Menu';
require __DIR__ . '/includes/header.php';

// Filter kategori lewat parameter URL: menu.php?kategori=kopi
$aktif = $_GET['kategori'] ?? 'semua';
if ($aktif !== 'semua' && !isset($kategori[$aktif])) {
    $aktif = 'semua';
}

$tampil = array_filter($produk, fn($p) => $aktif === 'semua' || $p['kategori'] === $aktif);
?>

<section class="bagian">
    <div class="wadah">
        <h1 class="judul-halaman">Menu</h1>

        <nav class="filter" aria-label="Filter kategori menu">
            <a href="menu.php"<?= $aktif === 'semua' ? ' class="aktif" aria-current="true"' : '' ?>>Semua</a>
            <?php foreach ($kategori as $slug => $k): ?>
                <a href="menu.php?kategori=<?= e($slug) ?>"<?= $aktif === $slug ? ' class="aktif" aria-current="true"' : '' ?>><?= e($k['label']) ?></a>
            <?php endforeach; ?>
        </nav>

        <?php if (count($tampil) === 0): ?>
            <p class="kosong">Belum ada menu di kategori ini. Coba pilih kategori lain.</p>
        <?php else: ?>
            <div class="grid-3">
                <?php foreach ($tampil as $id => $p) { kartuProduk($id, $p, $kategori); } ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
