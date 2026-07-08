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
        $offset = (int) $request->query('mes', 0);
        $mesReferencia = Carbon::now()->startOfMonth()->addMonths($offset);
        $inicioMes = $mesReferencia->copy()->startOfMonth();
        $fimMes = $mesReferencia->copy()->endOfMonth();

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

        $pendentesDoMes = Trabalho::with('client')
            ->where('status', '!=', 'cancelada')
            ->where('valor_restante', '>', 0)
            ->whereBetween('data_entrega_prevista', [$inicioMes->toDateString(), $fimMes->toDateString()])
            ->get()
            ->map(fn (Trabalho $trabalho) => [
                'data' => Carbon::parse($trabalho->data_entrega_prevista),
                'trabalho' => $trabalho,
                'forma_pagamento' => $trabalho->forma_pagamento,
                'valor' => $trabalho->valor_restante,
                'status' => 'pendente',
            ]);

        $recebimentos = $pagamentosDoMes->concat($sinaisDoMes);
        $recebidoNoMes = $recebimentos->sum('valor');
        $aReceberNoMes = $pendentesDoMes->sum('valor');

        $ultimosRecebimentos = $recebimentos->concat($pendentesDoMes)
            ->sortByDesc('data')
            ->values()
            ->take(15);

        $trabalhosPendentes = Trabalho::with('client')
            ->where('status', '!=', 'cancelada')
            ->where('valor_restante', '>', 0)
            ->orderByDesc('valor_restante')
            ->get();

        $totalPendente = $trabalhosPendentes->sum('valor_restante');

        return view('recebimentos.index', compact(
            'ultimosRecebimentos',
            'recebidoNoMes',
            'aReceberNoMes',
            'trabalhosPendentes',
            'totalPendente',
            'mesReferencia',
            'offset',
        ));
    }
}
