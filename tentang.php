<?php
$halaman = 'tentang';
$judul   = 'Tentang Kami';
require __DIR__ . '/includes/header.php';

$target = ['Pelajar', 'Mahasiswa', 'Pekerja'];
?>

<section class="bagian">
    <div class="wadah">
        <h1 class="judul-halaman">Tentang Kami</h1>

        <div class="dua-kolom">
            <div>
                <h2>Cerita Kami</h2>
                <p>Berawal dari melihat para pelajar, mahasiswa, dan pekerja yang butuh jeda sejenak di tengah kesibukan, NemoeRasa hadir sebagai tempat untuk bertemu, melepas penat, dan menemukan rasa yang pas.</p> 
                <p>Kami percaya istirahat tidak harus mahal dan tidak harus lama. Cukup segelas minuman yang nikmat dan camilan hangat, semuanya diracik dengan sepenuh hati.</p>

                <h2 class="sub">Target Pelanggan</h2>
                <ul class="pil-daftar">
                    <?php foreach ($target as $t): ?>
                        <li><?= e($t) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div>
                <?= gambar('kedai.webp', 'Foto kedai / suasana', '#B9A5D8', 'kedai-ph') ?>
            </div>
        </div>

        <div class="identitas">
            <h2>Identitas Usaha</h2>
            <dl>
                <div><dt>Nama usaha</dt><dd><?= e($site['nama']) ?></dd></div>
                <div><dt>Pemilik</dt><dd><?= e($site['pemilik']) ?></dd></div>
                <div><dt>Jenis usaha</dt><dd><?= e($site['jenis_usaha']) ?></dd></div>
                <div><dt>Tahun berdiri</dt><dd><?= e($site['tahun']) ?></dd></div>
                <div><dt>Alamat</dt><dd><?= e($site['alamat']) ?></dd></div>
                <div><dt>TikTok</dt><dd><?= e($site['tiktok_user']) ?></dd></div>
            </dl>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
