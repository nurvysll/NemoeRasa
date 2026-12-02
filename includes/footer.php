</main>

<footer class="footer">
    <div class="wadah footer-isi">
        <strong><?= e($site['nama']) ?></strong>
        <p class="footer-info">
            <a href="<?= e(linkWA()) ?>" target="_blank" rel="noopener">WhatsApp</a>
            <span aria-hidden="true">&middot;</span>
            <a href="<?= e($site['tiktok_url']) ?>" target="_blank" rel="noopener">TikTok</a>
            <span aria-hidden="true">&middot;</span>
            <span><?= e($site['alamat']) ?></span>
        </p>
    </div>
</footer>

<script src="assets/js/main.js"></script>
</body>
</html>
