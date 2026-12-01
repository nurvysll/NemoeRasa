// ===== Menu navigasi di layar kecil =====
(function () {
    var tombol = document.querySelector('.nav-tombol');
    var nav = document.getElementById('nav-utama');
    if (!tombol || !nav) return;

    tombol.addEventListener('click', function () {
        var buka = nav.classList.toggle('buka');
        tombol.setAttribute('aria-expanded', buka ? 'true' : 'false');
    });
})();

// ===== Jumlah pesanan + pesan WhatsApp otomatis (halaman Detail Produk) =====
(function () {
    var wadah = document.querySelector('.jumlah');
    if (!wadah) return;

    var input = document.getElementById('jumlah-input');
    var kurang = document.getElementById('kurang');
    var tambah = document.getElementById('tambah');
    var tombolPesan = document.getElementById('tombol-pesan');
    var teksPesan = document.getElementById('pesan-teks');

    var nama = wadah.dataset.nama;
    var wa = wadah.dataset.wa;
    var sapaan = wadah.dataset.sapaan;

    function ambilJumlah() {
        var n = parseInt(input.value, 10);
        if (isNaN(n) || n < 1) n = 1;
        if (n > 99) n = 99;
        return n;
    }

    function perbarui() {
        var n = ambilJumlah();
        input.value = n;
        var pesan = 'Halo ' + sapaan + ', saya mau pesan ' + nama + ' x' + n + '.';
        teksPesan.textContent = pesan;
        tombolPesan.href = 'https://wa.me/' + wa + '?text=' + encodeURIComponent(pesan);
    }

    kurang.addEventListener('click', function () { input.value = ambilJumlah() - 1; perbarui(); });
    tambah.addEventListener('click', function () { input.value = ambilJumlah() + 1; perbarui(); });
    input.addEventListener('input', perbarui);
    input.addEventListener('change', perbarui);
})();
