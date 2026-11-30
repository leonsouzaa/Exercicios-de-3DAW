document.addEventListener('submit', function (e) {
  var msg = e.target.getAttribute('data-confirma');
  if (msg && !confirm(msg)) e.preventDefault();
});

function marcarQuarto(quartoId, marcar) {
  document.querySelectorAll('input.q' + quartoId).forEach(function (c) { c.checked = marcar; });
}
