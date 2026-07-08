<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FotoPeca extends Model
{
    use HasFactory;

    protected $table = 'fotos_peca';

    protected $fillable = [
        'peca_id',
        'path',
    ];

    public function peca()
    {
        return $this->belongsTo(Peca::class);
    }
}
