<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Ordem;

class ItemServico extends Model
{
    use SoftDeletes;

    protected $table = 'itemservicos';

    protected $fillable = [
        'ordem_id',
        'descricao',
        'tipo_servico',
        'quantidade',
        'valor_unitario',        
        'medidas'
    ];

    public function ordem()
    {
        return $this->belongsTo(Ordem::class, 'ordem_id');
    }
}