<a class="p-card" href="<?= url('detail', ['id' => $p['slug']]) ?>">
  <div class="p-img"><?= product_img($p) ?><?php if ($p['terlaris']): ?><span class="badge-best">Terlaris</span><?php endif; ?></div>
  <div class="p-body">
    <span class="p-cat"><?= e(kategori_label($p['kategori'])) ?></span>
    <h3><?= e($p['nama']) ?></h3>
    <div class="p-price"><?= rupiah($p['harga']) ?></div>
  </div>
</a>
