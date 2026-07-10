<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoPeca extends Model
{
    use HasFactory;

    protected $table = 'tipos_peca';

    protected $fillable = [
        'nome',
        'slug',
        'ativo',
    ];

    protected function casts(): array
    {
        return [
            'ativo' => 'boolean',
        ];
    }

    public function pecas()
    {
        return $this->hasMany(Peca::class, 'tipo_peca', 'slug');
    }
}
