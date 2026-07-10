// Desabilita o botão de enviar assim que um formulário é submetido de
// verdade (depois de passar na validação nativa do navegador) — evita
// duplo-clique gerando duas requisições (ex: criar o mesmo Trabalho duas
// vezes numa conexão lenta). Genérico pra todo formulário que muda dado
// (POST/PUT/PATCH/DELETE); formulários de busca/filtro (GET) ficam de fora,
// já que reenviar uma busca não duplica nada.
document.addEventListener('DOMContentLoaded', function () {
    document.addEventListener('submit', function (event) {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        // Laravel espeta o verbo real (PUT/DELETE) num input _method oculto,
        // mas o <form> em si sempre é method="GET" ou method="POST" de
        // verdade — checar form.method já cobre os dois casos.
        if (form.method.toLowerCase() === 'get') {
            return;
        }

        const botao = form.querySelector('button[type="submit"]');
        if (!botao || botao.disabled) {
            return;
        }

        botao.disabled = true;
        botao.classList.add('opacity-70', 'cursor-not-allowed');
    });
});
