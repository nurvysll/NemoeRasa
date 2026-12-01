<section class="page-head"><div class="container">
  <h1>Kontak &amp; Lokasi</h1>
  <p class="muted">Pesan lewat WhatsApp atau mampir langsung ke kedai.</p>
</div></section>
<section class="section pt-0"><div class="container">
  <div class="row g-4">
    <div class="col-md-5">
      <div class="info-box">
        <dl class="info">
          <dt>WhatsApp</dt><dd>+<?= e(config('whatsapp')) ?></dd>
          <dt>TikTok</dt><dd><?= e(config('tiktok')) ?></dd>
          <dt>Alamat</dt><dd><?= e(config('alamat')) ?></dd>
          <dt>Jam buka</dt><dd><?= e(config('jam_buka')) ?></dd>
        </dl>
        <a class="btn btn-wa w-100" href="<?= e(wa_link('Halo NemoeRasa, saya mau tanya/pesan.')) ?>" target="_blank" rel="noopener">Chat WhatsApp</a>
        <?php if (config('maps_link')): ?>
          <a class="btn btn-outline-brand w-100 mt-2" href="<?= e(config('maps_link')) ?>" target="_blank" rel="noopener">Buka di Google Maps</a>
        <?php endif; ?>
      </div>
    </div>
    <div class="col-md-7">
      <?php if (config('maps_embed')): ?>
        <iframe class="map" src="<?= e(config('maps_embed')) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Lokasi NemoeRasa"></iframe>
      <?php else: ?>
        <div class="map map-empty">Peta lokasi belum diatur.<br><small>Isi <code>maps_embed</code> di app/config.php</small></div>
      <?php endif; ?>
    </div>
  </div>
</div></section>
