# Website NemoeRasa (PHP)

Website UMKM NemoeRasa: PHP 8 + Bootstrap 5 (CDN), struktur MVC ringan.

## Menjalankan
- XAMPP: salin folder `nemoerasa` ke `C:\xampp\htdocs\`, jalankan Apache, buka http://localhost/nemoerasa/
- Tanpa XAMPP: `php -S localhost:8000` di folder ini, buka http://localhost:8000
- Butuh internet untuk memuat Bootstrap dari CDN.

## Struktur
- `index.php` : router (front controller), halaman lewat `?page=`
- `app/config.php` : data usaha (nama, WA, alamat, jam buka, peta). **Isi bagian [GANTI]**
- `app/data/products.php` : data menu (edit di sini untuk tambah/ubah menu)
- `app/helpers.php` : fungsi bantu (rupiah, link WA, render)
- `app/views/` : tampilan (layout, home, katalog, detail, profil, kontak)
- `assets/` : CSS, JS, dan foto produk (`assets/img/products/`)

## Halaman
Beranda, Menu (filter kategori), Detail Produk (+ pesan via WA dengan jumlah), Tentang Kami, Kontak & Lokasi.

## Foto produk
Taruh foto di `assets/img/products/` lalu isi `'gambar' => 'matcha.jpg'` di products.php.
Kalau kosong, otomatis tampil blok warna.
