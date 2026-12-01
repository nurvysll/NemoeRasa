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
                <p>NemoeRasa adalah usaha minuman dan jajanan yang berdiri sekitar 3&ndash;4 bulan lalu, dekat sekolah dan kampus. Kami fokus pada minuman: kopi, non-kopi, dan beberapa jajanan pendamping.</p>
                <p>Kami ingin jadi tempat singkat yang menyenangkan di sela jam belajar dan jam kerja, dengan rasa yang enak dan harga yang bersahabat.</p>

                <h2 class="sub">Target Pelanggan</h2>
                <ul class="pil-daftar">
                    <?php foreach ($target as $t): ?>
                        <li><?= e($t) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div>
                <?= gambar('kedai.jpg', 'Foto kedai / suasana', '#B9A5D8', 'kedai-ph') ?>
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
