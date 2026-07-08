<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Servico extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'servicos';

    protected $fillable = [
        'peca_id',
        'tipo_servico_id',
        'valor',
        'medidas',
    ];

    public function peca()
    {
        return $this->belongsTo(Peca::class);
    }

    public function tipoServico()
    {
        return $this->belongsTo(TipoServico::class);
    }
}
