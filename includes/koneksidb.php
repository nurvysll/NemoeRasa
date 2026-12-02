<?php
$db = new mysqli('localhost', 'root', '', 'nemoerasa');

if ($db->connect_errno) {
    exit('Maaf, data menu belum bisa dimuat.');
}
$db->set_charset('utf8mb4');

$produk = [];
$hasil = $db->query('SELECT slug, nama, kategori, harga, gambar, warna, terlaris, deskripsi FROM produk ORDER BY id');

while ($baris = $hasil->fetch_assoc()) {
    $slug = $baris['slug'];
    unset($baris['slug']);
    $baris['terlaris'] = (bool) $baris['terlaris'];
    $produk[$slug] = $baris;
}