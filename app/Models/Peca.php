<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Peca extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pecas';

    /**
     * Tipos de peça com ilustração dedicada em public/img/pecas/{tipo}.png.
     * "outro" fica de fora de propósito: é texto livre, sem ilustração fixa.
     */
    public const TIPOS_COM_ILUSTRACAO = [
        'vestido', 'calca', 'blusa', 'jaqueta',
        'terno', 'saia', 'camisa', 'casaco', 'bermuda', 'moletom',
    ];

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

    public function getTipoPecaLabelAttribute(): string
    {
        return match ($this->tipo_peca) {
            'vestido' => 'Vestido',
            'calca' => 'Calça',
            'blusa' => 'Blusa',
            'jaqueta' => 'Jaqueta',
            'terno' => 'Terno',
            'saia' => 'Saia',
            'camisa' => 'Camisa',
            'casaco' => 'Casaco',
            'bermuda' => 'Bermuda',
            'moletom' => 'Moletom',
            'outro' => $this->descricao_outro_peca ?: 'Outro',
            default => $this->tipo_peca,
        };
    }

    public function getSubtotalAttribute(): float
    {
        return (float) $this->servicos->sum('valor');
    }

    /**
     * Ilustração do tipo de peça (prototipo/ilustração pecas*.png), usada
     * como placeholder na tela de detalhe enquanto a peça não tem foto real.
     */
    public function getIlustracaoAttribute(): ?string
    {
        if (! in_array($this->tipo_peca, self::TIPOS_COM_ILUSTRACAO)) {
            return null;
        }

        $caminho = 'img/pecas/'.$this->tipo_peca.'.png';
        $absoluto = public_path($caminho);

        // Cache-busting por mtime: evita que o navegador continue mostrando
        // uma versão antiga da ilustração depois de eu substituir o arquivo.
        return asset($caminho).'?v='.(file_exists($absoluto) ? filemtime($absoluto) : '1');
    }
}
