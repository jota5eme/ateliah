<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Configuracao extends Model
{
    protected $table = 'configuracoes';

    protected $fillable = [
        'nome',
        'endereco',
        'telefone',
        'dias_historico_entregues',
    ];

    /**
     * Linha única de configuração do ateliê — sempre existe, semeada pela
     * migração. Sem lógica de "criar se não existir": mantém simples.
     */
    public static function atual(): self
    {
        return static::first();
    }
}
