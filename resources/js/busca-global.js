document.addEventListener('DOMContentLoaded', function () {
    const abrirBtn = document.getElementById('busca-abrir-btn');
    const fecharBtn = document.getElementById('busca-fechar-btn');
    const modal = document.getElementById('busca-modal');
    const input = document.getElementById('busca-input');
    const resultados = document.getElementById('busca-resultados');
    if (!abrirBtn || !modal) {
        return;
    }

    const buscaUrl = modal.dataset.buscaUrl;
    let debounceTimer = null;

    function abrir() {
        modal.classList.remove('hidden');
        input.value = '';
        input.focus();
        resultados.innerHTML = '<p class="text-sm text-gray-400 text-center py-8">Digite pelo menos 2 letras para buscar.</p>';
    }

    function fechar() {
        modal.classList.add('hidden');
    }

    function renderGrupo(titulo, itens) {
        if (!itens.length) {
            return '';
        }
        const linhas = itens.map(function (item) {
            return '<a href="' + item.url + '" class="flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-ateliah-50 transition">' +
                '<span class="text-sm font-medium text-ateliah-900">' + item.titulo + '</span>' +
                '<span class="text-xs text-gray-500">' + (item.subtitulo || '') + '</span>' +
                '</a>';
        }).join('');
        return '<p class="px-3 pt-2 pb-1 text-[11px] font-semibold text-gray-400 uppercase tracking-wide">' + titulo + '</p>' + linhas;
    }

    let buscaEmAndamento = null;

    function buscar(termo) {
        // Cancela a busca anterior: sem isso, se o usuário digita rápido,
        // uma resposta antiga (de um termo mais curto) pode chegar depois
        // da mais nova e sobrescrever o resultado certo com um errado.
        if (buscaEmAndamento) {
            buscaEmAndamento.abort();
        }
        const controller = new AbortController();
        buscaEmAndamento = controller;

        fetch(buscaUrl + '?q=' + encodeURIComponent(termo), {
            headers: { 'Accept': 'application/json' },
            signal: controller.signal,
        })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                // Última garantia: só renderiza se o texto no campo ainda
                // for o mesmo termo que gerou essa resposta.
                if (input.value.trim() !== termo) {
                    return;
                }
                const html = renderGrupo('Clientes', data.clientes) + renderGrupo('Trabalhos', data.trabalhos);
                if (!html) {
                    resultados.innerHTML = '<p class="text-sm text-gray-400 text-center py-8">Nenhum resultado encontrado.</p>';
                    return;
                }
                resultados.innerHTML = html;
            })
            .catch(function (erro) {
                if (erro.name !== 'AbortError') {
                    throw erro;
                }
            });
    }

    abrirBtn.addEventListener('click', abrir);
    fecharBtn.addEventListener('click', fechar);
    modal.addEventListener('click', function (evento) {
        if (evento.target === modal) {
            fechar();
        }
    });
    document.addEventListener('keydown', function (evento) {
        if (evento.key === 'Escape' && !modal.classList.contains('hidden')) {
            fechar();
        }
    });

    input.addEventListener('input', function () {
        clearTimeout(debounceTimer);
        const termo = input.value.trim();
        if (termo.length < 2) {
            resultados.innerHTML = '<p class="text-sm text-gray-400 text-center py-8">Digite pelo menos 2 letras para buscar.</p>';
            return;
        }
        debounceTimer = setTimeout(function () { buscar(termo); }, 250);
    });
});
