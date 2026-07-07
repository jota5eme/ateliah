@extends('layout.app')

@section('title', 'OS #' . $ordem->numero_os . ' - Ateliah')
@section('page-title', 'Ordens de Serviço')

@php
    $statusLabels = [
        'aberta' => 'Aberta',
        'em_andamento' => 'Em Andamento',
        'aguardando_material' => 'Aguardando Material',
        'aguardando_aprovacao' => 'Aguardando Aprovação',
        'pronta_retirada' => 'Pronta para Retirada',
        'finalizada' => 'Finalizada',
        'cancelada' => 'Cancelada',
    ];
    $formaPagamentoLabels = [
        'dinheiro' => 'Dinheiro',
        'cartao_debito' => 'Cartão de Débito',
        'cartao_credito' => 'Cartão de Crédito',
        'pix' => 'PIX',
        'transferencia' => 'Transferência Bancária',
        'nao_aplicavel' => 'Não Aplicável',
    ];
@endphp

@section('content')

    @if (session()->has('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Sucesso!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Erro!</strong>
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <div class="bg-white shadow-xl rounded-lg">
        <div class="px-6 py-4 bg-indigo-600 rounded-t-lg flex justify-between items-center">
            <h3 class="text-xl font-semibold text-white">
                <i class="fas fa-clipboard-list mr-2"></i>Ordem de Serviço #{{ $ordem->numero_os }}
            </h3>
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white text-indigo-700">
                {{ $statusLabels[$ordem->status] ?? $ordem->status }}
            </span>
        </div>

        <div class="p-6 space-y-8">
            <!-- Dados Gerais -->
            <fieldset class="border border-gray-300 p-4 rounded-md shadow-sm">
                <legend class="text-lg font-semibold text-indigo-700 px-2"><i class="fas fa-info-circle mr-2"></i>Dados
                    Gerais</legend>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-4 text-sm">
                    <div>
                        <p class="text-gray-500">Data de Abertura</p>
                        <p class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($ordem->data_abertura)->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Data de Entrega Prevista</p>
                        <p class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($ordem->data_entrega_prevista)->format('d/m/Y') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Data de Finalização</p>
                        <p class="font-medium text-gray-800">
                            {{ $ordem->data_finalizacao ? \Carbon\Carbon::parse($ordem->data_finalizacao)->format('d/m/Y H:i') : '---' }}
                        </p>
                    </div>
                </div>
            </fieldset>

            <!-- Cliente e Responsável -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <fieldset class="border border-gray-300 p-4 rounded-md shadow-sm">
                    <legend class="text-lg font-semibold text-indigo-700 px-2"><i class="fas fa-user-tag mr-2"></i>Cliente</legend>
                    <div class="mt-4 text-sm space-y-1">
                        <p class="font-medium text-gray-800">{{ $ordem->client->name ?? 'Cliente não encontrado' }}</p>
                        <p class="text-gray-500">CPF: {{ $ordem->client->cpf ?? '---' }}</p>
                        <p class="text-gray-500">Telefone: {{ $ordem->client->telefone ?? '---' }}</p>
                        <p class="text-gray-500">Email: {{ $ordem->client->email ?? '---' }}</p>
                    </div>
                </fieldset>

                <fieldset class="border border-gray-300 p-4 rounded-md shadow-sm">
                    <legend class="text-lg font-semibold text-indigo-700 px-2"><i class="fas fa-user-cog mr-2"></i>Responsável</legend>
                    <div class="mt-4 text-sm space-y-1">
                        <p class="font-medium text-gray-800">{{ $ordem->funcionario->name ?? 'Não atribuído' }}</p>
                        <p class="text-gray-500">{{ $ordem->funcionario->cargo ?? '---' }}</p>
                    </div>
                </fieldset>
            </div>

            <!-- Itens do Serviço -->
            <fieldset class="border border-gray-300 p-4 rounded-md shadow-sm">
                <legend class="text-lg font-semibold text-indigo-700 px-2"><i class="fas fa-box-open mr-2"></i>Itens do
                    Serviço</legend>
                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-left text-gray-500 border-b border-gray-200">
                                <th class="py-2 pr-4">Descrição</th>
                                <th class="py-2 pr-4">Tipo</th>
                                <th class="py-2 pr-4">Medidas</th>
                                <th class="py-2 pr-4 text-right">Qtd.</th>
                                <th class="py-2 pr-4 text-right">Valor Unit.</th>
                                <th class="py-2 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($ordem->itenservicos as $item)
                                <tr class="border-b border-gray-100">
                                    <td class="py-2 pr-4">{{ $item->descricao }}</td>
                                    <td class="py-2 pr-4">{{ ucfirst($item->tipo_servico) }}</td>
                                    <td class="py-2 pr-4">{{ $item->medidas ?? '---' }}</td>
                                    <td class="py-2 pr-4 text-right">{{ $item->quantidade }}</td>
                                    <td class="py-2 pr-4 text-right">R$ {{ number_format($item->valor_unitario, 2, ',', '.') }}</td>
                                    <td class="py-2 text-right font-medium">
                                        R$ {{ number_format($item->quantidade * $item->valor_unitario, 2, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-4 text-center text-gray-500">Nenhum item cadastrado.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </fieldset>

            <!-- Pagamento -->
            <fieldset class="border border-gray-300 p-4 rounded-md shadow-sm">
                <legend class="text-lg font-semibold text-indigo-700 px-2"><i class="fas fa-dollar-sign mr-2"></i>Pagamento</legend>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mt-4 text-sm">
                    <div>
                        <p class="text-gray-500">Valor Total</p>
                        <p class="font-bold text-gray-800">R$ {{ number_format($ordem->valor_total, 2, ',', '.') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Sinal / Adiantamento</p>
                        <p class="font-medium text-gray-800">R$ {{ number_format($ordem->sinal_adiantamento ?? 0, 2, ',', '.') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Valor Restante</p>
                        <p class="font-bold text-gray-800">R$ {{ number_format($ordem->valor_restante, 2, ',', '.') }}</p>
                    </div>
                    <div class="sm:col-span-3">
                        <p class="text-gray-500">Forma de Pagamento</p>
                        <p class="font-medium text-gray-800">
                            {{ $formaPagamentoLabels[$ordem->forma_pagamento] ?? 'Não informado' }}
                        </p>
                    </div>
                </div>
            </fieldset>

            @if ($ordem->observacoes)
                <fieldset class="border border-gray-300 p-4 rounded-md shadow-sm">
                    <legend class="text-lg font-semibold text-indigo-700 px-2"><i class="far fa-comment-dots mr-2"></i>Observações</legend>
                    <p class="mt-4 text-sm text-gray-800 whitespace-pre-line">{{ $ordem->observacoes }}</p>
                </fieldset>
            @endif

            <!-- Ações -->
            <div class="flex items-center justify-end space-x-4 border-t border-gray-200 pt-6">
                <a href="{{ route('ordens_servicos.index') }}"
                    class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50">
                    Voltar
                </a>
                @if (!in_array($ordem->status, ['finalizada', 'cancelada']))
                    <a href="{{ route('ordens_servicos.editar_ordem', $ordem->id) }}"
                        class="px-6 py-2.5 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700">
                        <i class="fas fa-edit mr-2"></i>Editar
                    </a>
                @endif
            </div>
        </div>
    </div>

@endsection
