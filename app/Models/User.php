<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    const NIVEL_ADMINISTRADOR = 'administrador';

    const NIVEL_GERENTE = 'gerente';

    const NIVEL_FUNCIONARIO = 'funcionario';

    protected $fillable = [
        'name',
        'email',
        'password',
        'cpf',
        'data_nascimento',
        'genero',
        'telefone',
        'endereco',
        'cidade',
        'estado',
        'cep',
        'cargo',
        'departamento',
        'data_admissao',
        'salario',
        'nivel_acesso',
        'photo',
        'usuario',

    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function username()
    {
        return 'usuario';
    }

    // Método helper para verificar permissões
    public function isAdmin()
    {
        return $this->nivel_acesso === self::NIVEL_ADMINISTRADOR;
    }

    public function isGerente()
    {
        return $this->nivel_acesso === self::NIVEL_GERENTE;
    }

    public function canManageFuncionarios()
    {
        return in_array($this->nivel_acesso, [self::NIVEL_ADMINISTRADOR, self::NIVEL_GERENTE]);
    }
}
