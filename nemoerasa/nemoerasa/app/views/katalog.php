<section class="page-head"><div class="container">
  <h1>Menu</h1>
  <p class="muted">Pilih minuman dan jajanan favoritmu.</p>
</div></section>
<section class="section pt-0"><div class="container">
  <div class="tabs mb-4">
    <?php foreach (['semua' => 'Semua', 'kopi' => 'Kopi', 'non-kopi' => 'Non-Kopi', 'jajanan' => 'Jajanan'] as $k => $l): ?>
      <a class="tab <?= $kat === $k ? 'on' : '' ?>" href="<?= url('katalog', $k === 'semua' ? [] : ['kategori' => $k]) ?>"><?= $l ?></a>
    <?php endforeach; ?>
  </div>
  <?php if (!$list): ?>
    <p class="muted">Belum ada menu di kategori ini.</p>
  <?php endif; ?>
  <div class="row g-3 g-md-4">
    <?php foreach ($list as $p): ?>
      <div class="col-6 col-md-4 col-lg-3"><?php require __DIR__ . '/_card.php'; ?></div>
    <?php endforeach; ?>
  </div>
</div></section>
