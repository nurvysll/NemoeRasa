<section class="hero">
  <div class="rail d-none d-lg-flex" aria-label="Media sosial">
    <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" title="WhatsApp">WA</a>
    <span title="TikTok <?= e(config('tiktok')) ?>">TT</span>
    <span title="Instagram <?= e(config('instagram')) ?>">IG</span>
  </div>
  <div class="container">
    <div class="row align-items-center g-4">
      <div class="col-lg-6 order-2 order-lg-1">
        <p class="eyebrow">NemoeRasa &middot; kedai kopi &amp; matcha</p>
        <h1 class="hero-title">Kopi &amp;<br>Matcha</h1>
        <div class="bar"></div>
        <div class="mini-icons" aria-hidden="true">
          <svg viewBox="0 0 28 44"><path d="M3 4h22l-3 36H6z" fill="none" stroke="#f1ead9" stroke-width="2"/><path d="M5 18h18l-1.6 20H6.6z" fill="#b9783f"/></svg>
          <svg viewBox="0 0 28 44"><path d="M3 4h22l-3 36H6z" fill="none" stroke="#f1ead9" stroke-width="2"/><path d="M5 18h18l-1.6 20H6.6z" fill="#8fae6b"/></svg>
          <svg viewBox="0 0 28 44"><path d="M3 4h22l-3 36H6z" fill="none" stroke="#f1ead9" stroke-width="2"/><path d="M5 18h18l-1.6 20H6.6z" fill="#6b4132"/></svg>
        </div>
        <p class="hero-sub">Teman tugas anak kampus &amp; sekolah</p>
        <p class="lead-sm"><?= e(config('tagline')) ?>. Dekat sekolah dan kampus, siap dipesan lewat WhatsApp.</p>
        <div class="d-flex flex-wrap gap-2">
          <a class="btn btn-brand" href="<?= url('katalog') ?>">Lihat Menu</a>
          <a class="btn btn-outline-brand" href="<?= url('kontak') ?>">Lokasi Kami</a>
        </div>
      </div>
      <div class="col-lg-6 order-1 order-lg-2">
        <?php require __DIR__ . '/_hero_art.php'; ?>
      </div>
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
