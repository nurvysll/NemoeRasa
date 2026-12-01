<?php
// Ilustrasi piring hero (SVG buatan sendiri). Kalau ada foto assets/img/hero.png, foto dipakai.
if (is_file(__DIR__ . '/../../assets/img/hero.png')): ?>
  <img class="hero-photo" src="assets/img/hero.png" alt="Menu NemoeRasa">
<?php else: ?>
<svg class="hero-art" viewBox="0 0 400 400" role="img" aria-label="Piring berisi kopi butterscotch, matcha, dan coklat">
  <defs>
    <radialGradient id="plate" cx="50%" cy="45%" r="55%"><stop offset="0" stop-color="#7d8581"/><stop offset="1" stop-color="#4b524f"/></radialGradient>
    <radialGradient id="cream" cx="40%" cy="35%" r="70%"><stop offset="0" stop-color="#fffdf6"/><stop offset="1" stop-color="#e8dcc2"/></radialGradient>
    <g id="bean"><ellipse rx="9" ry="6" fill="#4a2c1b"/><path d="M-8 0 Q0 -3 8 0" stroke="#2a190f" stroke-width="1.4" fill="none"/></g>
  </defs>
  <circle cx="200" cy="200" r="192" fill="url(#plate)"/>
  <circle cx="200" cy="200" r="170" fill="#3c4340" opacity=".55"/>
  <g>
    <use href="#bean" transform="translate(60 150) rotate(20)"/><use href="#bean" transform="translate(88 118) rotate(-35)"/>
    <use href="#bean" transform="translate(110 205) rotate(70)"/><use href="#bean" transform="translate(70 235) rotate(-10)"/>
    <use href="#bean" transform="translate(135 270) rotate(45)"/><use href="#bean" transform="translate(190 330) rotate(-50)"/>
    <use href="#bean" transform="translate(250 95) rotate(15)"/><use href="#bean" transform="translate(300 330) rotate(60)"/>
    <use href="#bean" transform="translate(345 245) rotate(-20)"/><use href="#bean" transform="translate(150 80) rotate(80)"/>
    <use href="#bean" transform="translate(225 52) rotate(-5)"/><use href="#bean" transform="translate(50 190) rotate(40)"/>
    <use href="#bean" transform="translate(240 345) rotate(25)"/><use href="#bean" transform="translate(100 310) rotate(-65)"/>
  </g>
  <!-- Butterscotch coffee (tengah-kiri) -->
  <g transform="translate(150 215)">
    <circle r="62" fill="#e9e4d8"/><circle r="52" fill="#b9783f"/><circle r="40" fill="#8a5428"/>
    <path d="M-28 -6 Q-10 -26 8 -12 T30 6" stroke="#f3d9a2" stroke-width="7" fill="none" stroke-linecap="round" opacity=".9"/>
  </g>
  <!-- Matcha (kanan-atas) -->
  <g transform="translate(290 135)">
    <circle r="54" fill="#eceae2"/><circle r="45" fill="#8fae6b"/>
    <circle r="30" fill="url(#cream)"/><circle r="18" fill="#fffdf6"/><circle r="8" fill="#e8dcc2"/>
  </g>
  <!-- Coklat (kanan-bawah) -->
  <g transform="translate(278 285)">
    <circle r="54" fill="#eceae2"/><circle r="45" fill="#6b4132"/>
    <circle r="31" fill="url(#cream)"/>
    <path d="M-22 -12 Q-6 -26 8 -12 T24 4 M-20 8 Q-4 -4 10 10 T22 18" stroke="#3b2218" stroke-width="5" fill="none" stroke-linecap="round"/>
  </g>
</svg>
<?php endif; ?>
