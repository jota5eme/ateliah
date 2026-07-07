<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ordem extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'ordens';

    protected $fillable = [
        'numero_os',
        'client_id',
        'funcionario_id',
        'data_abertura',
        'data_entrega_prevista',
        'status',
        'valor_total',
        'sinal_adiantamento',
        'valor_restante',
        'forma_pagamento',
        'observacoes',
        'data_finalizacao',

        'data_cancelamento',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function funcionario()
    {
        return $this->belongsTo(User::class, 'funcionario_id');
    }

    public function gerarNumeroOS()
    {
        $ano = date('Y');
        $mes = date('m');
        $prefixo = sprintf('OS%d%02d', $ano, $mes);

        // withTrashed() é necessário: o numero_os de uma OS soft-deletada
        // continua ocupando a unique constraint no banco, então precisa
        // continuar contando na sequência pra não gerar um número repetido.
        // Filtrar pelo prefixo (em vez de "última criada por created_at")
        // também ignora registros com numero_os fora do formato esperado.
        $ultimaOS = self::withTrashed()
            ->where('numero_os', 'like', $prefixo.'%')
            ->orderBy('numero_os', 'desc')
            ->first();

        $sequencial = $ultimaOS ? (int) substr($ultimaOS->numero_os, -3) + 1 : 1;

        return sprintf('%s%03d', $prefixo, $sequencial);
    }

    public function itenservicos() // Note o 'i' minúsculo e 's' minúsculo, seguindo camelCase para 'itensServicos'
    {
        return $this->hasMany(ItemServico::class, 'ordem_id'); // Ajuste 'ordem_id' se necessário
    }

    public function pagamentos()
    {
        return $this->hasMany(Pagamento::class);
    }

    public function recalcularValorRestante(): void
    {
        $this->valor_restante = $this->valor_total
            - ($this->sinal_adiantamento ?? 0)
            - $this->pagamentos()->sum('valor');

        $this->save();
    }
}
