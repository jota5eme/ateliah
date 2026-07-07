<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'name',
        'cpf',
        'telefone',
        'email',        
        'endereco',
        'numero',
        'complemento',
        'bairro',
        'cidade',
        'estado',
        'cep',
        'observacoes',
        'ativo',
    ];

    // Defina os relacionamentos, se necessário
    // Exemplo: public function orders() { return $this->hasMany(Order::class); }
}
