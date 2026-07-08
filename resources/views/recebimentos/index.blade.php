@extends('layout.app')

@section('title', 'Recebimentos - Ateliah')
@section('page-title', 'Recebimentos')

@php
    $mesesLabels = ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'];
@endphp
@section('page-subtitle', $mesesLabels[$mesReferencia->month - 1] . ' de ' . $mesReferencia->format('Y'))

@php
    $formaPagamentoLabels = [
        'dinheiro' => 'Dinheiro',
        'cartao_debito' => 'Cartão de Débito',
        'cartao_credito' => 'Cartão de Crédito',
        'pix' => 'PIX',
        'transferencia' => 'Transferência Bancária',
        'nao_aplicavel' => 'Não Aplicável',
    ];
@endphp

@section('page-actions')
    <a href="{{ route('recebimentos.index', ['mes' => $offset - 1]) }}"
        class="w-11 h-11 flex items-center justify-center rounded-xl border border-border text-gray-500 hover:bg-gray-50" title="Mês anterior">
        <i class="fas fa-chevron-left"></i>
    </a>
    <a href="{{ route('recebimentos.index') }}"
        class="h-11 px-4 flex items-center rounded-xl border border-border text-sm text-gray-600 hover:bg-gray-50">
        Este mês
    </a>
    <a href="{{ route('recebimentos.index', ['mes' => $offset + 1]) }}"
        class="w-11 h-11 flex items-center justify-center rounded-xl border border-border text-gray-500 hover:bg-gray-50" title="Próximo mês">
        <i class="fas fa-chevron-right"></i>
    </a>
@endsection

@section('content')
    <div class="space-y-6">
        <section class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div class="bg-success/10 border border-success/20 rounded-2xl p-5">
                <p class="text-xs font-medium text-success uppercase tracking-wide">Recebido no mês</p>
                <p class="text-2xl font-bold text-ateliah-900 mt-1">R$ {{ number_format($recebidoNoMes, 2, ',', '.') }}</p>
            </div>
            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5">
                <p class="text-xs font-medium text-amber-700 uppercase tracking-wide">A receber</p>
                <p class="text-2xl font-bold text-ateliah-900 mt-1">R$ {{ number_format($aReceberNoMes, 2, ',', '.') }}</p>
            </div>
            <div class="bg-white border border-border rounded-2xl p-5">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Total do mês</p>
                <p class="text-2xl font-bold text-ateliah-900 mt-1">R$ {{ number_format($recebidoNoMes + $aReceberNoMes, 2, ',', '.') }}</p>
            </div>
        </section>

        <section class="bg-white border border-border rounded-2xl shadow-soft overflow-hidden">
            <div class="px-6 py-4 border-b border-border">
                <h3 class="text-sm font-semibold text-ateliah-900 uppercase tracking-wide">Últimos recebimentos</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500 border-b border-border">
                            <th class="py-2 px-6">Cliente</th>
                            <th class="py-2 px-4">Trabalho</th>
                            <th class="py-2 px-4">Data</th>
                            <th class="py-2 px-4">Forma</th>
                            <th class="py-2 px-4 text-right">Valor</th>
                            <th class="py-2 px-6 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ultimosRecebimentos as $recebimento)
                            <tr class="border-b border-border">
                                <td class="py-3 px-6">{{ $recebimento['trabalho']->client->name ?? 'Cliente não informado' }}</td>
                                <td class="py-3 px-4">
                                    <a href="{{ route('trabalhos.show', $recebimento['trabalho']->id) }}" class="text-primary hover:underline">
                                        #{{ $recebimento['trabalho']->numero_trabalho }}
                                    </a>
                                </td>
                                <td class="py-3 px-4">{{ $recebimento['data']->format('d/m/Y') }}</td>
                                <td class="py-3 px-4">{{ $formaPagamentoLabels[$recebimento['forma_pagamento']] ?? $recebimento['forma_pagamento'] ?? '---' }}</td>
                                <td class="py-3 px-4 text-right font-semibold">R$ {{ number_format($recebimento['valor'], 2, ',', '.') }}</td>
                                <td class="py-3 px-6 text-right">
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full {{ $recebimento['status'] === 'recebido' ? 'bg-success/10 text-success' : 'bg-amber-100 text-amber-700' }}">
                                        {{ $recebimento['status'] === 'recebido' ? 'Recebido' : 'Pendente' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-gray-400">Nenhum recebimento neste mês.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="bg-white border border-border rounded-2xl shadow-soft overflow-hidden">
            <div class="px-6 py-4 border-b border-border">
                <h3 class="text-sm font-semibold text-ateliah-900 uppercase tracking-wide">Trabalhos com saldo pendente (todos os meses)</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500 border-b border-border">
                            <th class="py-2 px-6">Cliente</th>
                            <th class="py-2 px-4">Trabalho</th>
                            <th class="py-2 px-4">Status</th>
                            <th class="py-2 px-6 text-right">Falta receber</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($trabalhosPendentes as $trabalho)
                            <tr class="border-b border-border">
                                <td class="py-3 px-6">{{ $trabalho->client->name ?? 'Cliente não informado' }}</td>
                                <td class="py-3 px-4">
                                    <a href="{{ route('trabalhos.show', $trabalho->id) }}" class="text-primary hover:underline">
                                        #{{ $trabalho->numero_trabalho }}
                                    </a>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-ateliah-100 text-ateliah-700">{{ $trabalho->status_label }}</span>
                                </td>
                                <td class="py-3 px-6 text-right font-semibold text-error">R$ {{ number_format($trabalho->valor_restante, 2, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-gray-400">Nenhum trabalho com saldo pendente. 🎉</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
