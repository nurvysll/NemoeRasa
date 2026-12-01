<section class="page-head"><div class="container">
  <h1>Tentang Kami</h1>
  <p class="muted">Kenali NemoeRasa lebih dekat.</p>
</div></section>
<section class="section pt-0"><div class="container">
  <div class="row g-4">
    <div class="col-lg-7">
      <h2 class="h4">Cerita Kami</h2>
      <p><?= e(config('nama')) ?> berdiri sekitar tiga sampai empat bulan lalu di dekat sekolah dan kampus. Banyak mahasiswa yang begadang mengerjakan tugas dan butuh kopi, sementara anak sekolah suka minuman yang manis. Dari situ kami memilih fokus pada minuman: kopi, matcha, coklat, dan aneka rasa seperti red velvet dan taro.</p>
      <p>Supaya tidak hanya minum, kami juga menjual sempol sebagai jajanan gurih pendamping. Setiap pesanan dikerjakan langsung saat dipesan.</p>
      <h2 class="h4 mt-4">Untuk Siapa?</h2>
      <p>Pelanggan utama kami adalah pelajar dan mahasiswa. Para pekerja yang lewat pun sering mampir membeli.</p>
    </div>
    <div class="col-lg-5">
      <div class="info-box">
        <h3 class="h6 text-uppercase muted">Identitas Usaha</h3>
        <dl class="info">
          <dt>Nama usaha</dt><dd><?= e(config('nama')) ?></dd>
          <dt>Pemilik</dt><dd><?= e(config('pemilik')) ?></dd>
          <dt>Jenis usaha</dt><dd>Kedai minuman &amp; jajanan</dd>
          <dt>Berdiri</dt><dd><?= e(config('berdiri')) ?></dd>
          <dt>Alamat</dt><dd><?= e(config('alamat')) ?></dd>
          <dt>Media sosial</dt><dd>TikTok <?= e(config('tiktok')) ?></dd>
        </dl>
      </div>
    </div>
  </div>
</div></section>
