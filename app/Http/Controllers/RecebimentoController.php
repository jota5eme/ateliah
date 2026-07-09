<?php

namespace App\Http\Controllers;

use App\Models\Pagamento;
use App\Models\Trabalho;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RecebimentoController extends Controller
{
    /**
     * Recebimentos não tem tabela própria — "também nasce dos trabalhos"
     * (ver prototipo/conceito.md, seção "8. Recebimentos"). Reaproveita o
     * model Pagamento já existente, mais o sinal/adiantamento registrado
     * direto no Trabalho (que também é dinheiro recebido, só que nunca vira
     * uma linha em `pagamentos`).
     */
    public function index(Request $request)
    {
        $hoje = Carbon::now();
        $inicioMes = $hoje->copy()->startOfMonth();
        $fimMes = $hoje->copy()->endOfMonth();

        $recebidosPeriodo = function (Carbon $inicio, Carbon $fim) {
            $pagamentos = Pagamento::whereBetween('data_pagamento', [$inicio->toDateString(), $fim->toDateString()])->get();
            $sinais = Trabalho::where('sinal_adiantamento', '>', 0)
                ->whereBetween('data_abertura', [$inicio->toDateString(), $fim->toDateString()])
                ->get();

            return $pagamentos->sum('valor') + $sinais->sum('sinal_adiantamento');
        };

        $recebidoNoMes = $recebidosPeriodo($inicioMes, $fimMes);
        $recebidoHoje = $recebidosPeriodo($hoje->copy()->startOfDay(), $hoje->copy()->endOfDay());

        $trabalhosPendentesTodos = Trabalho::with('client')
            ->where('status', '!=', 'cancelada')
            ->where('valor_restante', '>', 0)
            ->orderByDesc('valor_restante')
            ->get();
        $totalPendente = $trabalhosPendentesTodos->sum('valor_restante');

        $pendentesNoMes = $trabalhosPendentesTodos->filter(
            fn (Trabalho $trabalho) => $trabalho->data_entrega_prevista
                && Carbon::parse($trabalho->data_entrega_prevista)->between($inicioMes, $fimMes)
        );
        $aReceberNoMes = $pendentesNoMes->sum('valor_restante');

        // Histórico dos últimos 6 meses (o atual incluso), pro gráfico de barras.
        $historicoMensal = collect(range(5, 0))->map(function (int $mesesAtras) use ($hoje, $recebidosPeriodo, $trabalhosPendentesTodos) {
            $mes = $hoje->copy()->subMonths($mesesAtras)->startOfMonth();
            $inicio = $mes->copy()->startOfMonth();
            $fim = $mes->copy()->endOfMonth();

            $aReceberDoMes = $trabalhosPendentesTodos->filter(
                fn (Trabalho $trabalho) => $trabalho->data_entrega_prevista
                    && Carbon::parse($trabalho->data_entrega_prevista)->between($inicio, $fim)
            )->sum('valor_restante');

            return [
                'mes' => $mes,
                'recebido' => $recebidosPeriodo($inicio, $fim),
                'aReceber' => $aReceberDoMes,
            ];
        });

        $mediaMensal = $historicoMensal->take(-3)->avg('recebido');

        // Recebido no mês, agrupado por forma de pagamento (pro gráfico de rosca).
        $porFormaPagamento = Pagamento::whereBetween('data_pagamento', [$inicioMes->toDateString(), $fimMes->toDateString()])
            ->get()
            ->concat(
                Trabalho::where('sinal_adiantamento', '>', 0)
                    ->whereBetween('data_abertura', [$inicioMes->toDateString(), $fimMes->toDateString()])
                    ->get()
                    ->map(fn (Trabalho $trabalho) => (object) [
                        'forma_pagamento' => $trabalho->forma_pagamento,
                        'valor' => $trabalho->sinal_adiantamento,
                    ])
            )
            ->groupBy(fn ($item) => $item->forma_pagamento ?? 'nao_informado')
            ->map(fn ($grupo) => $grupo->sum('valor'))
            ->sortDesc();

        // Linha do tempo unificada: pagamentos recebidos + saldos pendentes,
        // cada um com um status pra alimentar as abas de filtro.
        $pagamentosDoMes = Pagamento::with('trabalho.client')
            ->whereBetween('data_pagamento', [$inicioMes->toDateString(), $fimMes->toDateString()])
            ->get()
            ->map(fn (Pagamento $pagamento) => [
                'data' => Carbon::parse($pagamento->data_pagamento),
                'trabalho' => $pagamento->trabalho,
                'forma_pagamento' => $pagamento->forma_pagamento,
                'valor' => $pagamento->valor,
                'status' => 'recebido',
            ]);

        $sinaisDoMes = Trabalho::with('client')
            ->where('sinal_adiantamento', '>', 0)
            ->whereBetween('data_abertura', [$inicioMes->toDateString(), $fimMes->toDateString()])
            ->get()
            ->map(fn (Trabalho $trabalho) => [
                'data' => Carbon::parse($trabalho->data_abertura),
                'trabalho' => $trabalho,
                'forma_pagamento' => $trabalho->forma_pagamento,
                'valor' => $trabalho->sinal_adiantamento,
                'status' => 'recebido',
            ]);

        $pendentesLista = $trabalhosPendentesTodos->map(function (Trabalho $trabalho) {
            $atrasado = $trabalho->data_entrega_prevista
                && Carbon::parse($trabalho->data_entrega_prevista)->lt(Carbon::now()->startOfDay());

            return [
                'data' => $trabalho->data_entrega_prevista ? Carbon::parse($trabalho->data_entrega_prevista) : Carbon::now(),
                'trabalho' => $trabalho,
                'forma_pagamento' => $trabalho->forma_pagamento,
                'valor' => $trabalho->valor_restante,
                'status' => $atrasado ? 'atrasado' : 'a_receber',
            ];
        });

        $todosRecebimentos = $pagamentosDoMes->concat($sinaisDoMes)->concat($pendentesLista)
            ->sortByDesc('data')
            ->values();

        $filtroStatus = $request->query('status', 'todos');
        $recebimentosFiltrados = $filtroStatus === 'todos'
            ? $todosRecebimentos
            : $todosRecebimentos->where('status', $filtroStatus);

        $ultimosRecebimentos = $recebimentosFiltrados->take(15);

        return view('recebimentos.index', compact(
            'ultimosRecebimentos',
            'recebidoNoMes',
            'recebidoHoje',
            'aReceberNoMes',
            'mediaMensal',
            'trabalhosPendentesTodos',
            'totalPendente',
            'historicoMensal',
            'porFormaPagamento',
            'filtroStatus',
        ));
    }
}
