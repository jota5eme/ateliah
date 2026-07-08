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

    function formatMoney(valor) {
        return valor.toFixed(2).replace('.', ',');
    }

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

    function configurarFotosPreview(pecaBloco) {
        const input = pecaBloco.querySelector('.peca-fotos-input');
        const preview = pecaBloco.querySelector('.peca-fotos-preview');
        if (!input || !preview) {
            return;
        }

        input.addEventListener('change', function () {
            preview.innerHTML = '';
            const arquivos = Array.from(input.files || []);

            if (arquivos.length > 4) {
                const aviso = document.createElement('p');
                aviso.className = 'text-xs text-error w-full';
                aviso.textContent = 'Selecione no máximo 4 fotos por peça.';
                preview.appendChild(aviso);
            }

            arquivos.slice(0, 4).forEach(function (arquivo) {
                const reader = new FileReader();
                reader.onload = function (evento) {
                    const img = document.createElement('img');
                    img.src = evento.target.result;
                    img.className = 'w-20 h-20 object-cover rounded-xl border border-border';
                    preview.appendChild(img);
                };
                reader.readAsDataURL(arquivo);
            });
        });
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
            tipoRadios.forEach(function (radio) {
                radio.addEventListener('change', function () {
                    const ehOutro = radio.value === 'outro' && radio.checked;
                    outroWrap.classList.toggle('hidden', !ehOutro);
                    if (!ehOutro) {
                        outroWrap.querySelector('input').value = '';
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
