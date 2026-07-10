import Sortable from 'sortablejs';

document.addEventListener('DOMContentLoaded', function () {
    // Busca do Kanban envia sozinha (sem precisar de Enter) depois que o
    // usuário para de digitar, igual ao filtro por responsável ao lado.
    const buscaInput = document.getElementById('kanban-busca-input');
    if (buscaInput) {
        let debounceBusca = null;
        buscaInput.addEventListener('input', function () {
            clearTimeout(debounceBusca);
            debounceBusca = setTimeout(function () {
                buscaInput.form.submit();
            }, 500);
        });
    }

    // Ações de cada card ficam escondidas até o usuário clicar no "⋮" — aí
    // deslizam pro lado (max-width animado) em vez de abrir um menu suspenso,
    // pra manter o card limpo sem virar um popup por cima do conteúdo.
    // tabindex acompanha a visibilidade: escondido via max-w-0/opacity-0
    // continua no fluxo do DOM (não é display:none), então sem isso um
    // usuário navegando só por teclado tabularia por controles invisíveis.
    function ajustarTabindex(acoes, visivel) {
        acoes.querySelectorAll('a, button').forEach(function (el) {
            el.setAttribute('tabindex', visivel ? '0' : '-1');
        });
    }

    function fecharTodasAcoes(exceto) {
        document.querySelectorAll('.kanban-card-actions').forEach(function (acoes) {
            if (acoes !== exceto) {
                acoes.classList.remove('max-w-[200px]', 'opacity-100');
                acoes.classList.add('max-w-0', 'opacity-0');
                ajustarTabindex(acoes, false);
            }
        });
    }

    document.querySelectorAll('.kanban-card-menu-btn').forEach(function (botao) {
        const acoes = botao.previousElementSibling;
        if (!acoes) {
            return;
        }
        botao.addEventListener('click', function (evento) {
            evento.stopPropagation();
            const estavaAberto = acoes.classList.contains('max-w-[200px]');
            fecharTodasAcoes();
            if (!estavaAberto) {
                acoes.classList.remove('max-w-0', 'opacity-0');
                acoes.classList.add('max-w-[200px]', 'opacity-100');
                ajustarTabindex(acoes, true);
            }
        });
    });

    document.addEventListener('click', function () {
        fecharTodasAcoes();
    });

    const urlTemplateEl = document.getElementById('kanban-status-url-template');
    if (!urlTemplateEl) {
        return;
    }

    const urlTemplate = urlTemplateEl.dataset.urlTemplate;
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    function atualizarContador(container, delta) {
        const coluna = container.closest('.rounded-2xl');
        const badge = coluna ? coluna.querySelector('span.rounded-full') : null;
        if (badge) {
            badge.textContent = Math.max(0, parseInt(badge.textContent, 10) + delta);
        }
    }

    function enviarStatus(trabalhoId, novoStatus) {
        return fetch(urlTemplate.replace('TRABALHO_ID', trabalhoId), {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({ status: novoStatus }),
        }).then(function (response) {
            if (!response.ok) {
                throw new Error('Falha ao atualizar status');
            }
            return response.json();
        });
    }

    document.querySelectorAll('.kanban-cards-container').forEach(function (container) {
        new Sortable(container, {
            group: 'kanban',
            animation: 150,
            ghostClass: 'kanban-card-ghost',
            filter: '.kanban-card-locked',
            onEnd: function (evt) {
                const novoStatus = evt.to.dataset.status;
                const statusAntigo = evt.from.dataset.status;

                if (novoStatus === statusAntigo) {
                    return;
                }

                const id = evt.item.dataset.id;

                // Atualização otimista: o SortableJS já moveu o card na hora,
                // então o contador acompanha na hora também, sem esperar o
                // servidor confirmar.
                atualizarContador(evt.from, -1);
                atualizarContador(evt.to, 1);

                enviarStatus(id, novoStatus).catch(function () {
                    // Desfaz tudo se o servidor recusar (ex: trabalho já entregue/cancelado)
                    const referencia = evt.from.children[evt.oldIndex] || null;
                    evt.from.insertBefore(evt.item, referencia);
                    atualizarContador(evt.from, 1);
                    atualizarContador(evt.to, -1);
                    alert('Não foi possível mover este trabalho. Atualize a página e tente novamente.');
                });
            },
        });
    });

    document.querySelectorAll('.kanban-status-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const confirmMsg = btn.dataset.confirmMsg;
            if (confirmMsg && !window.confirm(confirmMsg)) {
                return;
            }

            const card = btn.closest('.kanban-card');
            const origemContainer = card.closest('.kanban-cards-container');
            const novoStatus = btn.dataset.status;

            btn.disabled = true;

            enviarStatus(card.dataset.id, novoStatus)
                .then(function () {
                    atualizarContador(origemContainer, -1);

                    if (novoStatus === 'entregue') {
                        const destinoContainer = document.querySelector('.kanban-cards-container[data-status="entregue"]');
                        if (destinoContainer) {
                            card.querySelectorAll('.kanban-status-btn, .editar-link').forEach(function (el) {
                                el.remove();
                            });
                            card.classList.add('opacity-80', 'kanban-card-locked');
                            destinoContainer.appendChild(card);
                            atualizarContador(destinoContainer, 1);
                            return;
                        }
                    }

                    card.remove();
                })
                .catch(function () {
                    btn.disabled = false;
                    alert('Não foi possível atualizar este trabalho. Atualize a página e tente novamente.');
                });
        });
    });
});
