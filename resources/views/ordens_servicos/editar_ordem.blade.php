@extends('layout.app')

@section('title', 'Editar Ordem de Serviço - Ateliah')
@section('page-title', 'Ordens de Serviço')

@section('content')

    @if(session()->has('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Sucesso!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if(session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Erro!</strong>
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Ops! Algo deu errado.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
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
                        class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 rounded-md hover:bg-indigo-100 hover:text-indigo-600 group">
                        <i class="fas fa-plus-circle mr-3 text-gray-500 group-hover:text-indigo-500"></i>
                        <span>Nova Ordem de Serviço</span>
                    </a>
                    {{-- Link para a própria edição, pode ser útil --}}
                    <a href="{{ route('ordens_servicos.editar_ordem', $ordem->id) }}"
                         class="flex items-center px-3 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md group">
                        <i class="fas fa-edit mr-3"></i>
                        <span>Editar OS #{{ $ordem->numero_os }}</span>
                    </a>
                </nav>
            </div>
        </div>

        <!-- Área principal do formulário -->
        <div class="flex-1 overflow-y-auto">
            <div class="bg-white shadow-xl rounded-lg">
                <!-- Cabeçalho do Formulário -->
                <div class="px-6 py-4 bg-indigo-600 rounded-t-lg flex justify-between items-center">
                    <h3 class="text-xl font-semibold text-white"><i class="fas fa-edit mr-2"></i>Editar Ordem de
                        Serviço #{{ $ordem->numero_os }}</h3>
                </div>

                {{-- MODIFICAÇÃO: Action da rota e método PUT --}}
                <form method="POST" action="{{ route('ordens_servicos.update', $ordem->id) }}" class="p-6 space-y-8">
                    @csrf
                    @method('PUT') {{-- Importante para o Laravel reconhecer como requisição PUT --}}

                    <!-- Seção: Dados Gerais da OS -->
                    <fieldset class="border border-gray-300 p-4 rounded-md shadow-sm">
                        <legend class="text-lg font-semibold text-indigo-700 px-2"><i
                                class="fas fa-info-circle mr-2"></i>Dados Gerais da OS</legend>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-4">
                            <div>
                                <label for="data_abertura" class="block text-sm font-medium text-gray-700">Data de
                                    Abertura</label>
                                {{-- MODIFICAÇÃO: Carregar valor da OS e tornar readonly se não for editável --}}
                                <input type="date" name="data_abertura" id="data_abertura"
                                    value="{{ old('data_abertura', \Carbon\Carbon::parse($ordem->data_abertura)->format('Y-m-d')) }}"
                                    readonly {{-- Decida se este campo pode ser editado. Se sim, remova 'readonly' --}}
                                    class="mt-1 block w-full bg-gray-100 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                            </div>
                            <div>
                                <label for="data_entrega_prevista" class="block text-sm font-medium text-gray-700">Data de
                                    Entrega Prevista <span class="text-red-500">*</span></label>
                                {{-- MODIFICAÇÃO: Carregar valor da OS --}}
                                <input type="date" name="data_entrega_prevista" id="data_entrega_prevista" required
                                    value="{{ old('data_entrega_prevista', \Carbon\Carbon::parse($ordem->data_entrega_prevista)->format('Y-m-d')) }}"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                            </div>
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700">Status da OS <span
                                        class="text-red-500">*</span></label>
                                <select id="status" name="status" required
                                    class="mt-1 block w-full py-2.5 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <option value="aberta" {{ old('status', $ordem->status) == 'aberta' ? 'selected' : '' }}>Aberta</option>
                                    <option value="em_andamento" {{ old('status', $ordem->status) == 'em_andamento' ? 'selected' : '' }}>Em Andamento</option>
                                    <option value="aguardando_material" {{ old('status', $ordem->status) == 'aguardando_material' ? 'selected' : '' }}>Aguardando Material</option>
                                    <option value="aguardando_aprovacao" {{ old('status', $ordem->status) == 'aguardando_aprovacao' ? 'selected' : '' }}>Aguardando Aprovação</option>
                                    <option value="pronta_retirada" {{ old('status', $ordem->status) == 'pronta_retirada' ? 'selected' : '' }}>Pronta para Retirada</option>
                                    <option value="finalizada" {{ old('status', $ordem->status) == 'finalizada' ? 'selected' : '' }}>Finalizada</option>
                                    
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
                                <label for="client_id" class="block text-sm font-medium text-gray-700">Selecionar Cliente
                                    <span class="text-red-500">*</span></label>
                                {{-- MODIFICAÇÃO: Carregar valor da OS --}}
                                <select id="client_id" name="client_id" required
                                    class="mt-1 block w-full py-2.5 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <option value="">Selecione um cliente...</option>
                                    @foreach ($clientes as $client)
                                        <option value="{{ $client->id }}"
                                            {{ old('client_id', $ordem->client_id) == $client->id ? 'selected' : '' }}
                                            data-telefone="{{ $client->telefone }}"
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
                                class="mt-1 p-3 bg-indigo-50 border border-indigo-200 rounded-md text-sm text-indigo-700 {{ $ordem->client ? '' : 'hidden' }}">
                                <p><strong>Telefone:</strong> <span id="cliente_telefone_info">{{ $ordem->client->telefone ?? '---' }}</span></p>
                                <p><strong>Email:</strong> <span id="cliente_email_info">{{ $ordem->client->email ?? '---' }}</span></p>
                            </div>
                        </div>
                    </fieldset>

                    <!-- Seção: Itens da Ordem de Serviço -->
                    <fieldset class="border border-gray-300 p-4 rounded-md shadow-sm">
                        <legend class="text-lg font-semibold text-indigo-700 px-2"><i class="fas fa-box-open mr-2"></i>Itens
                            do Serviço</legend>

                        {{-- Template for new service items --}}
                        <template id="item_servico_template">
                            <div class="item-servico p-4 border border-dashed border-gray-400 rounded-md relative">
                                <input type="hidden" name="itens[NEW_INDEX][id]" value=""> {{-- ID will be empty for new items --}}
                                <div class="flex justify-between items-center mb-3">
                                    <h4 class="text-md font-semibold text-gray-700">Item X</h4>
                                    <button type="button"
                                        class="removeItemBtn text-red-500 hover:text-red-700 absolute top-2 right-2 text-sm"
                                        title="Remover Item">
                                        <i class="fas fa-times-circle fa-lg"></i>
                                    </button>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-x-6 gap-y-4">
                                    <div class="md:col-span-2">
                                        <label for="item_descricao_NEW_INDEX"
                                            class="block text-sm font-medium text-gray-700">Descrição do Serviço/Produto
                                            <span class="text-red-500">*</span></label>
                                        <input type="text" name="itens[NEW_INDEX][descricao]" id="item_descricao_NEW_INDEX" required
                                            value=""
                                            placeholder="Ex: Ajuste de barra de calça social"
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                    </div>
                                    <div>
                                        <label for="item_tipo_servico_NEW_INDEX"
                                            class="block text-sm font-medium text-gray-700">Tipo de Serviço</label>
                                        <select name="itens[NEW_INDEX][tipo_servico]" id="item_tipo_servico_NEW_INDEX"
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
                                        <label for="item_quantidade_NEW_INDEX"
                                            class="block text-sm font-medium text-gray-700">Quantidade <span
                                                class="text-red-500">*</span></label>
                                        <input type="number" name="itens[NEW_INDEX][quantidade]" id="item_quantidade_NEW_INDEX" required
                                            value="1" min="1"
                                            class="item-quantidade mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                    </div>
                                    <div>
                                        <label for="item_valor_unitario_NEW_INDEX"
                                            class="block text-sm font-medium text-gray-700">Valor Unitário (R$) <span
                                                class="text-red-500">*</span></label>
                                        <input type="number" step="0.01" name="itens[NEW_INDEX][valor_unitario]"
                                            id="item_valor_unitario_NEW_INDEX" required placeholder="0.00"
                                            value=""
                                            class="item-valor-unitario mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                    </div>
                                    <div class="flex items-end">
                                        <p class="text-sm font-medium text-gray-700">Subtotal: R$ <span
                                                class="item-subtotal font-bold">0.00</span></p>
                                    </div>
                                </div>
                                <div class="mt-4 md:col-span-3">
                                    <label for="item_medidas_NEW_INDEX" class="block text-sm font-medium text-gray-700">Medidas /
                                        Detalhes Específicos</label>
                                    <textarea name="itens[NEW_INDEX][medidas]" id="item_medidas_NEW_INDEX" rows="2"
                                        placeholder="Ex: Busto: 90cm, Cintura: 70cm. Cor do tecido: Azul Royal."
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5"></textarea>
                                </div>
                            </div>
                        </template>

                        <div id="itens_servico_container" class="space-y-6 mt-4">
                            {{-- MODIFICAÇÃO: Carregar itens existentes da OS --}}
                            @forelse ($ordem->itenservicos as $index => $item)
                            <div class="item-servico p-4 border border-dashed border-gray-400 rounded-md relative">
                                <input type="hidden" name="itens[{{ $index }}][id]" value="{{ $item->id }}"> {{-- ID do item existente --}}
                                <div class="flex justify-between items-center mb-3">
                                    <h4 class="text-md font-semibold text-gray-700">Item {{ $index + 1 }}</h4>
                                    <button type="button"
                                        class="removeItemBtn {{ $ordem->itenservicos->count() <= 1 ? 'hidden' : '' }} text-red-500 hover:text-red-700 absolute top-2 right-2 text-sm"
                                        title="Remover Item">
                                        <i class="fas fa-times-circle fa-lg"></i>
                                    </button>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-x-6 gap-y-4">
                                    <div class="md:col-span-2">
                                        <label for="item_descricao_{{ $index }}"
                                            class="block text-sm font-medium text-gray-700">Descrição do Serviço/Produto
                                            <span class="text-red-500">*</span></label>
                                        <input type="text" name="itens[{{ $index }}][descricao]" id="item_descricao_{{ $index }}" required
                                            value="{{ old('itens.'.$index.'.descricao', $item->descricao) }}"
                                            placeholder="Ex: Ajuste de barra de calça social"
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                    </div>
                                    <div>
                                        <label for="item_tipo_servico_{{ $index }}"
                                            class="block text-sm font-medium text-gray-700">Tipo de Serviço</label>
                                        <select name="itens[{{ $index }}][tipo_servico]" id="item_tipo_servico_{{ $index }}"
                                            class="mt-1 block w-full py-2.5 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                            <option value="">Selecione...</option>
                                            <option value="ajuste" {{ old('itens.'.$index.'.tipo_servico', $item->tipo_servico) == 'ajuste' ? 'selected' : '' }}>Ajuste</option>
                                            <option value="confeccao" {{ old('itens.'.$index.'.tipo_servico', $item->tipo_servico) == 'confeccao' ? 'selected' : '' }}>Confecção</option>
                                            <option value="reparo" {{ old('itens.'.$index.'.tipo_servico', $item->tipo_servico) == 'reparo' ? 'selected' : '' }}>Reparo</option>
                                            <option value="customizacao" {{ old('itens.'.$index.'.tipo_servico', $item->tipo_servico) == 'customizacao' ? 'selected' : '' }}>Customização</option>
                                            <option value="outro" {{ old('itens.'.$index.'.tipo_servico', $item->tipo_servico) == 'outro' ? 'selected' : '' }}>Outro</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="item_quantidade_{{ $index }}"
                                            class="block text-sm font-medium text-gray-700">Quantidade <span
                                                class="text-red-500">*</span></label>
                                        <input type="number" name="itens[{{ $index }}][quantidade]" id="item_quantidade_{{ $index }}" required
                                            value="{{ old('itens.'.$index.'.quantidade', $item->quantidade) }}" min="1"
                                            class="item-quantidade mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                    </div>
                                    <div>
                                        <label for="item_valor_unitario_{{ $index }}"
                                            class="block text-sm font-medium text-gray-700">Valor Unitário (R$) <span
                                                class="text-red-500">*</span></label>
                                        <input type="number" step="0.01" name="itens[{{ $index }}][valor_unitario]"
                                            id="item_valor_unitario_{{ $index }}" required placeholder="0.00"
                                            value="{{ old('itens.'.$index.'.valor_unitario', number_format($item->valor_unitario, 2, '.', '')) }}"
                                            class="item-valor-unitario mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                    </div>
                                    <div class="flex items-end">
                                        <p class="text-sm font-medium text-gray-700">Subtotal: R$ <span
                                                class="item-subtotal font-bold">{{ number_format($item->quantidade * $item->valor_unitario, 2, '.', '') }}</span></p>
                                    </div>
                                </div>
                                <div class="mt-4 md:col-span-3">
                                    <label for="item_medidas_{{ $index }}" class="block text-sm font-medium text-gray-700">Medidas /
                                        Detalhes Específicos</label>
                                    <textarea name="itens[{{ $index }}][medidas]" id="item_medidas_{{ $index }}" rows="2"
                                        placeholder="Ex: Busto: 90cm, Cintura: 70cm. Cor do tecido: Azul Royal."
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">{{ old('itens.'.$index.'.medidas', $item->medidas) }}</textarea>
                                </div>
                            </div>
                            @empty
                            <p id="no_items_message" class="text-gray-500">Nenhum item de serviço cadastrado para esta OS. Adicione um abaixo.</p>
                            @endforelse
                            <!-- Fim Item de Serviço Padrão -->
                        </div>
                        <button type="button" id="addItemBtn"
                            class="mt-6 px-4 py-2 text-sm font-medium text-indigo-600 bg-indigo-100 border border-transparent rounded-md hover:bg-indigo-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <i class="fas fa-plus mr-2"></i>Adicionar Outro Item
                        </button>
                    </fieldset>

                    <!-- Seção: Responsável e Pagamento -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <fieldset class="border border-gray-300 p-4 rounded-md shadow-sm">
                            <legend class="text-lg font-semibold text-indigo-700 px-2"><i
                                    class="fas fa-user-cog mr-2"></i>Responsável</legend>
                            <div class="mt-4">
                                <label for="funcionario_id" class="block text-sm font-medium text-gray-700">Funcionário
                                    Responsável <span class="text-red-500">*</span></label>
                                {{-- MODIFICAÇÃO: Carregar valor da OS --}}
                                <select id="funcionario_id" name="funcionario_id" required
                                    class="mt-1 block w-full py-2.5 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <option value="">Selecione um funcionário...</option>
                                     @foreach ($funcionarios as $funcionario)
                                     <option value="{{ $funcionario->id }}" {{ old('funcionario_id', $ordem->funcionario_id) == $funcionario->id ? 'selected' : '' }}>
                                        {{ $funcionario->name }} ({{ $funcionario->cargo ?? 'Cargo não informado' }})
                                     </option>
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
                                    {{-- MODIFICAÇÃO: Carregar valor da OS --}}
                                    <input type="text" name="valor_total" id="valor_total_servicos" readonly
                                        class="mt-1 block w-full bg-gray-100 border-gray-300 rounded-md shadow-sm sm:text-sm p-2.5 font-bold"
                                        value="{{ old('valor_total', number_format($ordem->valor_total, 2, '.', '')) }}">
                                </div>
                                <div>
                                    <label for="sinal_adiantamento" class="block text-sm font-medium text-gray-700">Sinal
                                        / Adiantamento (R$)</label>
                                    {{-- MODIFICAÇÃO: Carregar valor da OS --}}
                                    <input type="number" step="0.01" name="sinal_adiantamento"
                                        id="sinal_adiantamento" placeholder="0.00"
                                        value="{{ old('sinal_adiantamento', number_format($ordem->sinal_adiantamento, 2, '.', '')) }}"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                                </div>
                                <div class="sm:col-span-2">
                                    <label for="valor_restante" class="block text-sm font-medium text-gray-700">Valor
                                        Restante (R$)</label>
                                    {{-- MODIFICAÇÃO: Carregar valor da OS --}}
                                    <input type="text" name="valor_restante" id="valor_restante" readonly
                                        class="mt-1 block w-full bg-gray-100 border-gray-300 rounded-md shadow-sm sm:text-sm p-2.5 font-bold"
                                        value="{{ old('valor_restante', number_format($ordem->valor_restante, 2, '.', '')) }}">
                                </div>
                                <div class="sm:col-span-2">
                                    <label for="forma_pagamento" class="block text-sm font-medium text-gray-700">Forma de
                                        Pagamento (Sinal)</label>
                                    {{-- MODIFICAÇÃO: Carregar valor da OS --}}
                                    <select id="forma_pagamento" name="forma_pagamento"
                                        class="mt-1 block w-full py-2.5 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                        <option value="">Selecione...</option>
                                        <option value="dinheiro" {{ old('forma_pagamento', $ordem->forma_pagamento) == 'dinheiro' ? 'selected' : '' }}>Dinheiro</option>
                                        <option value="cartao_debito" {{ old('forma_pagamento', $ordem->forma_pagamento) == 'cartao_debito' ? 'selected' : '' }}>Cartão de Débito</option>
                                        <option value="cartao_credito" {{ old('forma_pagamento', $ordem->forma_pagamento) == 'cartao_credito' ? 'selected' : '' }}>Cartão de Crédito</option>
                                        <option value="pix" {{ old('forma_pagamento', $ordem->forma_pagamento) == 'pix' ? 'selected' : '' }}>PIX</option>
                                        <option value="transferencia" {{ old('forma_pagamento', $ordem->forma_pagamento) == 'transferencia' ? 'selected' : '' }}>Transferência Bancária</option>
                                        <option value="nao_aplicavel" {{ old('forma_pagamento', $ordem->forma_pagamento) == 'nao_aplicavel' ? 'selected' : '' }}>Não Aplicável (Sem Sinal)</option>
                                    </select>
                                </div>
                            </div>
                        </fieldset>
                    </div>

                    <!-- Seção: Observações -->
                    <fieldset class="border border-gray-300 p-4 rounded-md shadow-sm">
                        <legend class="text-lg font-semibold text-indigo-700 px-2"><i
                                class="far fa-comment-dots mr-2"></i>Observações Gerais</legend>
                        <div class="mt-4">
                            {{-- MODIFICAÇÃO: Carregar valor da OS --}}
                            <textarea id="observacoes" name="observacoes" rows="4"
                                placeholder="Adicione quaisquer observações relevantes sobre a ordem de serviço, preferências do cliente, detalhes de materiais, etc."
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">{{ old('observacoes', $ordem->observacoes) }}</textarea>
                        </div>
                    </fieldset>
                    <!-- Botões de Ação -->
                    <div class="mt-8 flex items-center justify-end space-x-4 border-t border-gray-200 pt-6">
                        <a href="{{ route('ordens_servicos.index') }}" {{-- Ou para a OS show: route('ordens_servicos.show', $ordem->id) --}}
                            class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition ease-in-out duration-150">
                            Cancelar
                        </a>
                        <button type="submit"
                            class="px-6 py-2.5 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition ease-in-out duration-150">
                            <i class="fas fa-save mr-2"></i>Atualizar Ordem de Serviço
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
        const itemTemplate = document.getElementById('item_servico_template');
        const noItemsMessage = document.getElementById('no_items_message');
        const form = document.querySelector('form[action*="ordens_servicos/update"]'); // Seja mais específico ao selecionar o formulário

        function initializeNewItem(itemDiv, currentIndex, isExistingItem = false) {
            itemDiv.querySelector('h4').textContent = `Item ${currentIndex + 1}`;

            const idRegex = new RegExp(`_(?:NEW_INDEX|${currentIndex -1}|${currentIndex}|${currentIndex + 1}|\\d+)$`);
            const nameRegex = new RegExp(`\\[(?:NEW_INDEX|${currentIndex -1}|${currentIndex}|${currentIndex + 1}|\\d+)\\]`);

            itemDiv.querySelectorAll('[id]').forEach(el => {
                if (el.id.startsWith('item_')) {
                    const oldId = el.id;
                    const newId = oldId.replace(idRegex, `_${currentIndex}`);
                    el.id = newId;
                    const label = itemDiv.querySelector(`label[for="${oldId}"]`);
                    if (label) {
                        label.setAttribute('for', newId);
                    }
                }
            });
            itemDiv.querySelectorAll('[name]').forEach(el => {
                 if (el.name.includes('itens[')) {
                    el.name = el.name.replace(nameRegex, `[${currentIndex}]`);
                }
            });

            if (!isExistingItem) {
                const descInput = itemDiv.querySelector(`input[name="itens[${currentIndex}][descricao]"]`);
                if(descInput) descInput.value = '';
                const medidasTextarea = itemDiv.querySelector(`textarea[name="itens[${currentIndex}][medidas]"]`);
                if(medidasTextarea) medidasTextarea.value = '';
                const valorUnitarioInput = itemDiv.querySelector(`input[name="itens[${currentIndex}][valor_unitario]"]`);
                if(valorUnitarioInput) valorUnitarioInput.value = '';
                const tipoServicoSelect = itemDiv.querySelector(`select[name="itens[${currentIndex}][tipo_servico]"]`);
                if(tipoServicoSelect) tipoServicoSelect.value = '';
                const hiddenIdInput = itemDiv.querySelector(`input[name="itens[${currentIndex}][id]"]`);
                if (hiddenIdInput) {
                    hiddenIdInput.value = '';
                }
                const quantidadeInput = itemDiv.querySelector(`input[name="itens[${currentIndex}][quantidade]"]`);
                if (quantidadeInput && !quantidadeInput.value) quantidadeInput.value = '1';
            }

            const qtyInput = itemDiv.querySelector('.item-quantidade');
            const valInput = itemDiv.querySelector('.item-valor-unitario');
            if (qtyInput && valInput) {
                qtyInput.removeEventListener('input', calculateAllTotals);
                valInput.removeEventListener('input', calculateAllTotals);
                qtyInput.addEventListener('input', calculateAllTotals);
                valInput.addEventListener('input', calculateAllTotals);
            }
            updateRemoveButtonsVisibility();
        }

        function updateRemoveButtonsVisibility() {
            const itemServicoDivs = itensContainer.querySelectorAll('.item-servico');
            itemServicoDivs.forEach((div, index) => {
                const removeBtn = div.querySelector('.removeItemBtn');
                if (removeBtn) {
                    removeBtn.classList.toggle('hidden', itemServicoDivs.length <= 1 && !isExistingItem(div));
                }
                const title = div.querySelector('h4');
                if (title) {
                    title.textContent = `Item ${index + 1}`;
                }
            });
             if (noItemsMessage) {
                noItemsMessage.style.display = itemServicoDivs.length === 0 ? 'block' : 'none';
            }
        }

        function isExistingItem(itemDiv) {
            const idInput = itemDiv.querySelector('input[type="hidden"][name*="[id]"]');
            return idInput && idInput.value !== '';
        }

        addItemBtn.addEventListener('click', function() {
            const newIndexForThisItem = itensContainer.querySelectorAll('.item-servico').length;
            const newItemFragment = itemTemplate.content.cloneNode(true);
            const newItem = newItemFragment.querySelector('.item-servico');
            initializeNewItem(newItem, newIndexForThisItem, false);
            itensContainer.appendChild(newItem);
            calculateAllTotals(); // Calcula após adicionar
            updateRemoveButtonsVisibility();
        });

        itensContainer.addEventListener('click', function(e) {
            const removeItemButton = e.target.closest('.removeItemBtn');
            if (removeItemButton) {
                const itemToRemove = removeItemButton.closest('.item-servico');
                const allItems = itensContainer.querySelectorAll('.item-servico');
                if (allItems.length > 1 || (allItems.length === 1 && !isExistingItem(itemToRemove))) {
                    itemToRemove.remove();
                    itensContainer.querySelectorAll('.item-servico').forEach((item, idx) => {
                        initializeNewItem(item, idx, isExistingItem(item));
                    });
                    calculateAllTotals(); // Calcula após remover
                    updateRemoveButtonsVisibility();
                }
            }
        });

        function calculateAllTotals() {
            console.log('calculateAllTotals chamada.'); // DEBUG
            let valorTotalServicosNumerico = 0;
            itensContainer.querySelectorAll('.item-servico').forEach(itemDiv => {
                const quantidadeInput = itemDiv.querySelector('.item-quantidade');
                const valorUnitarioInput = itemDiv.querySelector('.item-valor-unitario');
                const subtotalSpan = itemDiv.querySelector('.item-subtotal');

                const quantidade = parseFloat(quantidadeInput.value) || 0;
                let valorUnitarioStr = (valorUnitarioInput && valorUnitarioInput.value) ? valorUnitarioInput.value : '0';
                valorUnitarioStr = valorUnitarioStr.replace(',', '.');
                const valorUnitario = parseFloat(valorUnitarioStr) || 0;
                const subtotalItem = quantidade * valorUnitario;

                if (subtotalSpan) {
                    subtotalSpan.textContent = subtotalItem.toFixed(2).replace('.', ',');
                }
                valorTotalServicosNumerico += subtotalItem;
            });

            const valorTotalServicosInput = document.getElementById('valor_total_servicos');
            if (valorTotalServicosInput) {
                const valorFormatado = valorTotalServicosNumerico.toFixed(2);
                valorTotalServicosInput.value = valorFormatado;
                console.log('Definindo valor_total_servicos.value para:', valorFormatado); // DEBUG
            }

            const sinalAdiantamentoInput = document.getElementById('sinal_adiantamento');
            const valorRestanteInput = document.getElementById('valor_restante');
            let sinalAdiantamentoNumerico = 0;
            if (sinalAdiantamentoInput) {
                let sinalAdiantamentoStr = sinalAdiantamentoInput.value || '0';
                sinalAdiantamentoStr = sinalAdiantamentoStr.replace(',', '.');
                sinalAdiantamentoNumerico = parseFloat(sinalAdiantamentoStr) || 0;
            }
            const valorRestanteNumerico = valorTotalServicosNumerico - sinalAdiantamentoNumerico;
            if (valorRestanteInput) {
                const valorFormatadoRestante = valorRestanteNumerico.toFixed(2);
                valorRestanteInput.value = valorFormatadoRestante;
                console.log('Definindo valor_restante.value para:', valorFormatadoRestante); // DEBUG
            }
        }

        const sinalInput = document.getElementById('sinal_adiantamento');
        if (sinalInput) {
            sinalInput.addEventListener('input', calculateAllTotals);
        }

        itensContainer.querySelectorAll('.item-servico').forEach((itemDiv, idx) => {
            initializeNewItem(itemDiv, idx, true);
        });
        calculateAllTotals(); // Calcula na inicialização
        updateRemoveButtonsVisibility();

        const clienteSelect = document.getElementById('client_id');
        const infoClienteDiv = document.getElementById('info_cliente_selecionado');
        const clienteTelefoneSpan = document.getElementById('cliente_telefone_info');
        const clienteEmailSpan = document.getElementById('cliente_email_info');
        if (clienteSelect && infoClienteDiv && clienteTelefoneSpan && clienteEmailSpan) {
            clienteSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                if (this.value && selectedOption.dataset.telefone && selectedOption.dataset.email) {
                    const telefone = selectedOption.dataset.telefone;
                    const email = selectedOption.dataset.email;
                    clienteTelefoneSpan.textContent = telefone;
                    clienteEmailSpan.textContent = email;
                    infoClienteDiv.classList.remove('hidden');
                } else {
                    infoClienteDiv.classList.add('hidden');
                    clienteTelefoneSpan.textContent = "---";
                    clienteEmailSpan.textContent = "---";
                }
            });
            if(clienteSelect.value) {
                clienteSelect.dispatchEvent(new Event('change'));
            }
        }

        // ***** INÍCIO DA DEPURAÇÃO NO SUBMIT *****
        if (form) {
            form.addEventListener('submit', function(event) {
                console.log('Formulário está sendo submetido.'); // DEBUG

                // Chama calculateAllTotals uma ÚLTIMA vez para garantir que tudo está atualizado
                calculateAllTotals();

                const valorTotalInputNoSubmit = document.getElementById('valor_total_servicos');
                const valorSinalNoSubmit = document.getElementById('sinal_adiantamento');
                const valorRestanteNoSubmit = document.getElementById('valor_restante');

                console.log('--- VALORES NO MOMENTO DO SUBMIT ---');
                console.log('valor_total_servicos.value:', valorTotalInputNoSubmit ? valorTotalInputNoSubmit.value : 'NÃO ENCONTRADO');
                console.log('sinal_adiantamento.value:', valorSinalNoSubmit ? valorSinalNoSubmit.value : 'NÃO ENCONTRADO');
                console.log('valor_restante.value:', valorRestanteNoSubmit ? valorRestanteNoSubmit.value : 'NÃO ENCONTRADO');

                // Verifique se os itens também estão com ponto no valor unitário
                itensContainer.querySelectorAll('.item-servico .item-valor-unitario').forEach((itemValInput, index) => {
                    console.log(`Item ${index} valor_unitario.value:`, itemValInput.value);
                });

                // Para pausar a submissão e verificar o console, descomente a linha abaixo:
                // event.preventDefault();
                // alert('Submissão pausada. Verifique o console do navegador (F12).');
            });
        } else {
            console.error('Formulário principal não encontrado para adicionar listener de submit.');
        }
        // ***** FIM DA DEPURAÇÃO NO SUBMIT *****

    });
</script>

 @endsection 
