<?php
$halaman = 'beranda';
require __DIR__ . '/includes/header.php';

// Menu terlaris: ambil produk bertanda 'terlaris', maksimal 3
$terlaris = array_slice(array_filter($produk, fn($p) => $p['terlaris']), 0, 3, true);
?>

<section class="hero">
    <div class="wadah hero-isi">
        <div class="hero-teks">
            <h1><?= e($site['tagline']) ?></h1>
            <p>Minuman kopi, non-kopi, dan jajanan untuk pelajar, mahasiswa, dan pekerja. Dekat sekolah dan kampus, siap menemani jam belajar dan jam kerjamu.</p>
            <div class="tombol-baris">
                <a class="tombol tombol-gelap" href="menu.php">Lihat Menu</a>
                <a class="tombol tombol-garis" href="kontak.php">Lokasi Kami</a>
            </div>
        </div>
        <div class="hero-gambar">
            <?= gambar('hero.jpg', 'Foto minuman utama', '#F0C16B', 'hero-ph') ?>
        </div>
    </div>
</section>

<section class="bagian bagian-abu">
    <div class="wadah">
        <h2>Menu Terlaris</h2>
        <div class="grid-3">
            <?php foreach ($terlaris as $id => $p) { kartuProduk($id, $p, $kategori); } ?>
        </div>
    </div>
</section>

<section class="bagian">
    <div class="wadah">
        <h2>Pilihan Kategori</h2>
        <div class="grid-3">
            <?php foreach ($kategori as $slug => $k): ?>
                <a class="kategori-kotak" href="menu.php?kategori=<?= e($slug) ?>" style="--tint:<?= e($k['warna']) ?>">
                    <?= e($k['label']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="cta">
    <div class="wadah cta-isi">
        <h2>Pesan lewat WhatsApp, kapan saja</h2>
        <a class="tombol tombol-putih" href="<?= e(linkWA('Halo ' . $site['nama'] . ', saya mau pesan.')) ?>" target="_blank" rel="noopener">Chat WhatsApp</a>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
