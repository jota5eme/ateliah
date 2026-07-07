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
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>OS #{{ $ordem->numero_os }}</title>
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
        .cabecalho {
            border-bottom: 2px solid #6C4AB6;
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
            color: #6C4AB6;
            margin-top: 20px;
            margin-bottom: 6px;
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
        <h1>Ateliah</h1>
        <p class="subtitulo">Ordem de Serviço #{{ $ordem->numero_os }} — Status: {{ $statusLabels[$ordem->status] ?? $ordem->status }}</p>
    </div>

    <table class="info-grid">
        <tr>
            <td class="label">Cliente:</td>
            <td>{{ $ordem->client->name ?? 'Não encontrado' }}</td>
            <td class="label">Data de Abertura:</td>
            <td>{{ \Carbon\Carbon::parse($ordem->data_abertura)->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td class="label">CPF:</td>
            <td>{{ $ordem->client->cpf ?? '---' }}</td>
            <td class="label">Entrega Prevista:</td>
            <td>{{ \Carbon\Carbon::parse($ordem->data_entrega_prevista)->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td class="label">Telefone:</td>
            <td>{{ $ordem->client->telefone ?? '---' }}</td>
            <td class="label">Responsável:</td>
            <td>{{ $ordem->funcionario->name ?? 'Não atribuído' }}</td>
        </tr>
    </table>

    <div class="secao-titulo">Itens do Serviço</div>
    <table>
        <thead>
            <tr>
                <th>Descrição</th>
                <th>Tipo</th>
                <th>Medidas</th>
                <th class="text-right">Qtd.</th>
                <th class="text-right">Valor Unit.</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($ordem->itenservicos as $item)
                <tr>
                    <td>{{ $item->descricao }}</td>
                    <td>{{ $item->tipoServico->nome ?? '—' }}</td>
                    <td>{{ $item->medidas ?? '---' }}</td>
                    <td class="text-right">{{ $item->quantidade }}</td>
                    <td class="text-right">R$ {{ number_format($item->valor_unitario, 2, ',', '.') }}</td>
                    <td class="text-right">R$ {{ number_format($item->quantidade * $item->valor_unitario, 2, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Nenhum item cadastrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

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
            @forelse ($ordem->pagamentos as $pagamento)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($pagamento->data_pagamento)->format('d/m/Y') }}</td>
                    <td>{{ $formaPagamentoLabels[$pagamento->forma_pagamento] ?? $pagamento->forma_pagamento }}</td>
                    <td class="text-right">R$ {{ number_format($pagamento->valor, 2, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Nenhum pagamento adicional registrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="info-grid">
        <tr>
            <td class="label">Valor Total:</td>
            <td>R$ {{ number_format($ordem->valor_total, 2, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="label">Sinal / Adiantamento:</td>
            <td>R$ {{ number_format($ordem->sinal_adiantamento ?? 0, 2, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="label">Forma de Pagamento (Sinal):</td>
            <td>{{ $formaPagamentoLabels[$ordem->forma_pagamento] ?? 'Não informado' }}</td>
        </tr>
        <tr class="total-final">
            <td class="label">Valor Restante:</td>
            <td>R$ {{ number_format($ordem->valor_restante, 2, ',', '.') }}</td>
        </tr>
    </table>

    @if ($ordem->observacoes)
        <div class="secao-titulo">Observações</div>
        <p>{{ $ordem->observacoes }}</p>
    @endif
</body>
</html>
