import Sortable from 'sortablejs';

document.addEventListener('DOMContentLoaded', function () {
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
                // então a cor e os contadores acompanham na hora também, sem
                // esperar o servidor — só assim não fica com aquele intervalo
                // entre "o card já está lá" e "a cor ainda não bateu".
                atualizarContador(evt.from, -1);
                atualizarContador(evt.to, 1);
                evt.item.style.borderLeftColor = evt.to.dataset.corBorda;

                enviarStatus(id, novoStatus).catch(function () {
                    // Desfaz tudo se o servidor recusar (ex: trabalho já entregue/cancelado)
                    const referencia = evt.from.children[evt.oldIndex] || null;
                    evt.from.insertBefore(evt.item, referencia);
                    evt.item.style.borderLeftColor = evt.from.dataset.corBorda;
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
                            card.style.borderLeftColor = destinoContainer.dataset.corBorda;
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
