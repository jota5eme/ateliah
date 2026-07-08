@extends('layout.app')

@section('title', 'Trabalho #' . $trabalho->numero_trabalho . ' - Ateliah')
@section('page-title', 'Trabalho #' . $trabalho->numero_trabalho)

@php
    $formaPagamentoLabels = [
        'dinheiro' => 'Dinheiro',
        'cartao_debito' => 'Cartão de Débito',
        'cartao_credito' => 'Cartão de Crédito',
        'pix' => 'PIX',
        'transferencia' => 'Transferência Bancária',
        'nao_aplicavel' => 'Não Aplicável',
    ];
    $etapas = [
        'recebido' => 'Recebido',
        'em_producao' => 'Em Produção',
        'pronto' => 'Pronto',
        'entregue' => 'Entregue',
    ];
    $etapaAtualIndex = array_search($trabalho->status, array_keys($etapas));
    $valorPago = $trabalho->pagamentos->sum('valor') + ($trabalho->sinal_adiantamento ?? 0);
@endphp

@section('content')

    @if (session()->has('success'))
        <div class="bg-success/10 border border-success text-success px-4 py-3 rounded-xl relative mb-4" role="alert">
            {{ session('success') }}
        </div>
    @endif
    @if (session()->has('error'))
        <div class="bg-error/10 border border-error text-error px-4 py-3 rounded-xl relative mb-4" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <div class="space-y-6">
        {{-- Cabeçalho: cliente + linha do tempo --}}
        <div class="bg-white border border-border rounded-2xl shadow-soft p-6">
            <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
                <div>
                    <p class="text-lg font-semibold text-ateliah-900">{{ $trabalho->client->name ?? 'Cliente não encontrado' }}</p>
                    <p class="text-sm text-gray-500">{{ $trabalho->client->telefone ?? '---' }} · {{ $trabalho->client->email ?? '---' }}</p>
                </div>
                @if ($trabalho->status === 'cancelada')
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-error/10 text-error">Cancelada</span>
                @else
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-ateliah-100 text-ateliah-700">{{ $trabalho->status_label }}</span>
                @endif
            </div>

            @if ($trabalho->status !== 'cancelada')
                <div class="flex items-center">
                    @foreach ($etapas as $key => $label)
                        <div class="flex items-center {{ !$loop->last ? 'flex-1' : '' }}">
                            <div class="flex flex-col items-center">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-semibold
                                    {{ $loop->index <= $etapaAtualIndex ? 'bg-primary text-white' : 'bg-gray-100 text-gray-400' }}">
                                    <i class="fas fa-check"></i>
                                </div>
                                <span class="text-xs mt-1 {{ $loop->index <= $etapaAtualIndex ? 'text-ateliah-900 font-medium' : 'text-gray-400' }}">{{ $label }}</span>
                            </div>
                            @if (!$loop->last)
                                <div class="flex-1 h-0.5 mx-2 {{ $loop->index < $etapaAtualIndex ? 'bg-primary' : 'bg-gray-200' }}"></div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6 text-sm">
                <div>
                    <p class="text-gray-500">Recebido em</p>
                    <p class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($trabalho->data_abertura)->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Entrega prevista</p>
                    <p class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($trabalho->data_entrega_prevista)->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Produção iniciada</p>
                    <p class="font-medium text-gray-800">{{ $trabalho->data_producao_iniciada ? \Carbon\Carbon::parse($trabalho->data_producao_iniciada)->format('d/m/Y') : '---' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Entregue em</p>
                    <p class="font-medium text-gray-800">{{ $trabalho->data_finalizacao ? \Carbon\Carbon::parse($trabalho->data_finalizacao)->format('d/m/Y') : '---' }}</p>
                </div>
            </div>
        </div>

        {{-- Peças --}}
        <div>
            <h3 class="text-sm font-semibold text-ateliah-900 uppercase tracking-wide mb-3">Peças</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($trabalho->pecas as $peca)
                    <div class="bg-white border border-border rounded-2xl shadow-soft p-5">
                        <div class="flex items-start justify-between mb-3">
                            <p class="font-semibold text-ateliah-900"><i class="fas fa-shirt mr-2 text-ateliah-400"></i>{{ $peca->tipo_peca_label }}</p>
                            <p class="text-sm font-semibold text-ateliah-900">R$ {{ number_format($peca->subtotal, 2, ',', '.') }}</p>
                        </div>

                        @if ($peca->fotos->isNotEmpty())
                            <div class="flex flex-wrap gap-2 mb-3">
                                @foreach ($peca->fotos as $foto)
                                    <img src="{{ asset('storage/'.$foto->path) }}" class="w-16 h-16 object-cover rounded-lg border border-border">
                                @endforeach
                            </div>
                        @elseif ($peca->ilustracao)
                            <div class="flex justify-center mb-3">
                                <img src="{{ $peca->ilustracao }}" alt="{{ $peca->tipo_peca_label }}" class="h-28 object-contain">
                            </div>
                        @endif

                        <ul class="text-sm text-gray-600 space-y-1 mb-2">
                            @foreach ($peca->servicos as $servico)
                                <li class="flex justify-between">
                                    <span><i class="fas fa-check text-success mr-1.5 text-xs"></i>{{ $servico->tipoServico->nome ?? 'Serviço' }}</span>
                                    <span>R$ {{ number_format($servico->valor, 2, ',', '.') }}</span>
                                </li>
                            @endforeach
                        </ul>

                        @if ($peca->observacoes)
                            <p class="text-xs text-gray-500 mt-2 pt-2 border-t border-border">{{ $peca->observacoes }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Pagamento --}}
        <div class="bg-white border border-border rounded-2xl shadow-soft p-6">
            <h3 class="text-sm font-semibold text-ateliah-900 uppercase tracking-wide mb-4">Pagamento</h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 text-sm mb-6">
                <div>
                    <p class="text-gray-500">Total</p>
                    <p class="font-bold text-lg text-ateliah-900">R$ {{ number_format($trabalho->valor_total, 2, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Pago</p>
                    <p class="font-bold text-lg text-success">R$ {{ number_format($valorPago, 2, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Falta</p>
                    <p class="font-bold text-lg {{ $trabalho->valor_restante > 0 ? 'text-error' : 'text-success' }}">R$ {{ number_format($trabalho->valor_restante, 2, ',', '.') }}</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500 border-b border-border">
                            <th class="py-2 pr-4">Data</th>
                            <th class="py-2 pr-4">Forma</th>
                            <th class="py-2 pr-4 text-right">Valor</th>
                            <th class="py-2"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($trabalho->sinal_adiantamento > 0)
                            <tr class="border-b border-border">
                                <td class="py-2 pr-4">{{ \Carbon\Carbon::parse($trabalho->data_abertura)->format('d/m/Y') }}</td>
                                <td class="py-2 pr-4">Sinal ({{ $formaPagamentoLabels[$trabalho->forma_pagamento] ?? $trabalho->forma_pagamento }})</td>
                                <td class="py-2 pr-4 text-right">R$ {{ number_format($trabalho->sinal_adiantamento, 2, ',', '.') }}</td>
                                <td class="py-2"></td>
                            </tr>
                        @endif
                        @forelse ($trabalho->pagamentos as $pagamento)
                            <tr class="border-b border-border">
                                <td class="py-2 pr-4">{{ \Carbon\Carbon::parse($pagamento->data_pagamento)->format('d/m/Y') }}</td>
                                <td class="py-2 pr-4">{{ $formaPagamentoLabels[$pagamento->forma_pagamento] ?? $pagamento->forma_pagamento }}</td>
                                <td class="py-2 pr-4 text-right">R$ {{ number_format($pagamento->valor, 2, ',', '.') }}</td>
                                <td class="py-2 text-right">
                                    <form method="POST" action="{{ route('trabalhos.pagamentos.destroy', [$trabalho->id, $pagamento->id]) }}"
                                        data-confirm="Remover este pagamento?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-error hover:opacity-70" title="Remover pagamento">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            @if ($trabalho->sinal_adiantamento <= 0)
                                <tr>
                                    <td colspan="4" class="py-4 text-center text-gray-500">Nenhum pagamento registrado.</td>
                                </tr>
                            @endif
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($trabalho->status !== 'cancelada' && $trabalho->valor_restante > 0)
                <form method="POST" action="{{ route('trabalhos.pagamentos.store', $trabalho->id) }}"
                    class="mt-6 grid grid-cols-1 sm:grid-cols-4 gap-4 items-end border-t border-border pt-4">
                    @csrf
                    <div>
                        <label for="valor" class="block text-sm font-medium text-gray-700">Valor (R$)</label>
                        <input type="number" step="0.01" min="0.01" max="{{ $trabalho->valor_restante }}"
                            name="valor" id="valor" required placeholder="0,00"
                            class="mt-1 block w-full h-11 px-3 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                    </div>
                    <div>
                        <label for="forma_pagamento" class="block text-sm font-medium text-gray-700">Forma</label>
                        <select id="forma_pagamento" name="forma_pagamento" required
                            class="mt-1 block w-full h-11 px-3 border border-border bg-white rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                            <option value="dinheiro">Dinheiro</option>
                            <option value="cartao_debito">Cartão de Débito</option>
                            <option value="cartao_credito">Cartão de Crédito</option>
                            <option value="pix">PIX</option>
                            <option value="transferencia">Transferência Bancária</option>
                        </select>
                    </div>
                    <div>
                        <label for="data_pagamento" class="block text-sm font-medium text-gray-700">Data</label>
                        <input type="date" name="data_pagamento" id="data_pagamento" value="{{ date('Y-m-d') }}"
                            class="mt-1 block w-full h-11 px-3 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                    </div>
                    <button type="submit"
                        class="h-11 px-4 text-sm font-medium text-white bg-primary rounded-xl hover:bg-primary-dark">
                        <i class="fas fa-plus mr-2"></i>Registrar
                    </button>
                </form>
            @endif
        </div>

        @if ($trabalho->observacoes)
            <div class="bg-white border border-border rounded-2xl shadow-soft p-6">
                <h3 class="text-sm font-semibold text-ateliah-900 uppercase tracking-wide mb-2">Observações</h3>
                <p class="text-sm text-gray-700 whitespace-pre-line">{{ $trabalho->observacoes }}</p>
            </div>
        @endif

        <div class="flex items-center justify-end gap-4">
            <a href="{{ route('trabalhos.index') }}"
                class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-white border border-border rounded-xl hover:bg-gray-50">
                Voltar
            </a>
            <a href="{{ route('trabalhos.pdf', $trabalho->id) }}" target="_blank"
                class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-white border border-border rounded-xl hover:bg-gray-50">
                <i class="fas fa-file-pdf mr-2"></i>Imprimir / PDF
            </a>
            @if (in_array($trabalho->status, ['entregue', 'cancelada']) && Auth::user()->nivel_acesso === 'administrador')
                <form method="POST" action="{{ route('trabalhos.reabrir', $trabalho->id) }}"
                    data-confirm="Reabrir este Trabalho? Ele volta para {{ $trabalho->status === 'entregue' ? '&quot;Pronto&quot;' : '&quot;Recebido&quot;' }}.">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                        class="px-6 py-2.5 text-sm font-medium text-white bg-amber-600 rounded-xl shadow-sm hover:bg-amber-700">
                        <i class="fas fa-rotate-left mr-2"></i>Reabrir
                    </button>
                </form>
            @endif
            @if (!in_array($trabalho->status, ['entregue', 'cancelada']))
                <a href="{{ route('trabalhos.editar_trabalho', $trabalho->id) }}"
                    class="px-6 py-2.5 text-sm font-medium text-white bg-primary rounded-xl shadow-sm hover:bg-primary-dark">
                    <i class="fas fa-edit mr-2"></i>Editar
                </a>
            @endif
        </div>
    </div>

@endsection
