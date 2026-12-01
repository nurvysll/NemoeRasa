<?php
/**
 * KONFIGURASI & DATA NemoeRasa
 * Semua teks bertanda [KURUNG SIKU] di wireframe ada di sini.
 * Ganti nilainya sesuai data asli dari pemilik UMKM, tanpa perlu mengubah file lain.
 */

$site = [
    'nama'        => 'NemoeRasa',
    'tagline'     => 'Temani tugasmu dengan segelas NemoeRasa',
    'pemilik'     => '[NAMA PEMILIK]',
    'jenis_usaha' => 'Minuman & jajanan',
    'tahun'       => '[TAHUN]',
    'alamat'      => '[ALAMAT]',
    'jam_buka'    => '[JAM BUKA]',

    // Nomor WhatsApp format internasional tanpa +, spasi, atau strip. Contoh: 6281234567890
    'wa'          => '6281234567890',
    'wa_tampil'   => '[NOMOR WA]',

    'tiktok_user' => '[@AKUN]',
    'tiktok_url'  => 'https://www.tiktok.com/',

    // Link tombol "Google Maps" dan kode embed peta (isi dengan URL "src" dari Google Maps > Bagikan > Sematkan peta)
    'maps_url'    => 'https://www.google.com/maps',
    'maps_embed'  => '',
];

/** Kategori menu: slug => [label, warna latar placeholder] */
$kategori = [
    'kopi'     => ['label' => 'Kopi',     'warna' => '#F0C16B'],
    'non-kopi' => ['label' => 'Non-Kopi', 'warna' => '#B9A5D8'],
    'jajanan'  => ['label' => 'Jajanan',  'warna' => '#E9B77A'],
];

/**
 * Daftar produk.
 * - 'harga'     : angka (contoh 15000). Biarkan null jika belum ada, nanti tampil "Harga menyusul".
 * - 'gambar'    : nama file di folder assets/img/ (contoh 'matcha.jpg'). Jika file belum ada, tampil placeholder berwarna.
 * - 'terlaris'  : true untuk menu terlaris (tampil di Beranda & badge di Detail Produk).
 */
$produk = [
    'butterscotch-coffee' => [
        'nama'      => 'Butterscotch Coffee',
        'kategori'  => 'kopi',
        'harga'     => null,
        'gambar'    => 'butterscotch-coffee.jpg',
        'warna'     => '#F0C16B',
        'terlaris'  => true,
        'deskripsi' => 'Kopi susu dingin dengan sentuhan rasa butterscotch yang manis dan sedikit gurih. Teman yang pas untuk begadang mengerjakan tugas.',
    ],
    'matcha' => [
        'nama'      => 'Matcha',
        'kategori'  => 'non-kopi',
        'harga'     => null,
        'gambar'    => 'matcha.jpg',
        'warna'     => '#A9C48A',
        'terlaris'  => true,
        'deskripsi' => 'Minuman matcha susu dengan rasa teh hijau yang lembut. Pilihan untuk kamu yang ingin segar tanpa kopi.',
    ],
    'coklat' => [
        'nama'      => 'Coklat',
        'kategori'  => 'non-kopi',
        'harga'     => null,
        'gambar'    => 'coklat.jpg',
        'warna'     => '#9C6B52',
        'terlaris'  => true,
        'deskripsi' => 'Minuman coklat dingin yang manis dan creamy, cocok untuk semua usia.',
    ],
    'red-velvet' => [
        'nama'      => 'Red Velvet',
        'kategori'  => 'non-kopi',
        'harga'     => null,
        'gambar'    => 'red-velvet.jpg',
        'warna'     => '#D2605F',
        'terlaris'  => false,
        'deskripsi' => 'Minuman red velvet dengan rasa manis yang lembut dan warna merah yang menarik.',
    ],
    'taro' => [
        'nama'      => 'Taro',
        'kategori'  => 'non-kopi',
        'harga'     => null,
        'gambar'    => 'taro.jpg',
        'warna'     => '#B9A5D8',
        'terlaris'  => false,
        'deskripsi' => 'Minuman taro berwarna ungu dengan rasa manis dan gurih yang khas.',
    ],
    'sempol' => [
        'nama'      => 'Sempol',
        'kategori'  => 'jajanan',
        'harga'     => null,
        'gambar'    => 'sempol.jpg',
        'warna'     => '#E9B77A',
        'terlaris'  => false,
        'deskripsi' => 'Jajanan sempol yang gurih, pas dinikmati bersama minuman favoritmu.',
    ],
];
