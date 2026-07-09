@extends('layout.app')

@section('title', 'Recebimentos - Ateliah')
@section('page-title', 'Recebimentos')
@section('page-subtitle', 'Acompanhe entradas, formas de pagamento e pendências')

@php
    $formaPagamentoLabels = [
        'dinheiro' => 'Dinheiro',
        'cartao_debito' => 'Cartão de Débito',
        'cartao_credito' => 'Cartão de Crédito',
        'pix' => 'PIX',
        'transferencia' => 'Transferência Bancária',
        'nao_aplicavel' => 'Não Aplicável',
    ];
    $formaPagamentoIcones = [
        'dinheiro' => 'fa-money-bill-wave',
        'cartao_debito' => 'fa-credit-card',
        'cartao_credito' => 'fa-credit-card',
        'pix' => 'fa-bolt',
        'transferencia' => 'fa-building-columns',
    ];
    $corFormaPagamento = [
        'pix' => '#2a78d6',
        'dinheiro' => '#1baf7a',
        'cartao_debito' => '#eda100',
        'cartao_credito' => '#4a3aa7',
        'transferencia' => '#eb6834',
    ];
    $statusLabels = ['recebido' => 'Recebido', 'a_receber' => 'À receber', 'atrasado' => 'Atrasado'];
    $statusCores = [
        'recebido' => 'bg-success/10 text-success',
        'a_receber' => 'bg-sky-100 text-sky-700',
        'atrasado' => 'bg-error/10 text-error',
    ];
@endphp

@section('content')
    <div class="space-y-6">

        {{-- 4 cards de estatística --}}
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="bg-white border border-border rounded-2xl p-5 flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-success/10 text-success flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Total recebido</p>
                    <p class="text-xl font-bold text-success">R$ {{ number_format($recebidoNoMes, 2, ',', '.') }}</p>
                    <p class="text-[11px] text-gray-400">Este mês</p>
                </div>
            </div>
            <div class="bg-white border border-border rounded-2xl p-5 flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-sky-100 text-sky-600 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-credit-card"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500">À receber</p>
                    <p class="text-xl font-bold text-sky-700">R$ {{ number_format($aReceberNoMes, 2, ',', '.') }}</p>
                    <p class="text-[11px] text-gray-400">Este mês</p>
                </div>
            </div>
            <div class="bg-white border border-border rounded-2xl p-5 flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-ateliah-100 text-primary flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Recebido hoje</p>
                    <p class="text-xl font-bold text-primary">R$ {{ number_format($recebidoHoje, 2, ',', '.') }}</p>
                    <p class="text-[11px] text-gray-400">Hoje, {{ now()->format('d/m') }}</p>
                </div>
            </div>
            <div class="bg-white border border-border rounded-2xl p-5 flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-chart-column"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Média mensal</p>
                    <p class="text-xl font-bold text-orange-600">R$ {{ number_format($mediaMensal, 2, ',', '.') }}</p>
                    <p class="text-[11px] text-gray-400">Últimos 3 meses</p>
                </div>
            </div>
        </section>

        {{-- Gráfico de barras (6 meses) + rosca (forma de pagamento) --}}
        <section class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <div class="lg:col-span-2 bg-white border border-border rounded-2xl p-5">
                <h3 class="text-sm font-semibold text-ateliah-900 mb-4">Recebimentos dos últimos 6 meses</h3>
                @php
                    $mesesAbrev = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
                    $maxValorMes = max($historicoMensal->max(fn ($m) => $m['recebido'] + $m['aReceber']), 1);
                    $maxEixo = ceil($maxValorMes / 1000) * 1000;
                    $svgW = 640;
                    $svgH = 230;
                    $margemEsq = 46;
                    $margemBaixo = 26;
                    $margemTopo = 26;
                    $plotH = $svgH - $margemBaixo - $margemTopo;
                    $plotW = $svgW - $margemEsq - 10;
                    $n = $historicoMensal->count();
                    $slot = $plotW / max($n, 1);
                    $barW = 22;
                    $formatCompacto = function ($valor) {
                        if ($valor >= 1000) {
                            return rtrim(rtrim(number_format($valor / 1000, 1, ',', '.'), '0'), ',') . 'k';
                        }
                        return number_format($valor, 0, ',', '.');
                    };
                @endphp
                <div class="overflow-x-auto">
                    <svg viewBox="0 0 {{ $svgW }} {{ $svgH }}" class="w-full" style="min-width: 480px;" role="img" aria-label="Recebimentos dos últimos 6 meses">
                        {{-- Gridlines --}}
                        @foreach ([0, 0.25, 0.5, 0.75, 1] as $fracao)
                            @php $y = $margemTopo + $plotH - ($fracao * $plotH); @endphp
                            <line x1="{{ $margemEsq }}" y1="{{ $y }}" x2="{{ $svgW - 10 }}" y2="{{ $y }}" stroke="#e1e0d9" stroke-width="1" />
                            <text x="{{ $margemEsq - 8 }}" y="{{ $y + 3 }}" text-anchor="end" font-size="10" fill="#898781">{{ $formatCompacto($maxEixo * $fracao) }}</text>
                        @endforeach

                        {{-- Barras --}}
                        @foreach ($historicoMensal as $i => $m)
                            @php
                                $x = $margemEsq + $i * $slot + ($slot - $barW) / 2;
                                $alturaRecebido = ($m['recebido'] / $maxEixo) * $plotH;
                                $alturaAReceber = ($m['aReceber'] / $maxEixo) * $plotH;
                                $yBase = $margemTopo + $plotH;
                                $yRecebidoTopo = $yBase - $alturaRecebido;
                                $yAReceberTopo = $yRecebidoTopo - $alturaAReceber - ($alturaAReceber > 0 ? 2 : 0);
                                $total = $m['recebido'] + $m['aReceber'];
                            @endphp
                            @if ($alturaRecebido > 0)
                                <rect x="{{ $x }}" y="{{ $yRecebidoTopo }}" width="{{ $barW }}" height="{{ $alturaRecebido }}" rx="4" fill="#6BAE75" />
                            @endif
                            @if ($alturaAReceber > 0)
                                <rect x="{{ $x }}" y="{{ $yAReceberTopo }}" width="{{ $barW }}" height="{{ $alturaAReceber }}" rx="4" fill="#5aa0d6" />
                            @endif
                            @if ($total > 0)
                                <text x="{{ $x + $barW / 2 }}" y="{{ min($yRecebidoTopo, $yAReceberTopo) - 6 }}" text-anchor="middle" font-size="10" font-weight="600" fill="#52514e">R$ {{ $formatCompacto($total) }}</text>
                            @endif
                            <text x="{{ $x + $barW / 2 }}" y="{{ $svgH - 6 }}" text-anchor="middle" font-size="10" fill="#898781">{{ $mesesAbrev[$m['mes']->month - 1] }}</text>
                        @endforeach
                    </svg>
                </div>
                <div class="flex items-center gap-4 mt-2 text-xs text-gray-500">
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full" style="background:#6BAE75"></span> Recebido</span>
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full" style="background:#5aa0d6"></span> À receber</span>
                </div>
            </div>

            <div class="bg-white border border-border rounded-2xl p-5">
                <h3 class="text-sm font-semibold text-ateliah-900 mb-4">Por forma de pagamento (este mês)</h3>
                @php
                    $totalFormas = $porFormaPagamento->sum();
                    $raio = 60;
                    $circunferencia = 2 * M_PI * $raio;
                    $acumulado = 0;
                @endphp
                @if ($totalFormas > 0)
                    <div class="flex items-center justify-center">
                        <svg viewBox="0 0 160 160" width="150" height="150" role="img" aria-label="Distribuição por forma de pagamento">
                            <g transform="rotate(-90 80 80)">
                                @foreach ($porFormaPagamento as $forma => $valor)
                                    @php
                                        $pct = $valor / $totalFormas;
                                        $tamanhoArco = $pct * $circunferencia;
                                        $cor = $corFormaPagamento[$forma] ?? '#898781';
                                        $offset = -$acumulado;
                                        $acumulado += $tamanhoArco;
                                    @endphp
                                    <circle cx="80" cy="80" r="{{ $raio }}" fill="none" stroke="{{ $cor }}" stroke-width="24"
                                        stroke-dasharray="{{ $tamanhoArco }} {{ $circunferencia }}" stroke-dashoffset="{{ $offset }}" />
                                @endforeach
                            </g>
                            <text x="80" y="76" text-anchor="middle" font-size="18" font-weight="700" fill="#0b0b0b">{{ round(($porFormaPagamento->first() ?? 0) / $totalFormas * 100) }}%</text>
                            <text x="80" y="92" text-anchor="middle" font-size="9" fill="#898781">{{ $formaPagamentoLabels[$porFormaPagamento->keys()->first()] ?? '' }}</text>
                        </svg>
                    </div>
                    <ul class="mt-4 space-y-2">
                        @foreach ($porFormaPagamento as $forma => $valor)
                            <li class="flex items-center justify-between text-xs">
                                <span class="flex items-center gap-2 text-gray-700">
                                    <span class="w-2.5 h-2.5 rounded-full flex-shrink-0" style="background: {{ $corFormaPagamento[$forma] ?? '#898781' }}"></span>
                                    {{ $formaPagamentoLabels[$forma] ?? ucfirst($forma) }}
                                </span>
                                <span class="font-semibold text-ateliah-900">R$ {{ number_format($valor, 2, ',', '.') }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <p class="mt-3 pt-3 border-t border-border text-sm font-semibold text-ateliah-900">Total: R$ {{ number_format($totalFormas, 2, ',', '.') }}</p>
                @else
                    <p class="text-sm text-gray-400 text-center py-10">Nenhum recebimento este mês ainda.</p>
                @endif
            </div>
        </section>

        {{-- Últimos recebimentos --}}
        <section class="bg-white border border-border rounded-2xl shadow-soft overflow-hidden">
            <div class="px-6 py-4 flex flex-wrap items-center justify-between gap-3">
                <h3 class="text-base font-semibold text-ateliah-900">Últimos recebimentos</h3>
                <button type="button" onclick="document.getElementById('modal-registrar-recebimento').classList.remove('hidden')"
                    class="h-10 px-4 flex items-center gap-2 rounded-xl bg-primary text-white text-sm font-medium shadow-sm hover:bg-primary-dark">
                    <i class="fas fa-plus"></i> Registrar recebimento
                </button>
            </div>

            <div class="px-6 flex items-center gap-2 border-b border-border pb-3">
                @foreach (['todos' => 'Todos'] + $statusLabels as $valor => $label)
                    <a href="{{ route('recebimentos.index', ['status' => $valor]) }}"
                        class="px-3 py-1.5 rounded-lg text-xs font-medium {{ $filtroStatus === $valor ? 'bg-primary text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500 border-b border-border">
                            <th class="py-2 px-6">Data</th>
                            <th class="py-2 px-4">Cliente</th>
                            <th class="py-2 px-4">Trabalho</th>
                            <th class="py-2 px-4 text-right">Valor</th>
                            <th class="py-2 px-4">Forma de pagamento</th>
                            <th class="py-2 px-6 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ultimosRecebimentos as $recebimento)
                            <tr class="border-b border-border">
                                <td class="py-3 px-6">{{ $recebimento['data']->format('d/m/Y') }}</td>
                                <td class="py-3 px-4">
                                    <span class="flex items-center gap-2">
                                        <span class="w-6 h-6 rounded-full bg-ateliah-100 text-primary flex items-center justify-center text-[10px] font-semibold flex-shrink-0">
                                            {{ strtoupper(substr($recebimento['trabalho']->client->name ?? '?', 0, 1)) }}
                                        </span>
                                        {{ $recebimento['trabalho']->client->name ?? 'Cliente não informado' }}
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    <a href="{{ route('trabalhos.show', $recebimento['trabalho']->id) }}" class="text-primary hover:underline">
                                        #{{ $recebimento['trabalho']->numero_trabalho }}
                                    </a>
                                </td>
                                <td class="py-3 px-4 text-right font-semibold {{ $recebimento['status'] === 'recebido' ? 'text-success' : ($recebimento['status'] === 'atrasado' ? 'text-error' : 'text-sky-700') }}">
                                    R$ {{ number_format($recebimento['valor'], 2, ',', '.') }}
                                </td>
                                <td class="py-3 px-4 text-gray-600">
                                    @if ($recebimento['forma_pagamento'])
                                        <i class="fas {{ $formaPagamentoIcones[$recebimento['forma_pagamento']] ?? 'fa-circle-question' }} mr-1.5 text-gray-400"></i>
                                    @endif
                                    {{ $formaPagamentoLabels[$recebimento['forma_pagamento']] ?? '---' }}
                                </td>
                                <td class="py-3 px-6 text-right">
                                    <span class="px-2 py-0.5 text-xs font-semibold rounded-full {{ $statusCores[$recebimento['status']] }}">
                                        {{ $statusLabels[$recebimento['status']] }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-gray-400">Nenhum recebimento encontrado.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    {{-- Modal: Registrar recebimento --}}
    <div id="modal-registrar-recebimento" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md">
            <div class="px-6 py-4 border-b border-border flex items-center justify-between">
                <h3 class="text-base font-semibold text-ateliah-900">Registrar recebimento</h3>
                <button type="button" onclick="document.getElementById('modal-registrar-recebimento').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-xmark"></i>
                </button>
            </div>
            <form id="form-registrar-recebimento" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <label for="modal_trabalho_id" class="block text-sm font-medium text-gray-700">Trabalho <span class="text-error">*</span></label>
                    <select id="modal_trabalho_id" required
                        class="mt-1 block w-full h-11 px-3 border border-border bg-white rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500"
                        onchange="document.getElementById('form-registrar-recebimento').action = this.selectedOptions[0].dataset.url; document.getElementById('modal_valor').max = this.selectedOptions[0].dataset.max;">
                        <option value="">Selecione um trabalho com saldo...</option>
                        @foreach ($trabalhosPendentesTodos as $trabalho)
                            <option value="{{ $trabalho->id }}" data-url="{{ route('trabalhos.pagamentos.store', $trabalho->id) }}" data-max="{{ $trabalho->valor_restante }}">
                                #{{ $trabalho->numero_trabalho }} — {{ $trabalho->client->name ?? 'Cliente não informado' }} (falta R$ {{ number_format($trabalho->valor_restante, 2, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="modal_valor" class="block text-sm font-medium text-gray-700">Valor (R$) <span class="text-error">*</span></label>
                    <input type="number" step="0.01" min="0.01" name="valor" id="modal_valor" required placeholder="0,00"
                        class="mt-1 block w-full h-11 px-3 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                </div>
                <div>
                    <label for="modal_forma_pagamento" class="block text-sm font-medium text-gray-700">Forma de pagamento <span class="text-error">*</span></label>
                    <select id="modal_forma_pagamento" name="forma_pagamento" required
                        class="mt-1 block w-full h-11 px-3 border border-border bg-white rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                        <option value="">Selecione...</option>
                        <option value="dinheiro">Dinheiro</option>
                        <option value="pix">PIX</option>
                        <option value="cartao_debito">Cartão de Débito</option>
                        <option value="cartao_credito">Cartão de Crédito</option>
                        <option value="transferencia">Transferência Bancária</option>
                    </select>
                </div>
                <div>
                    <label for="modal_data_pagamento" class="block text-sm font-medium text-gray-700">Data</label>
                    <input type="date" name="data_pagamento" id="modal_data_pagamento" value="{{ date('Y-m-d') }}"
                        class="mt-1 block w-full h-11 px-3 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
                </div>
                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('modal-registrar-recebimento').classList.add('hidden')"
                        class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-border rounded-xl hover:bg-gray-50">
                        Cancelar
                    </button>
                    <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-primary rounded-xl shadow-sm hover:bg-primary-dark">
                        Registrar
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
