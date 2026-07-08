<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePagamentoRequest;
use App\Models\Pagamento;
use App\Models\Trabalho;

class PagamentoController extends Controller
{
    public function store(StorePagamentoRequest $request, Trabalho $trabalho)
    {
        if ($trabalho->status === 'cancelada') {
            return back()->with('error', 'Não é possível registrar pagamento num Trabalho cancelado.');
        }

        $trabalho->pagamentos()->create([
            'valor' => $request->valor,
            'forma_pagamento' => $request->forma_pagamento,
            'data_pagamento' => $request->data_pagamento ?? now(),
            'observacoes' => $request->observacoes,
        ]);

        $trabalho->recalcularValorRestante();

        return back()->with('success', 'Pagamento registrado com sucesso!');
    }

    public function destroy(Trabalho $trabalho, Pagamento $pagamento)
    {
        abort_unless($pagamento->trabalho_id === $trabalho->id, 404);

        $pagamento->delete();

        $trabalho->recalcularValorRestante();

        return back()->with('success', 'Pagamento removido com sucesso!');
    }
}
