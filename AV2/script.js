// confirmação antes de excluir/cancelar
document.addEventListener('submit', function (e) {
  var msg = e.target.getAttribute('data-confirma');
  if (msg && !confirm(msg)) e.preventDefault();
});

// marca/desmarca todas as vagas de um quarto (reservar quarto inteiro)
function marcarQuarto(quartoId, marcar) {
  document.querySelectorAll('input.q' + quartoId).forEach(function (c) { c.checked = marcar; });
}
