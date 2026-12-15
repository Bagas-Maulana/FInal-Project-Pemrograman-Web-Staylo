// Validasi form (Bootstrap + aturan tambahan)
document.querySelectorAll('form.needs-validation').forEach(function (form) {
  var ci = form.querySelector('[name=checkin]'), co = form.querySelector('[name=checkout]');
  function hitung() {
    var kamar = form.querySelector('[name=kamar_id]'), out = document.getElementById('estimasi');
    if (!kamar || !out || !ci.value || !co.value || co.value <= ci.value) { if (out) out.textContent = '-'; return; }
    var harga = parseInt(kamar.selectedOptions[0].dataset.harga || 0);
    var malam = Math.round((new Date(co.value) - new Date(ci.value)) / 86400000);
    out.textContent = malam + ' malam = Rp ' + (malam * harga).toLocaleString('id-ID');
  }
  function cekTanggal() {
    if (!ci || !co) return;
    co.setCustomValidity(ci.value && co.value && co.value <= ci.value ? 'Check-out harus setelah check-in' : '');
    hitung();
  }
  [ci, co, form.querySelector('[name=kamar_id]')].forEach(function (el) { if (el) el.addEventListener('change', cekTanggal); });
  cekTanggal();
  form.addEventListener('submit', function (ev) {
    if (!form.checkValidity()) { ev.preventDefault(); ev.stopPropagation(); }
    form.classList.add('was-validated');
  });
});
