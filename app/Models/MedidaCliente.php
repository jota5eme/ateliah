<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedidaCliente extends Model
{
    use HasFactory;

    protected $table = 'medidas_cliente';

    protected $fillable = [
        'client_id',
        'nome_medida',
        'valor',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
