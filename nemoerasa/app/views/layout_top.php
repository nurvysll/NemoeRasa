<?php $cur = $_GET['page'] ?? 'home'; ?>
<!doctype html>
<html lang="id" data-bs-theme="dark">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> | <?= e(config('nama')) ?></title>
<meta name="description" content="<?= e(config('nama')) ?> - <?= e(config('tagline')) ?>">
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-md sticky-top nav-main">
  <div class="container">
    <a class="navbar-brand brand" href="<?= url() ?>">Nemoe<span>Rasa</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Buka menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto align-items-md-center gap-md-1">
        <?php foreach ([['home','Beranda'],['katalog','Menu'],['profil','Tentang Kami'],['kontak','Kontak & Lokasi']] as [$k,$l]): ?>
          <li class="nav-item"><a class="nav-link <?= ($cur===$k || ($k==='katalog' && $cur==='detail')) ? 'active' : '' ?>" href="<?= url($k) ?>"><?= $l ?></a></li>
        <?php endforeach; ?>
        <li class="nav-item ms-md-2"><a class="btn btn-wa btn-sm" href="<?= e(wa_link('Halo NemoeRasa, saya mau pesan.')) ?>" target="_blank" rel="noopener">Pesan via WA</a></li>
      </ul>
    </div>
  </div>
</nav>
<main>
