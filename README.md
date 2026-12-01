# Website NemoeRasa (PHP)

Website UMKM NemoeRasa, dibuat mengikuti wireframe desktop (Beranda, Menu, Detail Produk, Tentang Kami, Kontak & Lokasi).

## Cara menjalankan
1. Install PHP 7.4 atau lebih baru (atau XAMPP/Laragon).
2. Buka terminal di folder ini, lalu jalankan:
   php -S localhost:8000
3. Buka http://localhost:8000 di browser.
   (Dengan XAMPP/Laragon: taruh folder ini di htdocs/www, lalu buka http://localhost/nemoerasa)

## Struktur
- index.php, menu.php, detail.php, tentang.php, kontak.php  : halaman website
- includes/config.php    : SEMUA data usaha dan produk (nomor WA, alamat, harga, dll.)
- includes/functions.php : fungsi bantu (format Rupiah, link WhatsApp, kartu produk)
- includes/header.php, footer.php : bagian yang dipakai semua halaman
- assets/css/style.css, assets/js/main.js, assets/img/

## Yang perlu diisi
Buka includes/config.php lalu ganti: nomor WhatsApp, nama pemilik, tahun berdiri, alamat, jam buka,
akun TikTok, link Google Maps, dan harga tiap produk. Tambahkan foto di assets/img/ (lihat README.txt di sana).
