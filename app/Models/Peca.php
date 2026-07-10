<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Peca extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pecas';

    protected $fillable = [
        'trabalho_id',
        'tipo_peca',
        'descricao_outro_peca',
        'observacoes',
    ];

    public function trabalho()
    {
        return $this->belongsTo(Trabalho::class);
    }

    public function servicos()
    {
        return $this->hasMany(Servico::class);
    }

    public function fotos()
    {
        return $this->hasMany(FotoPeca::class);
    }

    /**
     * Por slug, não id: tipo_peca é uma string livre (precisa continuar
     * comparável por igualdade simples pro caso especial de "outro"), não
     * uma FK. Permite eager-load (with('pecas.tipoPeca')) pra evitar N+1.
     */
    public function tipoPeca()
    {
        return $this->belongsTo(TipoPeca::class, 'tipo_peca', 'slug');
    }

    public function getTipoPecaLabelAttribute(): string
    {
        if ($this->tipo_peca === 'outro') {
            return $this->descricao_outro_peca ?: 'Outro';
        }

        return $this->tipoPeca?->nome ?? $this->tipo_peca;
    }

    public function getSubtotalAttribute(): float
    {
        return (float) $this->servicos->sum('valor');
    }

    /**
     * Ilustração do tipo de peça (prototipo/ilustração pecas*.png), usada
     * como placeholder na tela de detalhe enquanto a peça não tem foto real.
     * Qualquer tipo sem arquivo correspondente (ex: tipo novo cadastrado
     * pelo usuário) simplesmente não tem ilustração — cai no ícone padrão.
     */
    public function getIlustracaoAttribute(): ?string
    {
        $caminho = 'img/pecas/'.$this->tipo_peca.'.png';
        $absoluto = public_path($caminho);

        if (! file_exists($absoluto)) {
            return null;
        }

        // Cache-busting por mtime: evita que o navegador continue mostrando
        // uma versão antiga da ilustração depois de eu substituir o arquivo.
        return asset($caminho).'?v='.filemtime($absoluto);
    }
}
