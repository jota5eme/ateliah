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
}
