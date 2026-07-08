// Confirmação genérica antes de excluir/cancelar algo.
// Uso: adicione data-confirm="Sua mensagem" num <form> (confirma no submit)
// ou num elemento clicável como <button>/<a> (confirma no click).
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!confirm(form.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });

    document.querySelectorAll('[data-confirm]:not(form)').forEach(function (el) {
        el.addEventListener('click', function (event) {
            if (!confirm(el.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });
});
