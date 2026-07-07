@extends('layout.app')

@section('title', 'Nova Ordem de Serviço - Ateliah')
@section('page-title', 'Ordens de Serviço')

@section('content')


    @if (session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Erro!</strong>
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif
    <!-- Main content -->
    <div class="flex flex-1 overflow-hidden">
        <!-- Sidebar secundário (Funcionalidades) -->
        <div class="hidden md:flex md:flex-col w-72 border-r border-gray-200 bg-white rounded-lg shadow-lg mr-6">
            <div class="pt-6 pb-2 px-4">
                <h3 class="text-lg font-semibold text-gray-800"><i
                        class="fas fa-cogs mr-2 text-indigo-600"></i>Funcionalidades</h3>
            </div>
            <div class="flex-1 px-4 py-2 overflow-y-auto">
                <nav class="space-y-1">
                    <a href="{{ route('ordens_servicos.index') }}"
                        class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 rounded-md hover:bg-indigo-100 hover:text-indigo-600 group">
                        <i class="fas fa-list-alt mr-3 text-gray-500 group-hover:text-indigo-500"></i>
                        <span>Ordens Registradas</span>
                    </a>
                    <a href="{{ route('ordens_servicos.cadastrar_ordem') }}"
                        class="flex items-center px-3 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md group">
                        <i class="fas fa-plus-circle mr-3"></i>
                        <span>Nova Ordem de Serviço</span>
                    </a>
                    {{--  adicionar outros links relacionados a OS aqui --}}
                </nav>
            </div>
        </div>

        <!-- Área principal do formulário -->
        <div class="flex-1 overflow-y-auto">
            <div class="bg-white shadow-xl rounded-lg">

                <div class="px-6 py-4 bg-indigo-600 rounded-t-lg flex justify-between items-center">
                    <h3 class="text-xl font-semibold text-white"><i class="fas fa-clipboard-list mr-2"></i>Nova Ordem de
                        Serviço</h3>

                </div>

                <form method="POST" action="{{ route('ordens_servicos.store') }}" class="p-6 space-y-8">
                    @csrf


                    <fieldset class="border border-gray-300 p-4 rounded-md shadow-sm">
                        <legend class="text-lg font-semibold text-indigo-700 px-2"><i
                                class="fas fa-info-circle mr-2"></i>Dados Gerais da OS</legend>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-4">
                            <div>
                                <label for="data_abertura" class="block text-sm font-medium text-gray-700">Data de
                                    Abertura</label>
                                <input type="date" name="data_abertura" id="data_abertura" value="{{ date('Y-m-d') }}"
                                    readonly
                                    class="mt-1 block w-full bg-gray-100 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                            </div>
                            <div>
                                <label for="data_entrega_prevista" class="block text-sm font-medium text-gray-700">Data de
                                    Entrega Prevista <span class="text-red-500">*</span></label>
                                <input type="date" name="data_entrega_prevista" id="data_entrega_prevista" required
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                            </div>
                            <div>
                                <label for="status_os" class="block text-sm font-medium text-gray-700">Status da OS <span
                                        class="text-red-500">*</span></label>
                                <select id="status_os" name="status_os" required
                                    class="mt-1 block w-full py-2.5 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <option value="aberta" selected>Aberta</option>
                                    <option value="em_andamento">Em Andamento</option>
                                    <option value="aguardando_material">Aguardando Material</option>
                                    <option value="pronta_retirada">Pronta para Retirada</option>
                                    <option value="finalizada">Finalizada</option>

                                </select>
                            </div>
                        </div>
                    </fieldset>

                    <!-- Seção: Cliente -->
                    <fieldset class="border border-gray-300 p-4 rounded-md shadow-sm">
                        <legend class="text-lg font-semibold text-indigo-700 px-2"><i
                                class="fas fa-user-tag mr-2"></i>Cliente</legend>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                            <div>
                                <label for="cliente_id" class="block text-sm font-medium text-gray-700">Selecionar Cliente
                                    <span class="text-red-500">*</span></label>
                                <select id="cliente_id" name="client_id" required
                                    class="mt-1 block w-full py-2.5 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <option value="">Selecione um cliente...</option>
                                    {{-- Exemplo de como popular com Laravel: --}}
                                    @if ($clientes->isEmpty())
                                        <option value="" disabled>Nenhum cliente cadastrado</option>
                                    @endif
                                    @foreach ($clientes as $client)
                                        <option value="{{ $client->id }}" data-telefone="{{ $client->telefone }}"
                                            data-email="{{ $client->email }}">
                                            {{ $client->name }} ({{ $client->cpf ?? 'CPF não informado' }})
                                        </option>
                                    @endforeach

                                </select>
                                <p class="mt-1 text-xs text-gray-500">Não encontrou o cliente? <a
                                        href="{{ route('clientes.cadastrar_clientes') }}"
                                        class="text-indigo-600 hover:underline font-medium">Cadastre um novo aqui</a>.</p>
                            </div>
                            <div id="info_cliente_selecionado"
                                class="mt-1 p-3 bg-indigo-50 border border-indigo-200 rounded-md text-sm text-indigo-700 hidden">
                                <p><strong>Telefone:</strong> <span id="cliente_telefone_info">---</span></p>
                                <p><strong>Email:</strong> <span id="cliente_email_info">---</span></p>
                            </div>
                        </div>
                    </fieldset>

                    <!-- Seção: Itens da Ordem de Serviço -->
                    <fieldset class="border border-gray-300 p-4 rounded-md shadow-sm">
                        <legend class="text-lg font-semibold text-indigo-700 px-2"><i class="fas fa-box-open mr-2"></i>Itens
                            do Serviço</legend>
                        <div id="itens_servico_container" class="space-y-6 mt-4">

                            <div class="item-servico p-4 border border-dashed border-gray-400 rounded-md relative">
                                <div class="flex justify-between items-center mb-3">
                                    <h4 class="text-md font-semibold text-gray-700">Item 1</h4>
                                    <button type="button"
                                        class="removeItemBtn hidden text-red-500 hover:text-red-700 absolute top-2 right-2 text-sm"
                                        title="Remover Item">
                                        <i class="fas fa-times-circle fa-lg"></i>
                                    </button>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-x-6 gap-y-4">
                                    <div class="md:col-span-2">
                                        <label for="item_descricao_0"
                                            class="block text-sm font-medium text-gray-700">Descrição do Serviço/Produto
                                            <span class="text-red-500">*</span></label>
                                        <input type="text" name="itens[0][descricao]" id="item_descricao_0" required
                                            placeholder="Ex: Ajuste de barra de calça social"
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                    </div>
                                    <div>
                                        <label for="item_tipo_servico_0"
                                            class="block text-sm font-medium text-gray-700">Tipo de Serviço</label>
                                        <select name="itens[0][tipo_servico]" id="item_tipo_servico_0"
                                            class="mt-1 block w-full py-2.5 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                            <option value="">Selecione...</option>
                                            <option value="ajuste">Ajuste</option>
                                            <option value="confeccao">Confecção</option>
                                            <option value="reparo">Reparo</option>
                                            <option value="customizacao">Customização</option>
                                            <option value="outro">Outro</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="item_quantidade_0"
                                            class="block text-sm font-medium text-gray-700">Quantidade <span
                                                class="text-red-500">*</span></label>
                                        <input type="number" name="itens[0][quantidade]" id="item_quantidade_0" required
                                            value="1" min="1"
                                            class="item-quantidade mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                    </div>
                                    <div>
                                        <label for="item_valor_unitario_0"
                                            class="block text-sm font-medium text-gray-700">Valor Unitário (R$) <span
                                                class="text-red-500">*</span></label>
                                        <input type="number" step="0.01" name="itens[0][valor_unitario]"
                                            id="item_valor_unitario_0" required placeholder="0.00"
                                            class="item-valor-unitario mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                    </div>
                                    <div class="flex items-end">
                                        <p class="text-sm font-medium text-gray-700">Subtotal: R$ <span
                                                class="item-subtotal font-bold">0.00</span></p>
                                    </div>
                                </div>
                                <div class="mt-4 md:col-span-3">
                                    <label for="item_medidas_0" class="block text-sm font-medium text-gray-700">Medidas /
                                        Detalhes Específicos</label>
                                    <textarea name="itens[0][medidas]" id="item_medidas_0" rows="2"
                                        placeholder="Ex: Busto: 90cm, Cintura: 70cm. Cor do tecido: Azul Royal."
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5"></textarea>
                                </div>
                            </div>

                        </div>
                        <button type="button" id="addItemBtn"
                            class="mt-6 px-4 py-2 text-sm font-medium text-indigo-600 bg-indigo-100 border border-transparent rounded-md hover:bg-indigo-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <i class="fas fa-plus mr-2"></i>Adicionar Outro Item
                        </button>
                    </fieldset>


                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <fieldset class="border border-gray-300 p-4 rounded-md shadow-sm">
                            <legend class="text-lg font-semibold text-indigo-700 px-2"><i
                                    class="fas fa-user-cog mr-2"></i>Responsável</legend>
                            <div class="mt-4">
                                <label for="funcionario_id" class="block text-sm font-medium text-gray-700">Funcionário
                                    Responsável <span class="text-red-500">*</span></label>
                                <select id="funcionario_id" name="funcionario_id" required
                                    class="mt-1 block w-full py-2.5 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <option value="">Selecione um funcionário...</option>

                                    @if ($funcionarios->isEmpty())
                                        <option value="" disabled>Nenhum funcionário cadastrado</option>
                                    @endif
                                    @foreach ($funcionarios as $funcionario)
                                        <option value="{{ $funcionario->id }}">{{ $funcionario->name }}
                                            ({{ $funcionario->cargo ?? 'Cargo não informado' }})</option>
                                    @endforeach


                                </select>
                            </div>
                        </fieldset>

                        <fieldset class="border border-gray-300 p-4 rounded-md shadow-sm">
                            <legend class="text-lg font-semibold text-indigo-700 px-2"><i
                                    class="fas fa-dollar-sign mr-2"></i>Pagamento</legend>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 mt-4">
                                <div>
                                    <label for="valor_total_servicos"
                                        class="block text-sm font-medium text-gray-700">Valor Total (R$)</label>
                                    <input type="text" name="valor_total" id="valor_total_servicos" readonly
                                        class="mt-1 block w-full bg-gray-100 border-gray-300 rounded-md shadow-sm sm:text-sm p-2.5 font-bold"
                                        value="0.00">
                                </div>
                                <div>
                                    <label for="sinal_adiantamento" class="block text-sm font-medium text-gray-700">Sinal
                                        / Adiantamento (R$)</label>
                                    <input type="number" step="0.01" name="sinal_adiantamento"
                                        id="sinal_adiantamento" placeholder="0.00"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                </div>
                                <div class="sm:col-span-2">
                                    <label for="valor_restante" class="block text-sm font-medium text-gray-700">Valor
                                        Restante (R$)</label>
                                    <input type="text" name="valor_restante" id="valor_restante" readonly
                                        class="mt-1 block w-full bg-gray-100 border-gray-300 rounded-md shadow-sm sm:text-sm p-2.5 font-bold"
                                        value="0.00">
                                </div>
                                <div class="sm:col-span-2">
                                    <label for="forma_pagamento" class="block text-sm font-medium text-gray-700">Forma de
                                        Pagamento (Sinal)</label>
                                    <select id="forma_pagamento" name="forma_pagamento"
                                        class="mt-1 block w-full py-2.5 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                        <option value="">Selecione...</option>
                                        <option value="dinheiro">Dinheiro</option>
                                        <option value="cartao_debito">Cartão de Débito</option>
                                        <option value="cartao_credito">Cartão de Crédito</option>
                                        <option value="pix">PIX</option>
                                        <option value="transferencia">Transferência Bancária</option>
                                        <option value="nao_aplicavel">Não Aplicável (Sem Sinal)</option>
                                    </select>
                                </div>
                            </div>
                        </fieldset>
                    </div>


                    <fieldset class="border border-gray-300 p-4 rounded-md shadow-sm">
                        <legend class="text-lg font-semibold text-indigo-700 px-2"><i
                                class="far fa-comment-dots mr-2"></i>Observações Gerais</legend>
                        <div class="mt-4">
                            <textarea id="observacoes" name="observacoes" rows="4"
                                placeholder="Adicione quaisquer observações relevantes sobre a ordem de serviço, preferências do cliente, detalhes de materiais, etc."
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5"></textarea>
                        </div>
                    </fieldset>

                    <div class="mt-8 flex items-center justify-end space-x-4 border-t border-gray-200 pt-6">
                        <a href="{{ route('ordens_servicos.index') }}"
                            class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition ease-in-out duration-150">
                            Cancelar
                        </a>
                        <button type="submit"
                            class="px-6 py-2.5 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition ease-in-out duration-150">
                            <i class="fas fa-save mr-2"></i>Salvar Ordem de Serviço
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const itensContainer = document.getElementById('itens_servico_container');
            const addItemBtn = document.getElementById('addItemBtn');
            let itemIndex = 0; 

            function initializeNewItem(itemDiv, currentIndex) {
                itemDiv.querySelector('h4').textContent = `Item ${currentIndex + 1}`;

                itemDiv.querySelectorAll('[id^="item_"]').forEach(el => {
                    const oldId = el.id;
                    const newId = oldId.replace(/_\d+$/, `_${currentIndex}`);
                    el.id = newId;
                    if (el.name) {
                        el.name = el.name.replace(/\[\d+\]/, `[${currentIndex}]`);
                    }
                    const label = itemDiv.querySelector(`label[for="${oldId}"]`);
                    if (label) {
                        label.setAttribute('for', newId);
                    }
                });

                
                itemDiv.querySelector(`input[name="itens[${currentIndex}][descricao]"]`).value = '';
                itemDiv.querySelector(`select[name="itens[${currentIndex}][tipo_servico]"]`).value = '';
                itemDiv.querySelector(`input[name="itens[${currentIndex}][valor_unitario]"]`).value = '';
                itemDiv.querySelector(`textarea[name="itens[${currentIndex}][medidas]"]`).value = '';
                const quantidadeInput = itemDiv.querySelector(`input[name="itens[${currentIndex}][quantidade]"]`);
                if (quantidadeInput) quantidadeInput.value = '1';
                
                const subtotalSpan = itemDiv.querySelector('.item-subtotal');
                if (subtotalSpan) subtotalSpan.textContent = '0.00';


                
                const qtyInput = itemDiv.querySelector('.item-quantidade');
                const valInput = itemDiv.querySelector('.item-valor-unitario');
                if (qtyInput) {
                    qtyInput.removeEventListener('input', calculateAllTotals); 
                    qtyInput.addEventListener('input', calculateAllTotals);
                }
                if (valInput) {
                    valInput.removeEventListener('input', calculateAllTotals); 
                    valInput.addEventListener('input', calculateAllTotals);
                }

              
            }

            function updateRemoveButtonsVisibility() {
                const itemServicoDivs = itensContainer.querySelectorAll('.item-servico');
                itemServicoDivs.forEach((div, index) => {
                    const removeBtn = div.querySelector('.removeItemBtn');
                    if (removeBtn) {
                        
                        removeBtn.classList.toggle('hidden', itemServicoDivs.length <= 1);
                    }
                    // Atualizar o título do item (Ex: Item 1, Item 2)
                    const title = div.querySelector('h4');
                    if (title) {
                        title.textContent = `Item ${index + 1}`;
                    }
                });
            }

            addItemBtn.addEventListener('click', function() {
                itemIndex++; // Incrementa o índice para o novo item
                const firstItem = itensContainer.querySelector('.item-servico');
                const newItem = firstItem.cloneNode(true);

                initializeNewItem(newItem, itemIndex);
                
                itensContainer.appendChild(newItem);

               
                updateRemoveButtonsVisibility();
                calculateAllTotals();
            });

            itensContainer.addEventListener('click', function(e) {
                const removeItemButton = e.target.closest('.removeItemBtn');
                if (removeItemButton) {
                    const itemToRemove = removeItemButton.closest('.item-servico');
                    if (itensContainer.querySelectorAll('.item-servico').length > 1) {
                        itemToRemove.remove();
                        
                        
                        itemIndex = -1; // Será incrementado no loop para o índice correto
                        itensContainer.querySelectorAll('.item-servico').forEach((item, idx) => {
                            itemIndex = idx; // Atualiza o itemIndex global para o último item processado
                            
                            reIndexItem(item, idx);
                        });
                        if (itemIndex === -1) itemIndex = 0; // Caso todos sejam removidos e um novo seja adicionado

                        updateRemoveButtonsVisibility(); // Atualiza visibilidade dos botões
                        calculateAllTotals(); // Recalcula totais
                    }
                }
            });

            // Função auxiliar para re-indexar itens sem limpar seus valores
            function reIndexItem(itemDiv, currentIndex) {
                itemDiv.querySelector('h4').textContent = `Item ${currentIndex + 1}`;
                itemDiv.querySelectorAll('[id^="item_"]').forEach(el => {
                    const oldId = el.id;
                    const newId = oldId.replace(/_\d+$/, `_${currentIndex}`);
                    el.id = newId;
                    if (el.name) {
                        el.name = el.name.replace(/\[\d+\]/, `[${currentIndex}]`);
                    }
                    const label = itemDiv.querySelector(`label[for="${oldId}"]`);
                    if (label) {
                        label.setAttribute('for', newId);
                    }
                });
            }

            function calculateAllTotals() {
                let valorTotalServicos = 0;
                itensContainer.querySelectorAll('.item-servico').forEach(itemDiv => {
                    const quantidadeInput = itemDiv.querySelector('.item-quantidade');
                    const valorUnitarioInput = itemDiv.querySelector('.item-valor-unitario');
                    const subtotalSpan = itemDiv.querySelector('.item-subtotal');

                    const quantidade = parseFloat(quantidadeInput.value) || 0;
                    const valorUnitario = parseFloat(valorUnitarioInput.value) || 0;
                    const subtotalItem = quantidade * valorUnitario;

                    if (subtotalSpan) subtotalSpan.textContent = subtotalItem.toFixed(2);
                    valorTotalServicos += subtotalItem;
                });

                const valorTotalServicosInput = document.getElementById('valor_total_servicos');
                if (valorTotalServicosInput) valorTotalServicosInput.value = valorTotalServicos.toFixed(2);

                const sinalAdiantamentoInput = document.getElementById('sinal_adiantamento');
                const valorRestanteInput = document.getElementById('valor_restante');

                const sinalAdiantamento = parseFloat(sinalAdiantamentoInput.value) || 0;
                const valorRestante = valorTotalServicos - sinalAdiantamento;
                if (valorRestanteInput) valorRestanteInput.value = valorRestante.toFixed(2);
            }

            // Inicialização do primeiro item
            const firstItemDiv = itensContainer.querySelector('.item-servico');
            if (firstItemDiv) {
                // No DOMContentLoaded, o primeiro item já existe, itemIndex é 0
                // Apenas configuramos seus listeners e atualizamos a UI globalmente
                const qtyInput = firstItemDiv.querySelector('.item-quantidade');
                const valInput = firstItemDiv.querySelector('.item-valor-unitario');
                if (qtyInput) qtyInput.addEventListener('input', calculateAllTotals);
                if (valInput) valInput.addEventListener('input', calculateAllTotals);
            }
            updateRemoveButtonsVisibility(); // Chamada inicial para o primeiro item
            calculateAllTotals(); // Chamada inicial

            const sinalInput = document.getElementById('sinal_adiantamento');
            if (sinalInput) {
                sinalInput.addEventListener('input', calculateAllTotals);
            }

            // Lógica do cliente (mantida como estava)
            const clienteSelect = document.getElementById('cliente_id');
            const infoClienteDiv = document.getElementById('info_cliente_selecionado');
            const clienteTelefoneSpan = document.getElementById('cliente_telefone_info');
            const clienteEmailSpan = document.getElementById('cliente_email_info');

            if (clienteSelect && infoClienteDiv && clienteTelefoneSpan && clienteEmailSpan) {
                clienteSelect.addEventListener('change', function() {
                    const selectedOption = this.options[this.selectedIndex];
                    const telefone = selectedOption.dataset.telefone;
                    const email = selectedOption.dataset.email;

                    if (this.value && (telefone || email) ) { // Mostrar se tiver valor e pelo menos um dos dados
                        clienteTelefoneSpan.textContent = telefone || "---";
                        clienteEmailSpan.textContent = email || "---";
                        infoClienteDiv.classList.remove('hidden');
                    } else {
                        infoClienteDiv.classList.add('hidden');
                        clienteTelefoneSpan.textContent = "---";
                        clienteEmailSpan.textContent = "---";
                    }
                });
            }
        });
    </script>
@endsection