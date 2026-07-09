@extends('layout.app')

@section('title', 'Novo Trabalho - Ateliah')
@section('page-title', 'Novo Trabalho')

@section('content')

    <div class="space-y-6">

        @if (session()->has('error'))
            <div class="bg-error/10 border border-error text-error px-4 py-3 rounded-xl relative" role="alert">
                {{ session('error') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="bg-error/10 border border-error text-error px-4 py-3 rounded-xl relative" role="alert">
                <strong class="font-bold block mb-1">Ops! Algo deu errado.</strong>
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Cabeçalho do wizard: título + "Passo X de 4" + barra de progresso --}}
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Novo trabalho</p>
                <p id="wizard-step-label" class="text-xs text-primary font-semibold mt-0.5">Passo 1 de 4</p>
            </div>
            <a href="{{ route('trabalhos.index') }}" class="text-sm text-gray-500 hover:text-gray-700">Cancelar</a>
        </div>
        <div class="w-full h-1.5 bg-ateliah-100 rounded-full overflow-hidden -mt-4">
            <div id="wizard-progress-bar" class="h-full bg-primary rounded-full transition-all duration-300" style="width: 25%"></div>
        </div>

        <form method="POST" action="{{ route('trabalhos.store') }}" enctype="multipart/form-data" id="wizard-form">
            @csrf
            <input type="hidden" name="data_abertura" value="{{ date('Y-m-d') }}">

            <div class="bg-white border border-border rounded-2xl shadow-soft p-6 md:p-8">

                {{-- Passo 1: Cliente --}}
                <section class="wizard-step" data-step="1">
                    <h3 class="text-lg font-semibold text-ateliah-900 mb-4">Quem é o cliente?</h3>

                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-magnifying-glass text-gray-400 text-sm"></i>
                        </div>
                        <input type="text" id="cliente_busca" autocomplete="off"
                            class="block w-full h-11 pl-10 pr-3 border border-border rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-ateliah-500"
                            placeholder="Buscar cliente...">
                    </div>

                    <p id="clientes_lista_titulo" class="text-xs font-semibold text-gray-500 uppercase tracking-wide mt-5 mb-2">Clientes recentes</p>
                    <div id="clientes_lista" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 max-h-80 overflow-y-auto pr-1">
                        @foreach ($clientes as $client)
                            <button type="button" class="cliente-card flex items-center gap-3 text-left p-3 border-2 border-border rounded-xl hover:border-ateliah-300 transition {{ $loop->index >= 8 ? 'hidden' : '' }}"
                                data-client-id="{{ $client->id }}"
                                data-nome="{{ strtolower($client->name) }}"
                                data-telefone="{{ strtolower($client->telefone ?? '') }}"
                                data-recente="{{ $loop->index < 8 ? '1' : '0' }}">
                                <span class="w-9 h-9 rounded-full bg-ateliah-100 text-primary flex items-center justify-center text-sm font-semibold flex-shrink-0">
                                    {{ strtoupper(substr($client->name, 0, 1)) }}
                                </span>
                                <span class="min-w-0">
                                    <span class="block text-sm font-medium text-ateliah-900 truncate">{{ $client->name }}</span>
                                    <span class="block text-xs text-gray-500 truncate">{{ $client->telefone ?? '---' }}</span>
                                </span>
                            </button>
                        @endforeach
                        <p id="clientes_lista_vazio" class="hidden text-sm text-gray-500 py-2">Nenhum cliente encontrado.</p>
                    </div>

                    <a href="{{ route('clientes.cadastrar_clientes') }}" target="_blank"
                        class="mt-3 flex items-center justify-center gap-2 p-3 border-2 border-dashed border-ateliah-200 rounded-xl text-sm font-medium text-primary hover:bg-ateliah-50 transition">
                        <i class="fas fa-user-plus"></i> Novo cliente
                    </a>
                    <p class="text-xs text-gray-400 mt-1">Abre em uma nova aba. Depois de cadastrar, volte aqui e busque o cliente pelo nome.</p>

                    <p id="cliente_erro" class="hidden text-xs text-error mt-2">Selecione um cliente para continuar.</p>

                    <input type="hidden" name="client_id" id="client_id_input" value="{{ old('client_id') }}">
                </section>

                {{-- Passo 2: Peças --}}
                <section class="wizard-step hidden" data-step="2">
                    <h3 class="text-lg font-semibold text-ateliah-900 mb-4">Qual peça chegou?</h3>

                    <div id="pecas_container" class="space-y-4"></div>

                    <button type="button" id="addPecaBtn"
                        class="mt-4 px-4 py-2.5 text-sm font-medium text-primary bg-ateliah-50 border border-ateliah-200 rounded-xl hover:bg-ateliah-100">
                        <i class="fas fa-plus mr-2"></i>Adicionar peça
                    </button>
                </section>

                {{-- Passo 3: Serviços --}}
                <section class="wizard-step hidden" data-step="3">
                    <h3 class="text-lg font-semibold text-ateliah-900 mb-4">O que será feito?</h3>

                    <div id="servicos_step_container" class="space-y-5"></div>

                    <p class="mt-4 text-sm font-semibold text-ateliah-900">Total das peças: R$ <span class="valor_total_display">0,00</span></p>

                    <div class="mt-5">
                        <label for="observacoes" class="block text-sm font-medium text-gray-700">Observações gerais</label>
                        <textarea id="observacoes" name="observacoes" rows="3"
                            placeholder="Preferências do cliente, detalhes de retirada, etc."
                            class="mt-1 block w-full px-3 py-2.5 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">{{ old('observacoes') }}</textarea>
                    </div>
                </section>

                {{-- Passo 4: Entrega e pagamento --}}
                <section class="wizard-step hidden" data-step="4">
                    <h3 class="text-lg font-semibold text-ateliah-900 mb-4">Combinar entrega</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label for="data_entrega_prevista" class="block text-sm font-medium text-gray-700">Entrega prevista <span class="text-error">*</span></label>
                            <input type="date" name="data_entrega_prevista" id="data_entrega_prevista" required
                                value="{{ old('data_entrega_prevista') }}"
                                class="mt-1 block w-full h-11 px-3 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        </div>
                        <div>
                            <label for="data_prova" class="block text-sm font-medium text-gray-700">Data de prova (opcional)</label>
                            <input type="date" name="data_prova" id="data_prova"
                                value="{{ old('data_prova') }}"
                                class="mt-1 block w-full h-11 px-3 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Valor combinado</label>
                            <div class="mt-1 flex items-center h-11 px-3 border border-border rounded-xl text-sm bg-ateliah-50 font-semibold text-ateliah-900">
                                R$ <span class="valor_total_display ml-1">0,00</span>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Somado automaticamente das peças e serviços.</p>
                        </div>
                        <div>
                            <label for="sinal_adiantamento" class="block text-sm font-medium text-gray-700">Sinal / Adiantamento (R$)</label>
                            <input type="number" step="0.01" min="0" name="sinal_adiantamento" id="sinal_adiantamento" placeholder="0,00"
                                value="{{ old('sinal_adiantamento') }}"
                                class="mt-1 block w-full h-11 px-3 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="forma_pagamento" class="block text-sm font-medium text-gray-700">Forma de pagamento <span class="text-error">*</span></label>
                            <select id="forma_pagamento" name="forma_pagamento" required
                                class="mt-1 block w-full h-11 px-3 border border-border bg-white rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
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
                </section>

                {{-- Navegação --}}
                <div class="flex items-center justify-between mt-8 pt-6 border-t border-border">
                    <button type="button" id="wizard-voltar" class="hidden px-6 py-2.5 text-sm font-medium text-gray-700 bg-white border border-border rounded-xl hover:bg-gray-50">
                        <i class="fas fa-arrow-left mr-2"></i>Voltar
                    </button>
                    <div class="flex-1"></div>
                    <button type="button" id="wizard-proximo" class="px-6 py-2.5 text-sm font-medium text-white bg-primary rounded-xl shadow-sm hover:bg-primary-dark">
                        Próximo<i class="fas fa-arrow-right ml-2"></i>
                    </button>
                    <button type="submit" id="wizard-criar" class="hidden px-6 py-2.5 text-sm font-medium text-white bg-primary rounded-xl shadow-sm hover:bg-primary-dark">
                        <i class="fas fa-check mr-2"></i>Criar trabalho
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Template: identidade da peça (Passo 2) --}}
    <template id="peca-identidade-template">
        <div class="peca-identidade-bloco border border-border rounded-xl p-4" data-peca-index="__P__">
            <div class="flex justify-between items-center mb-3">
                <h4 class="text-sm font-semibold text-ateliah-900">Peça <span class="peca-numero">__NUM__</span></h4>
                <button type="button" class="removePecaBtn text-error hover:opacity-70 text-sm" title="Remover peça">
                    <i class="fas fa-times-circle fa-lg"></i>
                </button>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-2">Tipo de peça <span class="text-error">*</span></label>
                <div class="peca-tipo-tiles grid grid-cols-4 sm:grid-cols-6 lg:grid-cols-11 gap-2">
                    @foreach (['vestido' => 'Vestido', 'calca' => 'Calça', 'blusa' => 'Blusa', 'jaqueta' => 'Jaqueta', 'terno' => 'Terno', 'saia' => 'Saia', 'camisa' => 'Camisa', 'casaco' => 'Casaco', 'bermuda' => 'Bermuda', 'moletom' => 'Moletom', 'outro' => 'Outro'] as $valor => $label)
                        <label class="cursor-pointer">
                            <input type="radio" name="pecas[__P__][tipo_peca]" value="{{ $valor }}" class="peca-tipo sr-only peer" {{ $valor === 'vestido' ? 'checked' : '' }} required>
                            <div class="flex flex-col items-center gap-1 py-3 rounded-xl border-2 border-border text-gray-500 peer-checked:border-primary peer-checked:bg-ateliah-50 peer-checked:text-primary transition">
                                @if ($valor !== 'outro')
                                    <img src="{{ asset('img/pecas/'.$valor.'.png') }}" alt="" class="h-7 object-contain">
                                @else
                                    <i class="fas fa-ellipsis text-lg"></i>
                                @endif
                                <span class="text-[11px] font-medium">{{ $label }}</span>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>
            <div class="peca-outro-wrap hidden mt-3">
                <label class="block text-xs font-medium text-gray-700">Qual peça?</label>
                <input type="text" name="pecas[__P__][descricao_outro_peca]" placeholder="Ex: Saia"
                    class="mt-1 block w-full h-10 px-3 border border-border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
            </div>

            <div class="mt-3">
                <label class="block text-xs font-medium text-gray-700 mb-2">Fotos da peça</label>
                <div class="flex items-center gap-3">
                    <label class="cursor-pointer flex flex-col items-center justify-center gap-1 w-20 h-20 rounded-xl border-2 border-dashed border-ateliah-200 text-ateliah-500 hover:bg-ateliah-50 transition flex-shrink-0">
                        <i class="fas fa-camera"></i>
                        <span class="text-[10px] font-medium text-center leading-tight">Adicionar<br>até 4 fotos</span>
                        <input type="file" name="pecas[__P__][fotos][]" accept="image/*" multiple class="peca-fotos-input hidden">
                    </label>
                    <div class="peca-fotos-preview flex flex-wrap gap-2"></div>
                </div>
            </div>

            <div class="mt-3">
                <label class="block text-xs font-medium text-gray-700">Observações da peça</label>
                <textarea name="pecas[__P__][observacoes]" rows="2"
                    class="mt-1 block w-full px-3 py-2 border border-border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500"></textarea>
            </div>
        </div>
    </template>

    {{-- Template: serviços da peça (Passo 3) --}}
    <template id="peca-servicos-template">
        <div class="peca-servicos-bloco border border-border rounded-xl p-4" data-peca-index="__P__">
            <p class="text-sm font-semibold text-ateliah-900 mb-3">Peça <span class="peca-numero">__NUM__</span> — <span class="peca-servicos-tipo-label">Vestido</span></p>

            <div class="servicos-container space-y-2"></div>
            <button type="button" class="addServicoBtn mt-2 text-xs font-medium text-primary hover:underline">
                <i class="fas fa-plus mr-1"></i>Adicionar serviço
            </button>
            <p class="text-xs text-gray-500 mt-2">Subtotal da peça: R$ <span class="peca-subtotal font-semibold text-ateliah-900">0,00</span></p>
        </div>
    </template>

    {{-- Template: um serviço --}}
    <template id="servico-template">
        <div class="servico-linha grid grid-cols-1 sm:grid-cols-[2fr_1fr_2fr_auto] gap-2 items-center">
            <select name="pecas[__P__][servicos][__S__][tipo_servico_id]" class="servico-tipo h-10 px-3 border border-border bg-white rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                <option value="">Tipo de serviço...</option>
                @foreach ($tiposServico as $tipo)
                    <option value="{{ $tipo->id }}">{{ $tipo->nome }}</option>
                @endforeach
            </select>
            <input type="number" step="0.01" min="0" name="pecas[__P__][servicos][__S__][valor]" required placeholder="Valor (R$)"
                class="servico-valor h-10 px-3 border border-border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
            <input type="text" name="pecas[__P__][servicos][__S__][medidas]" placeholder="Medidas / detalhes"
                class="h-10 px-3 border border-border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
            <button type="button" class="removeServicoBtn text-error hover:opacity-70" title="Remover serviço">
                <i class="fas fa-trash-alt"></i>
            </button>
        </div>
    </template>
@endsection

@section('js')
    @vite(['resources/js/pages/trabalho-cadastrar.js'])
@endsection
