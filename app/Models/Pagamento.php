<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pagamento extends Model
{
    use HasFactory;

    protected $fillable = [
        'trabalho_id',
        'valor',
        'forma_pagamento',
        'data_pagamento',
        'observacoes',
    ];

    public function trabalho()
    {
        return $this->belongsTo(Trabalho::class);
    }

    /**
     * Trabalho::valor_restante é uma coluna cacheada (precisa continuar sendo
     * uma coluna real pra dar pra filtrar/ordenar por ela em query). Antes,
     * só PagamentoController lembrava de recalcular — um Pagamento criado por
     * fora dele (factory, seeder, tinker) deixava o valor_restante do
     * Trabalho errado sem nenhum aviso. Aqui o recálculo vira automático,
     * então nenhum caminho de código pode mais esquecer.
     */
    protected static function booted(): void
    {
        static::created(fn (Pagamento $pagamento) => $pagamento->trabalho?->recalcularValorRestante());
        static::updated(fn (Pagamento $pagamento) => $pagamento->trabalho?->recalcularValorRestante());
        static::deleted(fn (Pagamento $pagamento) => $pagamento->trabalho?->recalcularValorRestante());
    }
}
