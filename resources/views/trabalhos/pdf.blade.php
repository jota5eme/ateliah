@php
    $statusLabels = [
        'recebido' => 'Recebido',
        'em_producao' => 'Em Produção',
        'pronto' => 'Pronto',
        'entregue' => 'Entregue',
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
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Trabalho #{{ $trabalho->numero_trabalho }}</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            color: #222;
        }
        h1 {
            font-size: 18px;
            margin-bottom: 0;
        }
        .subtitulo {
            color: #666;
            margin-top: 2px;
            margin-bottom: 20px;
        }
        .atelie-contato {
            color: #666;
            font-size: 11px;
            margin-top: 2px;
        }
        .cabecalho {
            border-bottom: 2px solid #843D66;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 6px 8px;
            text-align: left;
        }
        th {
            background-color: #f0f0f0;
        }
        .text-right {
            text-align: right;
        }
        .secao-titulo {
            font-weight: bold;
            font-size: 13px;
            color: #843D66;
            margin-top: 20px;
            margin-bottom: 6px;
        }
        .peca-titulo {
            font-weight: bold;
        }
        .info-grid {
            width: 100%;
        }
        .info-grid td {
            border: none;
            padding: 2px 8px 2px 0;
            vertical-align: top;
        }
        .label {
            color: #666;
        }
        .total-final {
            font-weight: bold;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="cabecalho">
        <img src="{{ public_path('img/logo-ateliah-nobg.png') }}" alt="{{ $atelie->nome }}" width="150" height="59">
        @if ($atelie->endereco || $atelie->telefone)
            <p class="atelie-contato">{{ implode(' — ', array_filter([$atelie->endereco, $atelie->telefone])) }}</p>
        @endif
        <p class="subtitulo">Trabalho #{{ $trabalho->numero_trabalho }} — Status: {{ $statusLabels[$trabalho->status] ?? $trabalho->status }}</p>
    </div>

    <table class="info-grid">
        <tr>
            <td class="label">Cliente:</td>
            <td>{{ $trabalho->client->name ?? 'Não encontrado' }}</td>
            <td class="label">Recebido em:</td>
            <td>{{ \Carbon\Carbon::parse($trabalho->data_abertura)->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td class="label">CPF:</td>
            <td>{{ $trabalho->client->cpf ?? '---' }}</td>
            <td class="label">Entrega Prevista:</td>
            <td>{{ \Carbon\Carbon::parse($trabalho->data_entrega_prevista)->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td class="label">Telefone:</td>
            <td>{{ $trabalho->client->telefone ?? '---' }}</td>
            <td class="label">Responsável:</td>
            <td>{{ $trabalho->funcionario->name ?? 'Não atribuído' }}</td>
        </tr>
    </table>

    @foreach ($trabalho->pecas as $peca)
        <div class="secao-titulo">Peça — {{ $peca->tipo_peca_label }}</div>
        <table>
            <thead>
                <tr>
                    <th>Serviço</th>
                    <th>Medidas</th>
                    <th class="text-right">Valor</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($peca->servicos as $servico)
                    <tr>
                        <td>{{ $servico->tipoServico->nome ?? '—' }}</td>
                        <td>{{ $servico->medidas ?? '---' }}</td>
                        <td class="text-right">R$ {{ number_format($servico->valor, 2, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">Nenhum serviço cadastrado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @endforeach

    <div class="secao-titulo">Pagamentos</div>
    <table>
        <thead>
            <tr>
                <th>Data</th>
                <th>Forma</th>
                <th class="text-right">Valor</th>
            </tr>
        </thead>
        <tbody>
            @if ($trabalho->sinal_adiantamento > 0)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($trabalho->data_abertura)->format('d/m/Y') }}</td>
                    <td>Sinal ({{ $formaPagamentoLabels[$trabalho->forma_pagamento] ?? $trabalho->forma_pagamento }})</td>
                    <td class="text-right">R$ {{ number_format($trabalho->sinal_adiantamento, 2, ',', '.') }}</td>
                </tr>
            @endif
            @forelse ($trabalho->pagamentos as $pagamento)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($pagamento->data_pagamento)->format('d/m/Y') }}</td>
                    <td>{{ $formaPagamentoLabels[$pagamento->forma_pagamento] ?? $pagamento->forma_pagamento }}</td>
                    <td class="text-right">R$ {{ number_format($pagamento->valor, 2, ',', '.') }}</td>
                </tr>
            @empty
                @if ($trabalho->sinal_adiantamento <= 0)
                    <tr>
                        <td colspan="3">Nenhum pagamento registrado.</td>
                    </tr>
                @endif
            @endforelse
        </tbody>
    </table>

    <table class="info-grid">
        <tr>
            <td class="label">Valor Total:</td>
            <td>R$ {{ number_format($trabalho->valor_total, 2, ',', '.') }}</td>
        </tr>
        <tr class="total-final">
            <td class="label">Valor Restante:</td>
            <td>R$ {{ number_format($trabalho->valor_restante, 2, ',', '.') }}</td>
        </tr>
    </table>

    @if ($trabalho->observacoes)
        <div class="secao-titulo">Observações</div>
        <p>{{ $trabalho->observacoes }}</p>
    @endif
</body>
</html>
