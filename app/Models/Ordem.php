<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Client;
use App\Models\User;
use App\Models\ItemServico;


class Ordem extends Model
{
    use SoftDeletes;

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
        
        'data_cancelada',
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
        $ultimaOS = self::whereYear('created_at', $ano)
                       ->whereMonth('created_at', $mes)
                       ->orderBy('id', 'desc')
                       ->first();
        
        $sequencial = $ultimaOS ? (int)substr($ultimaOS->numero_os, -3) + 1 : 1;
        
        return sprintf('OS%d%02d%03d', $ano, $mes, $sequencial);
    }

    


    public function itenservicos() // Note o 'i' minúsculo e 's' minúsculo, seguindo camelCase para 'itensServicos'
{
    return $this->hasMany(ItemServico::class, 'ordem_id'); // Ajuste 'ordem_id' se necessário
}
}