<section class="hero">
  <div class="container">
    <p class="eyebrow">Kedai kopi &amp; matcha</p>
    <h1>Temani tugasmu dengan<br>segelas <span class="hl">NemoeRasa</span></h1>
    <p class="lead-sm"><?= e(config('tagline')) ?>. Dekat sekolah dan kampus, siap dipesan lewat WhatsApp.</p>
    <div class="d-flex flex-wrap gap-2">
      <a class="btn btn-brand" href="<?= url('katalog') ?>">Lihat Menu</a>
      <a class="btn btn-outline-brand" href="<?= url('kontak') ?>">Lokasi Kami</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <h2>Menu Terlaris</h2>
      <a href="<?= url('katalog') ?>">Semua menu &rarr;</a>
    </div>
    <div class="row g-3 g-md-4">
      <?php foreach ($unggulan as $p): ?>
        <div class="col-6 col-md-4"><?php require __DIR__ . '/_card.php'; ?></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <h2 class="mb-4">Pilih Kategori</h2>
    <div class="row g-3">
      <?php foreach ([['kopi','Kopi','Butterscotch dan racikan kopi untuk teman begadang.'],['non-kopi','Non-Kopi','Matcha, coklat, red velvet, dan taro.'],['jajanan','Jajanan','Sempol gurih pendamping minumanmu.']] as [$k,$n,$d]): ?>
        <div class="col-md-4">
          <a class="cat-card" href="<?= url('katalog', ['kategori' => $k]) ?>">
            <h3><?= $n ?></h3><p><?= $d ?></p><span>Lihat &rarr;</span>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container text-center">
    <h2>Mau pesan?</h2>
    <p class="muted mb-3">Pesan langsung lewat WhatsApp, kami siapkan saat kamu datang.</p>
    <a class="btn btn-wa" href="<?= e(wa_link('Halo NemoeRasa, saya mau pesan.')) ?>" target="_blank" rel="noopener">Chat WhatsApp</a>
  </div>
</section>
