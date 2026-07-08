@extends('layout.app')

@section('title', 'Novo Trabalho - Ateliah')
@section('page-title', 'Novo Trabalho')
@section('page-subtitle', 'Cliente → peças → serviços → entrega e pagamento.')

@section('content')

    @if (session()->has('error'))
        <div class="bg-error/10 border border-error text-error px-4 py-3 rounded-xl relative mb-4" role="alert">
            {{ session('error') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="bg-error/10 border border-error text-error px-4 py-3 rounded-xl relative mb-4" role="alert">
            <strong class="font-bold block mb-1">Ops! Algo deu errado.</strong>
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('trabalhos.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf

        {{-- 1. Cliente --}}
        <fieldset class="bg-white border border-border rounded-2xl shadow-soft p-6">
            <legend class="text-base font-semibold text-ateliah-900 px-1"><i class="fas fa-user-tag mr-2 text-ateliah-500"></i>1. Cliente</legend>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                <div>
                    <label for="client_id" class="block text-sm font-medium text-gray-700">Cliente <span class="text-error">*</span></label>
                    <select id="client_id" name="client_id" required
                        class="mt-1 block w-full h-11 px-3 border border-border bg-white rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        <option value="">Selecione um cliente...</option>
                        @foreach ($clientes as $client)
                            <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                {{ $client->name }} ({{ $client->cpf ?? 'CPF não informado' }})
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-gray-500">Não encontrou o cliente? <a
                            href="{{ route('clientes.cadastrar_clientes') }}"
                            class="text-primary hover:underline font-medium">Cadastre um novo aqui</a>.</p>
                </div>
                <div>
                    <label for="data_entrega_prevista" class="block text-sm font-medium text-gray-700">Data de entrega prevista <span class="text-error">*</span></label>
                    <input type="date" name="data_entrega_prevista" id="data_entrega_prevista" required
                        value="{{ old('data_entrega_prevista') }}"
                        class="mt-1 block w-full h-11 px-3 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                    <input type="hidden" name="data_abertura" value="{{ date('Y-m-d') }}">
                </div>
                <div>
                    <label for="data_prova" class="block text-sm font-medium text-gray-700">Data de prova (opcional)</label>
                    <input type="date" name="data_prova" id="data_prova"
                        value="{{ old('data_prova') }}"
                        class="mt-1 block w-full h-11 px-3 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                </div>
            </div>
        </fieldset>

        {{-- 2. Peças --}}
        <fieldset class="bg-white border border-border rounded-2xl shadow-soft p-6">
            <legend class="text-base font-semibold text-ateliah-900 px-1"><i class="fas fa-shirt mr-2 text-ateliah-500"></i>2. Peças</legend>

            <div id="pecas_container" class="space-y-4 mt-4"></div>

            <button type="button" id="addPecaBtn"
                class="mt-4 px-4 py-2.5 text-sm font-medium text-primary bg-ateliah-50 border border-ateliah-200 rounded-xl hover:bg-ateliah-100">
                <i class="fas fa-plus mr-2"></i>Adicionar peça
            </button>

            <p class="mt-3 text-sm font-semibold text-ateliah-900">Total das peças: R$ <span id="valor_total_display">0,00</span></p>
        </fieldset>

        {{-- 3. Entrega e pagamento --}}
        <fieldset class="bg-white border border-border rounded-2xl shadow-soft p-6">
            <legend class="text-base font-semibold text-ateliah-900 px-1"><i class="fas fa-hand-holding-dollar mr-2 text-ateliah-500"></i>3. Entrega e pagamento</legend>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mt-4">
                <div>
                    <label for="sinal_adiantamento" class="block text-sm font-medium text-gray-700">Sinal / Adiantamento (R$)</label>
                    <input type="number" step="0.01" min="0" name="sinal_adiantamento" id="sinal_adiantamento" placeholder="0,00"
                        value="{{ old('sinal_adiantamento') }}"
                        class="mt-1 block w-full h-11 px-3 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                </div>
                <div>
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
                <div class="sm:col-span-2">
                    <label for="observacoes" class="block text-sm font-medium text-gray-700">Observações gerais</label>
                    <textarea id="observacoes" name="observacoes" rows="3"
                        placeholder="Preferências do cliente, detalhes de retirada, etc."
                        class="mt-1 block w-full px-3 py-2.5 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">{{ old('observacoes') }}</textarea>
                </div>
            </div>
        </fieldset>

        <div class="flex items-center justify-end gap-4 pt-2">
            <a href="{{ route('trabalhos.index') }}"
                class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-white border border-border rounded-xl hover:bg-gray-50">
                Cancelar
            </a>
            <button type="submit"
                class="px-6 py-2.5 text-sm font-medium text-white bg-primary rounded-xl shadow-sm hover:bg-primary-dark">
                <i class="fas fa-save mr-2"></i>Salvar Trabalho
            </button>
        </div>
    </form>

    {{-- Template de uma peça --}}
    <template id="peca-template">
        <div class="peca-bloco border border-border rounded-xl p-4" data-peca-index="__P__">
            <div class="flex justify-between items-center mb-3">
                <h4 class="text-sm font-semibold text-ateliah-900">Peça <span class="peca-numero">__NUM__</span></h4>
                <button type="button" class="removePecaBtn text-error hover:opacity-70 text-sm" title="Remover peça">
                    <i class="fas fa-times-circle fa-lg"></i>
                </button>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-2">Tipo de peça <span class="text-error">*</span></label>
                <div class="peca-tipo-tiles grid grid-cols-5 gap-2">
                    @foreach (['vestido' => ['fa-person-dress', 'Vestido'], 'calca' => ['fa-socks', 'Calça'], 'blusa' => ['fa-shirt', 'Blusa'], 'jaqueta' => ['fa-vest', 'Jaqueta'], 'outro' => ['fa-ellipsis', 'Outro']] as $valor => [$icone, $label])
                        <label class="cursor-pointer">
                            <input type="radio" name="pecas[__P__][tipo_peca]" value="{{ $valor }}" class="peca-tipo sr-only peer" {{ $valor === 'vestido' ? 'checked' : '' }} required>
                            <div class="flex flex-col items-center gap-1 py-3 rounded-xl border-2 border-border text-gray-500 peer-checked:border-primary peer-checked:bg-ateliah-50 peer-checked:text-primary transition">
                                <i class="fas {{ $icone }}"></i>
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

            <div class="mt-4 pt-3 border-t border-border">
                <p class="text-xs font-semibold text-gray-700 mb-2">Serviços nesta peça</p>
                <div class="servicos-container space-y-2"></div>
                <button type="button" class="addServicoBtn mt-2 text-xs font-medium text-primary hover:underline">
                    <i class="fas fa-plus mr-1"></i>Adicionar serviço
                </button>
                <p class="text-xs text-gray-500 mt-2">Subtotal da peça: R$ <span class="peca-subtotal font-semibold text-ateliah-900">0,00</span></p>
            </div>
        </div>
    </template>

    {{-- Template de um serviço --}}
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
