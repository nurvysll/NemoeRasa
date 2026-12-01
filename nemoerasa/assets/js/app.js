// Update link WhatsApp di halaman detail sesuai jumlah pesanan
(function () {
  var qty = document.getElementById('jumlah');
  var btn = document.getElementById('btn-order');
  if (!qty || !btn) return;
  function update() {
    var n = Math.max(1, parseInt(qty.value, 10) || 1);
    var text = 'Halo NemoeRasa, saya mau pesan ' + btn.dataset.nama + ' x' + n + '.';
    btn.href = 'https://wa.me/' + btn.dataset.wa + '?text=' + encodeURIComponent(text);
  }
  qty.addEventListener('input', update);
  update();
})();
