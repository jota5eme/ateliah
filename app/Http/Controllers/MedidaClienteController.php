<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMedidaClienteRequest;
use App\Models\Client;
use App\Models\MedidaCliente;

class MedidaClienteController extends Controller
{
    public function store(StoreMedidaClienteRequest $request, Client $cliente)
    {
        $cliente->medidas()->create([
            'nome_medida' => $request->nome_medida,
            'valor' => $request->valor,
        ]);

        return back()->with('success', 'Medida adicionada com sucesso!');
    }

    public function destroy(Client $cliente, MedidaCliente $medida)
    {
        abort_unless($medida->client_id === $cliente->id, 404);

        $medida->delete();

        return back()->with('success', 'Medida removida com sucesso!');
    }
}
