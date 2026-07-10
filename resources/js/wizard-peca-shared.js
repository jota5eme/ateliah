// Lógica compartilhada entre o wizard de Novo Trabalho (trabalho-cadastrar.js)
// e a edição de Trabalho (trabalho-editar.js) — os dois formulários lidam com
// a mesma unidade (peça com fotos) mesmo tendo estruturas de página diferentes
// (wizard em passos vs formulário único), então só o que é de fato idêntico
// nos dois entra aqui.

export function formatMoney(valor) {
    return valor.toFixed(2).replace('.', ',');
}

const MAX_FOTO_BYTES = 4096 * 1024; // mesmo limite de Store/UpdateTrabalhoRequest (max:4096 KB)
const MAX_DIMENSAO_FOTO = 1600; // px no maior lado — suficiente pra tela e PDF, sem pesar upload
const QUALIDADE_JPEG = 0.82;

// O servidor não tem a extensão GD habilitada (não dá pra redimensionar em
// PHP sem mexer no php.ini), então a conversão acontece aqui no navegador via
// <canvas> antes do upload: aceita a foto no tamanho original da câmera/celular
// e devolve um JPEG redimensionado. Só reprocessa quem realmente precisa —
// fotos já pequenas passam direto, sem perda de qualidade desnecessária.
export function converterParaTamanhoIdeal(arquivo) {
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

// pecaBloco: o elemento que contém .peca-fotos-input e .peca-fotos-preview —
// tanto o bloco de "identidade da peça" do wizard quanto o bloco único da
// edição seguem essa mesma marcação interna.
export function configurarFotosPreview(pecaBloco) {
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

            // Reconstrói o input com os arquivos já convertidos: sem essa troca o
            // navegador ainda enviaria os arquivos originais no submit.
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
