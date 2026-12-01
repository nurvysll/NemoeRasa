<section class="section">
  <div class="container">
    <nav class="crumb mb-3"><a href="<?= url('katalog') ?>">Menu</a> / <?= e($p['nama']) ?></nav>
    <div class="row g-4 align-items-start">
      <div class="col-md-5"><div class="detail-img"><?= product_img($p) ?></div></div>
      <div class="col-md-7">
        <span class="p-cat"><?= e(kategori_label($p['kategori'])) ?></span>
        <h1 class="mt-1"><?= e($p['nama']) ?> <?php if ($p['terlaris']): ?><span class="badge-best static">Terlaris</span><?php endif; ?></h1>
        <div class="detail-price"><?= rupiah($p['harga']) ?></div>
        <p class="mt-3"><?= e($p['deskripsi']) ?></p>
        <div class="mb-3">
          <label class="form-label fw-semibold" for="jumlah">Jumlah</label>
          <input id="jumlah" type="number" min="1" value="1" class="form-control qty">
        </div>
        <a id="btn-order" class="btn btn-wa btn-lg" target="_blank" rel="noopener"
           data-nama="<?= e($p['nama']) ?>" data-wa="<?= e(config('whatsapp')) ?>"
           href="<?= e(wa_link('Halo NemoeRasa, saya mau pesan ' . $p['nama'] . ' x1.')) ?>">Pesan via WhatsApp</a>
        <p class="muted small mt-2">Pesanan diproses lewat WhatsApp, siap diambil di kedai.</p>
      </div>
    </div>

    <?php if ($lain): ?>
    <h2 class="mt-5 mb-3 h4">Menu lain yang mungkin kamu suka</h2>
    <div class="row g-3">
      <?php foreach (array_slice($lain, 0, 4) as $p): ?>
        <div class="col-6 col-md-3"><?php require __DIR__ . '/_card.php'; ?></div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
