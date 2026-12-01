<?php
$halaman = 'kontak';
$judul   = 'Kontak & Lokasi';
require __DIR__ . '/includes/header.php';

$info = [
    'WhatsApp' => $site['wa_tampil'],
    'TikTok'   => $site['tiktok_user'],
    'Alamat'   => $site['alamat'],
    'Jam Buka' => $site['jam_buka'],
];
?>

<section class="bagian">
    <div class="wadah">
        <h1 class="judul-halaman">Kontak &amp; Lokasi</h1>

        <div class="dua-kolom kontak-grid">
            <div>
                <?php foreach ($info as $label => $isi): ?>
                    <div class="info-kotak">
                        <h2><?= e($label) ?></h2>
                        <p><?= e($isi) ?></p>
                    </div>
                <?php endforeach; ?>

                <div class="tombol-baris">
                    <a class="tombol tombol-gelap" href="<?= e(linkWA('Halo ' . $site['nama'] . ', saya mau bertanya.')) ?>" target="_blank" rel="noopener">Chat WhatsApp</a>
                    <a class="tombol tombol-garis" href="<?= e($site['maps_url']) ?>" target="_blank" rel="noopener">Google Maps</a>
                </div>
            </div>

            <div class="peta">
                <?php if ($site['maps_embed'] !== ''): ?>
                    <iframe src="<?= e($site['maps_embed']) ?>" title="Peta lokasi <?= e($site['nama']) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                <?php else: ?>
                    <div class="ph peta-ph" role="img" aria-label="Peta lokasi" style="--tint:#A9C48A"><span>Peta lokasi</span></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
