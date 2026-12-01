<?php
function config(string $key = null) {
    static $c = null;
    $c ??= require __DIR__ . '/config.php';
    return $key === null ? $c : ($c[$key] ?? '');
}

function products(): array {
    static $p = null;
    $p ??= require __DIR__ . '/data/products.php';
    return $p;
}

function find_product(string $slug): ?array {
    foreach (products() as $p) if ($p['slug'] === $slug) return $p;
    return null;
}

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function rupiah(int $n): string { return 'Rp ' . number_format($n, 0, ',', '.'); }

function url(string $page = 'home', array $params = []): string {
    $q = $page === 'home' ? [] : ['page' => $page];
    return 'index.php' . ($q + $params ? '?' . http_build_query($q + $params) : '');
}

function wa_link(string $text = ''): string {
    return 'https://wa.me/' . config('whatsapp') . ($text ? '?text=' . rawurlencode($text) : '');
}

function kategori_label(string $k): string {
    return ['kopi' => 'Kopi', 'non-kopi' => 'Non-Kopi', 'jajanan' => 'Jajanan'][$k] ?? ucfirst($k);
}

// Gambar produk: pakai file jika ada, kalau tidak pakai blok warna dengan inisial.
function product_img(array $p, string $class = ''): string {
    $file = $p['gambar'] ?? '';
    if ($file && is_file(__DIR__ . '/../assets/img/products/' . $file)) {
        return '<img class="' . e($class) . '" src="assets/img/products/' . e($file) . '" alt="' . e($p['nama']) . '">';
    }
    $c = e($p['warna'] ?? '#cccccc');
    return '<div class="img-fallback ' . e($class) . '" style="--c:' . $c . '" role="img" aria-label="' . e($p['nama']) . '"><span>' . e(mb_substr($p['nama'], 0, 1)) . '</span></div>';
}

function render(string $view, array $data = []): void {
    extract($data);
    $path = __DIR__ . '/views/' . $view . '.php';
    require __DIR__ . '/views/layout_top.php';
    require $path;
    require __DIR__ . '/views/layout_bottom.php';
}
