(function () {
  var t = document.querySelector('[data-menu]'), n = document.getElementById('mainnav');
  if (t && n) t.addEventListener('click', function () {
    var o = n.classList.toggle('open'); t.setAttribute('aria-expanded', o);
  });
  document.addEventListener('click', function (e) {
    document.querySelectorAll('details.menu[open]').forEach(function (d) { if (!d.contains(e.target)) d.removeAttribute('open'); });
  });
  document.querySelectorAll('[data-confirm]').forEach(function (f) {
    f.addEventListener('submit', function (e) { if (!confirm(f.getAttribute('data-confirm'))) e.preventDefault(); });
  });
  // pilihan skala 1-5: tampilkan nilai
  document.querySelectorAll('.scale input[type=range]').forEach(function (r) {
    var o = r.parentNode.querySelector('output'); var u = function () { o.textContent = r.value; }; r.addEventListener('input', u); u();
  });
})();
