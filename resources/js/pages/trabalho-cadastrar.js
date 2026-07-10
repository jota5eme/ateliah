import { formatMoney, configurarFotosPreview } from '../wizard-peca-shared.js';

document.addEventListener('DOMContentLoaded', function () {
    // ---------- Navegação do wizard ----------
    const steps = document.querySelectorAll('.wizard-step');
    const stepLabel = document.getElementById('wizard-step-label');
    const progressBar = document.getElementById('wizard-progress-bar');
    const btnVoltar = document.getElementById('wizard-voltar');
    const btnProximo = document.getElementById('wizard-proximo');
    const btnCriar = document.getElementById('wizard-criar');
    const totalSteps = steps.length;
    let stepAtual = 1;

    if (!steps.length) {
        return;
    }

    function mostrarStep(n) {
        steps.forEach(function (step) {
            step.classList.toggle('hidden', parseInt(step.dataset.step, 10) !== n);
        });
        stepLabel.textContent = 'Passo ' + n + ' de ' + totalSteps;
        progressBar.style.width = (n / totalSteps) * 100 + '%';
        btnVoltar.classList.toggle('hidden', n === 1);
        btnProximo.classList.toggle('hidden', n === totalSteps);
        btnCriar.classList.toggle('hidden', n !== totalSteps);
        stepAtual = n;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function validarStepAtual() {
        if (stepAtual === 1) {
            if (!clientIdInput.value) {
                clienteErro.classList.remove('hidden');
                return false;
            }
            clienteErro.classList.add('hidden');
            return true;
        }

        const stepEl = document.querySelector('.wizard-step[data-step="' + stepAtual + '"]');
        const campos = stepEl.querySelectorAll('input, select, textarea');
        for (const campo of campos) {
            if (!campo.checkValidity()) {
                campo.reportValidity();
                return false;
            }
        }
        return true;
    }

    btnProximo.addEventListener('click', function () {
        if (!validarStepAtual()) {
            return;
        }
        mostrarStep(Math.min(stepAtual + 1, totalSteps));
    });

    btnVoltar.addEventListener('click', function () {
        mostrarStep(Math.max(stepAtual - 1, 1));
    });

    // ---------- Passo 1: cliente ----------
    const clienteBusca = document.getElementById('cliente_busca');
    const clientesLista = document.getElementById('clientes_lista');
    const clientesListaTitulo = document.getElementById('clientes_lista_titulo');
    const clientesListaVazio = document.getElementById('clientes_lista_vazio');
    const clientCards = document.querySelectorAll('.cliente-card');
    const clientIdInput = document.getElementById('client_id_input');
    const clienteErro = document.getElementById('cliente_erro');

    function marcarCardSelecionado(card) {
        clientCards.forEach(function (c) {
            c.classList.remove('border-primary', 'bg-ateliah-50');
        });
        card.classList.add('border-primary', 'bg-ateliah-50');
    }

    clientCards.forEach(function (card) {
        card.addEventListener('click', function () {
            marcarCardSelecionado(card);
            clientIdInput.value = card.dataset.clientId;
            clienteErro.classList.add('hidden');
        });

        if (clientIdInput.value && card.dataset.clientId === clientIdInput.value) {
            marcarCardSelecionado(card);
        }
    });

    if (clienteBusca && clientesLista) {
        clienteBusca.addEventListener('input', function () {
            const termo = clienteBusca.value.trim().toLowerCase();
            let visiveis = 0;

            clientCards.forEach(function (card) {
                const visivel = termo === ''
                    ? card.dataset.recente === '1'
                    : card.dataset.nome.includes(termo) || card.dataset.telefone.includes(termo);
                card.classList.toggle('hidden', !visivel);
                if (visivel) {
                    visiveis++;
                }
            });

            clientesListaTitulo.textContent = termo === '' ? 'Clientes recentes' : 'Resultados da busca';
            clientesListaVazio.classList.toggle('hidden', visiveis > 0);
        });
    }

    // ---------- Passo 2 e 3: peças e serviços ----------
    const pecasContainer = document.getElementById('pecas_container');
    const servicosStepContainer = document.getElementById('servicos_step_container');
    const addPecaBtn = document.getElementById('addPecaBtn');
    const pecaIdentidadeTemplate = document.getElementById('peca-identidade-template');
    const pecaServicosTemplate = document.getElementById('peca-servicos-template');
    const servicoTemplate = document.getElementById('servico-template');

    if (!pecasContainer || !servicosStepContainer || !addPecaBtn || !pecaIdentidadeTemplate || !pecaServicosTemplate || !servicoTemplate) {
        return;
    }

    let pecaCounter = 0;

    function recalcularTotais() {
        let totalGeral = 0;

        servicosStepContainer.querySelectorAll('.peca-servicos-bloco').forEach(function (bloco) {
            let subtotalPeca = 0;
            bloco.querySelectorAll('.servico-valor').forEach(function (input) {
                subtotalPeca += parseFloat(input.value.replace(',', '.')) || 0;
            });
            const subtotalSpan = bloco.querySelector('.peca-subtotal');
            if (subtotalSpan) {
                subtotalSpan.textContent = formatMoney(subtotalPeca);
            }
            totalGeral += subtotalPeca;
        });

        document.querySelectorAll('.valor_total_display').forEach(function (el) {
            el.textContent = formatMoney(totalGeral);
        });
    }

    function renumerarPecas() {
        pecasContainer.querySelectorAll('.peca-identidade-bloco').forEach(function (bloco, idx) {
            const numeroSpan = bloco.querySelector('.peca-numero');
            if (numeroSpan) {
                numeroSpan.textContent = idx + 1;
            }
        });
        servicosStepContainer.querySelectorAll('.peca-servicos-bloco').forEach(function (bloco, idx) {
            const numeroSpan = bloco.querySelector('.peca-numero');
            if (numeroSpan) {
                numeroSpan.textContent = idx + 1;
            }
        });
    }

    function atualizarLabelTipoServicos(pecaIndex) {
        const identidade = pecasContainer.querySelector('.peca-identidade-bloco[data-peca-index="' + pecaIndex + '"]');
        const servicosBloco = servicosStepContainer.querySelector('.peca-servicos-bloco[data-peca-index="' + pecaIndex + '"]');
        if (!identidade || !servicosBloco) {
            return;
        }
        const radioChecado = identidade.querySelector('.peca-tipo:checked');
        const label = servicosBloco.querySelector('.peca-servicos-tipo-label');
        if (!radioChecado || !label) {
            return;
        }
        // Nome do tipo já está renderizado na tile ao lado do radio — evita
        // manter uma segunda lista de labels duplicada e sujeita a ficar
        // desatualizada (tipos de peça agora vêm do banco, não são fixos).
        const nomeTile = radioChecado.closest('label')?.querySelector('span')?.textContent;
        label.textContent = nomeTile || radioChecado.value;
    }

    function adicionarServico(pecaServicosBloco) {
        const pecaIndex = pecaServicosBloco.dataset.pecaIndex;
        const servicosContainer = pecaServicosBloco.querySelector('.servicos-container');
        const servicoIndex = servicosContainer.querySelectorAll('.servico-linha').length;

        const html = servicoTemplate.innerHTML
            .replaceAll('__P__', pecaIndex)
            .replaceAll('__S__', servicoIndex);

        const wrapper = document.createElement('div');
        wrapper.innerHTML = html.trim();
        const novaLinha = wrapper.firstElementChild;

        servicosContainer.appendChild(novaLinha);
        atualizarBotoesRemoverServico(pecaServicosBloco);

        novaLinha.querySelector('.servico-valor').addEventListener('input', recalcularTotais);
        novaLinha.querySelector('.removeServicoBtn').addEventListener('click', function () {
            const linhas = servicosContainer.querySelectorAll('.servico-linha');
            if (linhas.length <= 1) {
                return;
            }
            novaLinha.remove();
            atualizarBotoesRemoverServico(pecaServicosBloco);
            recalcularTotais();
        });
    }

    function atualizarBotoesRemoverServico(pecaServicosBloco) {
        const linhas = pecaServicosBloco.querySelectorAll('.servico-linha');
        linhas.forEach(function (linha) {
            const btn = linha.querySelector('.removeServicoBtn');
            if (btn) {
                btn.classList.toggle('hidden', linhas.length <= 1);
            }
        });
    }

    function atualizarBotoesRemoverPeca() {
        const blocos = pecasContainer.querySelectorAll('.peca-identidade-bloco');
        blocos.forEach(function (bloco) {
            const btn = bloco.querySelector('.removePecaBtn');
            if (btn) {
                btn.classList.toggle('hidden', blocos.length <= 1);
            }
        });
    }

    function adicionarPeca() {
        pecaCounter++;
        const pecaIndex = pecaCounter;
        const numeroAtual = pecasContainer.querySelectorAll('.peca-identidade-bloco').length + 1;

        const htmlIdentidade = pecaIdentidadeTemplate.innerHTML
            .replaceAll('__P__', pecaIndex)
            .replaceAll('__NUM__', numeroAtual);
        const wrapperIdentidade = document.createElement('div');
        wrapperIdentidade.innerHTML = htmlIdentidade.trim();
        const blocoIdentidade = wrapperIdentidade.firstElementChild;
        pecasContainer.appendChild(blocoIdentidade);

        const htmlServicos = pecaServicosTemplate.innerHTML
            .replaceAll('__P__', pecaIndex)
            .replaceAll('__NUM__', numeroAtual);
        const wrapperServicos = document.createElement('div');
        wrapperServicos.innerHTML = htmlServicos.trim();
        const blocoServicos = wrapperServicos.firstElementChild;
        servicosStepContainer.appendChild(blocoServicos);

        const tipoRadios = blocoIdentidade.querySelectorAll('.peca-tipo');
        const outroWrap = blocoIdentidade.querySelector('.peca-outro-wrap');
        const descricaoOutroInput = outroWrap.querySelector('input');
        tipoRadios.forEach(function (radio) {
            radio.addEventListener('change', function () {
                const ehOutro = radio.value === 'outro' && radio.checked;
                outroWrap.classList.toggle('hidden', !ehOutro);
                // required só quando visível: um <input required> escondido via
                // classe "hidden" continua bloqueando o checkValidity() do passo
                // inteiro neste navegador (display:none não isenta o campo da
                // validação nativa), então o required precisa ser dinâmico.
                if (ehOutro) {
                    descricaoOutroInput.setAttribute('required', 'required');
                } else {
                    descricaoOutroInput.removeAttribute('required');
                    descricaoOutroInput.value = '';
                }
                atualizarLabelTipoServicos(pecaIndex);
            });
        });

        blocoIdentidade.querySelector('.removePecaBtn').addEventListener('click', function () {
            if (pecasContainer.querySelectorAll('.peca-identidade-bloco').length <= 1) {
                return;
            }
            blocoIdentidade.remove();
            blocoServicos.remove();
            renumerarPecas();
            recalcularTotais();
            atualizarBotoesRemoverPeca();
        });

        blocoServicos.querySelector('.addServicoBtn').addEventListener('click', function () {
            adicionarServico(blocoServicos);
            recalcularTotais();
        });

        configurarFotosPreview(blocoIdentidade);
        atualizarLabelTipoServicos(pecaIndex);

        adicionarServico(blocoServicos);
        atualizarBotoesRemoverPeca();
        recalcularTotais();
    }

    addPecaBtn.addEventListener('click', adicionarPeca);

    // Todo trabalho começa com pelo menos uma peça.
    adicionarPeca();

    mostrarStep(1);
});
