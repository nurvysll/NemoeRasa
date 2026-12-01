<?php
require_once __DIR__ . '/includes/functions.php';

// Ambil produk dari parameter URL: detail.php?id=matcha
$id = $_GET['id'] ?? '';
if (!isset($produk[$id])) {
    // Produk tidak ditemukan: kembali ke halaman Menu sebelum ada output apa pun
    header('Location: menu.php');
    exit;
}

$p          = $produk[$id];
$labelKat   = $kategori[$p['kategori']]['label'] ?? $p['kategori'];
$jumlah     = 1;
$pesanAwal  = pesanPesanan($p['nama'], $jumlah);

// Rekomendasi: utamakan kategori yang sama, lalu lengkapi dengan menu lain (maksimal 3)
$lain = array_filter($produk, fn($x, $k) => $k !== $id && $x['kategori'] === $p['kategori'], ARRAY_FILTER_USE_BOTH);
$sisa = array_filter($produk, fn($x, $k) => $k !== $id && $x['kategori'] !== $p['kategori'], ARRAY_FILTER_USE_BOTH);
$rekomendasi = array_slice($lain + $sisa, 0, 3, true);

$halaman = 'menu';
$judul   = $p['nama'];
require __DIR__ . '/includes/header.php';
?>

<section class="bagian">
    <div class="wadah">
        <nav class="remah" aria-label="Jejak halaman">
            <a href="menu.php">Menu</a> /
            <a href="menu.php?kategori=<?= e($p['kategori']) ?>"><?= e($labelKat) ?></a> /
            <span><?= e($p['nama']) ?></span>
        </nav>

        <div class="detail">
            <div class="detail-gambar">
                <?= gambar($p['gambar'], 'Gambar besar ' . $p['nama'], $p['warna'], 'detail-ph') ?>
            </div>

            <div class="detail-info">
                <?php if ($p['terlaris']): ?><span class="lencana">Terlaris</span><?php endif; ?>
                <h1><?= e($p['nama']) ?></h1>
                <p class="kat"><?= e($labelKat) ?></p>
                <p class="harga-besar"><?= e(rupiah($p['harga'])) ?></p>
                <p class="deskripsi"><?= e($p['deskripsi']) ?></p>

                <div class="jumlah" data-nama="<?= e($p['nama']) ?>" data-wa="<?= e($site['wa']) ?>" data-sapaan="<?= e($site['nama']) ?>">
                    <label for="jumlah-input">Jumlah</label>
                    <button type="button" class="stepper" id="kurang" aria-label="Kurangi jumlah">&minus;</button>
                    <input type="number" id="jumlah-input" value="<?= (int) $jumlah ?>" min="1" max="99" inputmode="numeric">
                    <button type="button" class="stepper" id="tambah" aria-label="Tambah jumlah">+</button>
                </div>

                <a id="tombol-pesan" class="tombol tombol-gelap tombol-penuh" href="<?= e(linkWA($pesanAwal)) ?>" target="_blank" rel="noopener">Pesan via WhatsApp</a>
                <p class="pesan-otomatis">Pesan otomatis: &ldquo;<span id="pesan-teks"><?= e($pesanAwal) ?></span>&rdquo;</p>
            </div>
        </div>
    </div>
</section>

<section class="bagian bagian-abu">
    <div class="wadah">
        <h2>Rekomendasi Menu Lain</h2>
        <div class="grid-3">
            <?php foreach ($rekomendasi as $rid => $rp) { kartuProduk($rid, $rp, $kategori); } ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
