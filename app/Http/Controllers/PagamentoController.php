<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePagamentoRequest;
use App\Models\Ordem;
use App\Models\Pagamento;

class PagamentoController extends Controller
{
    public function store(StorePagamentoRequest $request, Ordem $ordem)
    {
        if ($ordem->status === 'cancelada') {
            return back()->with('error', 'Não é possível registrar pagamento numa Ordem de Serviço cancelada.');
        }

        $ordem->pagamentos()->create([
            'valor' => $request->valor,
            'forma_pagamento' => $request->forma_pagamento,
            'data_pagamento' => $request->data_pagamento ?? now(),
            'observacoes' => $request->observacoes,
        ]);

        $ordem->recalcularValorRestante();

        return back()->with('success', 'Pagamento registrado com sucesso!');
    }

    public function destroy(Ordem $ordem, Pagamento $pagamento)
    {
        abort_unless($pagamento->ordem_id === $ordem->id, 404);

        $pagamento->delete();

        $ordem->recalcularValorRestante();

        return back()->with('success', 'Pagamento removido com sucesso!');
    }
}
