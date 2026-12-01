<?php
// Front controller: semua halaman lewat file ini (index.php?page=...)
require __DIR__ . '/app/helpers.php';

$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'home':
        render('home', ['title' => 'Beranda', 'unggulan' => array_filter(products(), fn($p) => $p['terlaris'])]);
        break;
    case 'profil':
        render('profil', ['title' => 'Tentang Kami']);
        break;
    case 'katalog':
        $kat = $_GET['kategori'] ?? 'semua';
        $list = $kat === 'semua' ? products() : array_filter(products(), fn($p) => $p['kategori'] === $kat);
        render('katalog', ['title' => 'Menu', 'kat' => $kat, 'list' => $list]);
        break;
    case 'detail':
        $p = find_product($_GET['id'] ?? '');
        if (!$p) { http_response_code(404); render('404', ['title' => 'Tidak ditemukan']); break; }
        $lain = array_filter(products(), fn($x) => $x['slug'] !== $p['slug'] && $x['kategori'] === $p['kategori']);
        render('detail', ['title' => $p['nama'], 'p' => $p, 'lain' => $lain]);
        break;
    case 'kontak':
        render('kontak', ['title' => 'Kontak & Lokasi']);
        break;
    default:
        http_response_code(404);
        render('404', ['title' => 'Tidak ditemukan']);
}
