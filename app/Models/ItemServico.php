<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ItemServico extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'itemservicos';

    protected $fillable = [
        'ordem_id',
        'descricao',
        'tipo_servico_id',
        'quantidade',
        'valor_unitario',
        'medidas',
    ];

    public function ordem()
    {
        return $this->belongsTo(Ordem::class, 'ordem_id');
    }

    public function tipoServico()
    {
        return $this->belongsTo(TipoServico::class);
    }
}
