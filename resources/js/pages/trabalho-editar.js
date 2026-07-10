import { formatMoney, configurarFotosPreview } from '../wizard-peca-shared.js';

document.addEventListener('DOMContentLoaded', function () {
    const pecasContainer = document.getElementById('pecas_container');
    const addPecaBtn = document.getElementById('addPecaBtn');
    const pecaTemplate = document.getElementById('peca-template');
    const servicoTemplate = document.getElementById('servico-template');
    const valorTotalDisplay = document.getElementById('valor_total_display');

    if (!pecasContainer || !addPecaBtn || !pecaTemplate || !servicoTemplate) {
        return;
    }

    let pecaCounter = parseInt(pecasContainer.dataset.nextIndex || '0', 10);

    function recalcularTotais() {
        let totalGeral = 0;

        pecasContainer.querySelectorAll('.peca-bloco').forEach(function (pecaBloco) {
            let subtotalPeca = 0;
            pecaBloco.querySelectorAll('.servico-valor').forEach(function (input) {
                subtotalPeca += parseFloat(input.value.replace(',', '.')) || 0;
            });
            const subtotalSpan = pecaBloco.querySelector('.peca-subtotal');
            if (subtotalSpan) {
                subtotalSpan.textContent = formatMoney(subtotalPeca);
            }
            totalGeral += subtotalPeca;
        });

        if (valorTotalDisplay) {
            valorTotalDisplay.textContent = formatMoney(totalGeral);
        }
    }

    function renumerarPecas() {
        pecasContainer.querySelectorAll('.peca-bloco').forEach(function (bloco, idx) {
            const numeroSpan = bloco.querySelector('.peca-numero');
            if (numeroSpan) {
                numeroSpan.textContent = idx + 1;
            }
        });
    }

    function atualizarBotoesRemoverServico(pecaBloco) {
        const linhas = pecaBloco.querySelectorAll('.servico-linha');
        linhas.forEach(function (linha) {
            const btn = linha.querySelector('.removeServicoBtn');
            if (btn) {
                btn.classList.toggle('hidden', linhas.length <= 1);
            }
        });
    }

    function wireServicoLinha(linha, pecaBloco) {
        const valorInput = linha.querySelector('.servico-valor');
        if (valorInput) {
            valorInput.addEventListener('input', recalcularTotais);
        }

        const removeBtn = linha.querySelector('.removeServicoBtn');
        if (removeBtn) {
            removeBtn.addEventListener('click', function () {
                const servicosContainer = pecaBloco.querySelector('.servicos-container');
                if (servicosContainer.querySelectorAll('.servico-linha').length <= 1) {
                    return;
                }
                linha.remove();
                atualizarBotoesRemoverServico(pecaBloco);
                recalcularTotais();
            });
        }
    }

    function adicionarServico(pecaBloco) {
        const pecaIndex = pecaBloco.dataset.pecaIndex;
        const servicosContainer = pecaBloco.querySelector('.servicos-container');
        const servicoIndex = servicosContainer.querySelectorAll('.servico-linha').length;

        const html = servicoTemplate.innerHTML
            .replaceAll('__P__', pecaIndex)
            .replaceAll('__S__', servicoIndex);

        const wrapper = document.createElement('div');
        wrapper.innerHTML = html.trim();
        const novaLinha = wrapper.firstElementChild;

        servicosContainer.appendChild(novaLinha);
        wireServicoLinha(novaLinha, pecaBloco);
        atualizarBotoesRemoverServico(pecaBloco);
    }

    function atualizarBotoesRemoverPeca() {
        const blocos = pecasContainer.querySelectorAll('.peca-bloco');
        blocos.forEach(function (bloco) {
            const btn = bloco.querySelector('.removePecaBtn');
            if (btn) {
                btn.classList.toggle('hidden', blocos.length <= 1);
            }
        });
    }

    function wirePecaBloco(pecaBloco) {
        const tipoRadios = pecaBloco.querySelectorAll('.peca-tipo');
        const outroWrap = pecaBloco.querySelector('.peca-outro-wrap');
        if (tipoRadios.length && outroWrap) {
            const descricaoOutroInput = outroWrap.querySelector('input');

            const sincronizarRequired = function (ehOutro) {
                // required só quando visível: um <input required> escondido via
                // classe "hidden" continua bloqueando o checkValidity() do
                // formulário neste navegador (display:none não isenta o campo
                // da validação nativa), então o required precisa ser dinâmico.
                if (ehOutro) {
                    descricaoOutroInput.setAttribute('required', 'required');
                } else {
                    descricaoOutroInput.removeAttribute('required');
                }
            };

            // Sincroniza logo ao montar: uma peça existente pode já estar com
            // tipo "outro" selecionado (vinda do banco).
            sincronizarRequired(!outroWrap.classList.contains('hidden'));

            tipoRadios.forEach(function (radio) {
                radio.addEventListener('change', function () {
                    const ehOutro = radio.value === 'outro' && radio.checked;
                    outroWrap.classList.toggle('hidden', !ehOutro);
                    sincronizarRequired(ehOutro);
                    if (!ehOutro) {
                        descricaoOutroInput.value = '';
                    }
                });
            });
        }

        const removeBtn = pecaBloco.querySelector('.removePecaBtn');
        if (removeBtn) {
            removeBtn.addEventListener('click', function () {
                if (pecasContainer.querySelectorAll('.peca-bloco').length <= 1) {
                    return;
                }
                pecaBloco.remove();
                renumerarPecas();
                recalcularTotais();
            });
        }

        const addServicoBtn = pecaBloco.querySelector('.addServicoBtn');
        if (addServicoBtn) {
            addServicoBtn.addEventListener('click', function () {
                adicionarServico(pecaBloco);
                recalcularTotais();
            });
        }

        configurarFotosPreview(pecaBloco);

        pecaBloco.querySelectorAll('.servico-linha').forEach(function (linha) {
            wireServicoLinha(linha, pecaBloco);
        });
        atualizarBotoesRemoverServico(pecaBloco);
    }

    function adicionarPeca() {
        pecaCounter++;
        const numeroAtual = pecasContainer.querySelectorAll('.peca-bloco').length + 1;

        const html = pecaTemplate.innerHTML
            .replaceAll('__P__', pecaCounter)
            .replaceAll('__NUM__', numeroAtual);

        const wrapper = document.createElement('div');
        wrapper.innerHTML = html.trim();
        const novoBloco = wrapper.firstElementChild;

        pecasContainer.appendChild(novoBloco);
        wirePecaBloco(novoBloco);
        adicionarServico(novoBloco);
        atualizarBotoesRemoverPeca();
        recalcularTotais();
    }

    addPecaBtn.addEventListener('click', adicionarPeca);

    pecasContainer.querySelectorAll('.peca-bloco').forEach(function (bloco) {
        wirePecaBloco(bloco);
    });
    atualizarBotoesRemoverPeca();
    recalcularTotais();
});
