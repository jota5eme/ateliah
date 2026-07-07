<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pagamento extends Model
{
    use HasFactory;

    protected $fillable = [
        'ordem_id',
        'valor',
        'forma_pagamento',
        'data_pagamento',
        'observacoes',
    ];

    public function ordem()
    {
        return $this->belongsTo(Ordem::class);
    }
}
