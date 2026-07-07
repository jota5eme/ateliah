<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTipoServicoRequest;
use App\Http\Requests\UpdateTipoServicoRequest;
use App\Models\TipoServico;
use Illuminate\Support\Str;

class TipoServicoController extends Controller
{
    public function store(StoreTipoServicoRequest $request)
    {
        TipoServico::create([
            'nome' => $request->nome,
            'slug' => Str::slug($request->nome),
        ]);

        return redirect()->route('dashboard.configuracoes')->with('success', 'Tipo de serviço cadastrado com sucesso!');
    }

    public function update(UpdateTipoServicoRequest $request, TipoServico $tipoServico)
    {
        $tipoServico->nome = $request->nome;
        $tipoServico->slug = Str::slug($request->nome);
        $tipoServico->save();

        return redirect()->route('dashboard.configuracoes')->with('success', 'Tipo de serviço atualizado com sucesso!');
    }

    public function ativar(TipoServico $tipoServico)
    {
        $tipoServico->ativo = true;
        $tipoServico->save();

        return redirect()->route('dashboard.configuracoes')->with('success', 'Tipo de serviço ativado com sucesso!');
    }

    public function inativar(TipoServico $tipoServico)
    {
        $tipoServico->ativo = false;
        $tipoServico->save();

        return redirect()->route('dashboard.configuracoes')->with('success', 'Tipo de serviço inativado com sucesso!');
    }
}
