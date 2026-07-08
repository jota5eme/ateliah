<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Trabalho extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'trabalhos';

    protected $fillable = [
        'numero_trabalho',
        'client_id',
        'funcionario_id',
        'data_abertura',
        'data_entrega_prevista',
        'data_prova',
        'data_producao_iniciada',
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

    public function pecas()
    {
        return $this->hasMany(Peca::class);
    }

    public function pagamentos()
    {
        return $this->hasMany(Pagamento::class);
    }

    public function gerarNumeroTrabalho()
    {
        $ano = date('Y');
        $mes = date('m');
        $prefixo = sprintf('TR%d%02d', $ano, $mes);

        // withTrashed() é necessário: o numero_trabalho de um trabalho
        // soft-deletado continua ocupando a unique constraint no banco,
        // então precisa continuar contando na sequência pra não gerar um
        // número repetido. Filtrar pelo prefixo (em vez de "último criado
        // por created_at") também ignora registros fora do formato esperado.
        $ultimoTrabalho = self::withTrashed()
            ->where('numero_trabalho', 'like', $prefixo.'%')
            ->orderBy('numero_trabalho', 'desc')
            ->first();

        $sequencial = $ultimoTrabalho ? (int) substr($ultimoTrabalho->numero_trabalho, -3) + 1 : 1;

        return sprintf('%s%03d', $prefixo, $sequencial);
    }

    /**
     * Soma dos serviços de todas as peças do trabalho — sempre recalculado
     * no servidor, nunca aceito direto do client (mesma garantia de
     * integridade que existia em Ordem::valor_total).
     */
    public function calcularValorTotal(): float
    {
        return (float) $this->pecas()
            ->with('servicos')
            ->get()
            ->sum(fn (Peca $peca) => $peca->servicos->sum('valor'));
    }

    public function recalcularValorRestante(): void
    {
        $this->valor_restante = $this->valor_total
            - ($this->sinal_adiantamento ?? 0)
            - $this->pagamentos()->sum('valor');

        $this->save();
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'recebido' => 'Recebido',
            'em_producao' => 'Em Produção',
            'pronto' => 'Pronto',
            'entregue' => 'Entregue',
            'cancelada' => 'Cancelada',
            default => $this->status,
        };
    }
}
