<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTipoPecaRequest;
use App\Http\Requests\UpdateTipoPecaRequest;
use App\Models\TipoPeca;
use Illuminate\Support\Str;

class TipoPecaController extends Controller
{
    public function store(StoreTipoPecaRequest $request)
    {
        TipoPeca::create([
            'nome' => $request->nome,
            'slug' => Str::slug($request->nome),
        ]);

        return redirect()->route('dashboard.configuracoes')->with('success', 'Tipo de peça cadastrado com sucesso!');
    }

    public function update(UpdateTipoPecaRequest $request, TipoPeca $tipoPeca)
    {
        // Ao contrário de TipoServico, o slug aqui NÃO é regerado ao renomear:
        // ele é usado como valor armazenado em pecas.tipo_peca (comparação de
        // string, inclusive o caso especial "outro") e no caminho da
        // ilustração (img/pecas/{slug}.png). Mudar o slug de um tipo já usado
        // deixaria peças existentes órfãs (sem nome nem ilustração corretos).
        $tipoPeca->nome = $request->nome;
        $tipoPeca->save();

        return redirect()->route('dashboard.configuracoes')->with('success', 'Tipo de peça atualizado com sucesso!');
    }

    public function ativar(TipoPeca $tipoPeca)
    {
        $tipoPeca->ativo = true;
        $tipoPeca->save();

        return redirect()->route('dashboard.configuracoes')->with('success', 'Tipo de peça ativado com sucesso!');
    }

    public function inativar(TipoPeca $tipoPeca)
    {
        $tipoPeca->ativo = false;
        $tipoPeca->save();

        return redirect()->route('dashboard.configuracoes')->with('success', 'Tipo de peça inativado com sucesso!');
    }
}
