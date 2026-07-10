<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateConfiguracaoAtelieRequest;
use App\Models\Configuracao;

class ConfiguracaoAtelieController extends Controller
{
    public function update(UpdateConfiguracaoAtelieRequest $request)
    {
        Configuracao::atual()->update($request->validated());

        return redirect()->route('dashboard.configuracoes')->with('success', 'Dados do ateliê atualizados com sucesso!');
    }
}
