</main>
<footer class="footer">
  <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
    <div>
      <strong><?= e(config('nama')) ?></strong><br>
      <span class="muted"><?= e(config('tagline')) ?></span>
    </div>
    <div class="muted">
      TikTok <?= e(config('tiktok')) ?> &middot; <a href="<?= e(wa_link()) ?>" target="_blank" rel="noopener">WhatsApp</a><br>
      &copy; <?= date('Y') ?> <?= e(config('nama')) ?>
    </div>
  </div>
</footer>
<a class="wa-float" href="<?= e(wa_link('Halo NemoeRasa, saya mau pesan.')) ?>" target="_blank" rel="noopener" aria-label="Chat WhatsApp">WA</a>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
