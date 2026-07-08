document.addEventListener('DOMContentLoaded', function () {
    const pecasContainer = document.getElementById('pecas_container');
    const addPecaBtn = document.getElementById('addPecaBtn');
    const pecaTemplate = document.getElementById('peca-template');
    const servicoTemplate = document.getElementById('servico-template');
    const valorTotalDisplay = document.getElementById('valor_total_display');

    if (!pecasContainer || !addPecaBtn || !pecaTemplate || !servicoTemplate) {
        return;
    }

    let pecaCounter = 0;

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
        atualizarBotoesRemoverServico(pecaBloco);

        novaLinha.querySelector('.servico-valor').addEventListener('input', recalcularTotais);
        novaLinha.querySelector('.removeServicoBtn').addEventListener('click', function () {
            const linhas = servicosContainer.querySelectorAll('.servico-linha');
            if (linhas.length <= 1) {
                return;
            }
            novaLinha.remove();
            atualizarBotoesRemoverServico(pecaBloco);
            recalcularTotais();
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

        const tipoRadios = novoBloco.querySelectorAll('.peca-tipo');
        const outroWrap = novoBloco.querySelector('.peca-outro-wrap');
        tipoRadios.forEach(function (radio) {
            radio.addEventListener('change', function () {
                const ehOutro = radio.value === 'outro' && radio.checked;
                outroWrap.classList.toggle('hidden', !ehOutro);
                if (!ehOutro) {
                    outroWrap.querySelector('input').value = '';
                }
            });
        });

        novoBloco.querySelector('.removePecaBtn').addEventListener('click', function () {
            if (pecasContainer.querySelectorAll('.peca-bloco').length <= 1) {
                return;
            }
            novoBloco.remove();
            renumerarPecas();
            recalcularTotais();
        });

        novoBloco.querySelector('.addServicoBtn').addEventListener('click', function () {
            adicionarServico(novoBloco);
            recalcularTotais();
        });

        configurarFotosPreview(novoBloco);

        adicionarServico(novoBloco);
        atualizarBotoesRemoverPeca();
        recalcularTotais();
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

    addPecaBtn.addEventListener('click', adicionarPeca);

    // Toda peça começa com pelo menos uma.
    adicionarPeca();
});
