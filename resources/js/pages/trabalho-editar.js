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

    const MAX_FOTO_BYTES = 4096 * 1024; // mesmo limite de UpdateTrabalhoRequest (max:4096 KB)
    const MAX_DIMENSAO_FOTO = 1600; // px no maior lado — suficiente pra tela e PDF, sem pesar upload
    const QUALIDADE_JPEG = 0.82;

    // O servidor não tem a extensão GD habilitada (não dá pra redimensionar em
    // PHP sem mexer no php.ini), então a conversão acontece aqui no navegador via
    // <canvas> antes do upload: aceita a foto no tamanho original da câmera/celular
    // e devolve um JPEG redimensionado. Só reprocessa quem realmente precisa —
    // fotos já pequenas passam direto, sem perda de qualidade desnecessária.
    function converterParaTamanhoIdeal(arquivo) {
        return new Promise(function (resolve) {
            if (!arquivo.type.startsWith('image/') || arquivo.type === 'image/svg+xml') {
                resolve(arquivo);
                return;
            }

            const img = new Image();
            const url = URL.createObjectURL(arquivo);

            img.onload = function () {
                URL.revokeObjectURL(url);
                const maiorLado = Math.max(img.width, img.height);

                if (arquivo.size <= MAX_FOTO_BYTES && maiorLado <= MAX_DIMENSAO_FOTO) {
                    resolve(arquivo);
                    return;
                }

                const escala = Math.min(1, MAX_DIMENSAO_FOTO / maiorLado);
                const canvas = document.createElement('canvas');
                canvas.width = Math.round(img.width * escala);
                canvas.height = Math.round(img.height * escala);
                canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);

                canvas.toBlob(function (blob) {
                    if (!blob) {
                        resolve(arquivo);
                        return;
                    }
                    const nomeConvertido = arquivo.name.replace(/\.[^.]+$/, '') + '.jpg';
                    resolve(new File([blob], nomeConvertido, { type: 'image/jpeg' }));
                }, 'image/jpeg', QUALIDADE_JPEG);
            };

            img.onerror = function () {
                URL.revokeObjectURL(url);
                resolve(arquivo);
            };

            img.src = url;
        });
    }

    function configurarFotosPreview(pecaBloco) {
        const input = pecaBloco.querySelector('.peca-fotos-input');
        const preview = pecaBloco.querySelector('.peca-fotos-preview');
        if (!input || !preview) {
            return;
        }

        input.addEventListener('change', function () {
            let arquivos = Array.from(input.files || []);
            const avisos = [];

            if (arquivos.length > 4) {
                avisos.push('Selecione no máximo 4 fotos por peça.');
                arquivos = arquivos.slice(0, 4);
            }

            preview.innerHTML = '<p class="text-xs text-gray-400 w-full">Preparando fotos...</p>';

            Promise.all(arquivos.map(converterParaTamanhoIdeal)).then(function (convertidos) {
                let processados = convertidos;

                const aindaGrandeDemais = processados.filter(function (arquivo) { return arquivo.size > MAX_FOTO_BYTES; }).length;
                if (aindaGrandeDemais > 0) {
                    processados = processados.filter(function (arquivo) { return arquivo.size <= MAX_FOTO_BYTES; });
                    avisos.push(aindaGrandeDemais === 1
                        ? '1 foto não pôde ser reduzida o suficiente e foi descartada.'
                        : aindaGrandeDemais + ' fotos não puderam ser reduzidas o suficiente e foram descartadas.');
                }

                const dt = new DataTransfer();
                processados.forEach(function (arquivo) { dt.items.add(arquivo); });
                input.files = dt.files;

                preview.innerHTML = '';
                avisos.forEach(function (texto) {
                    const aviso = document.createElement('p');
                    aviso.className = 'text-xs text-error w-full';
                    aviso.textContent = texto;
                    preview.appendChild(aviso);
                });

                processados.forEach(function (arquivo) {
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
