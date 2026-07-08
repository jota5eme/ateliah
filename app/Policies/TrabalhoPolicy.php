<?php

namespace App\Policies;

use App\Models\Trabalho;
use App\Models\User;

class TrabalhoPolicy
{
    protected function podeGerenciar(User $user): bool
    {
        return in_array($user->nivel_acesso, ['administrador', 'gerente', 'funcionario']);
    }

    public function viewAny(User $user): bool
    {
        return $this->podeGerenciar($user);
    }

    public function view(User $user, Trabalho $trabalho): bool
    {
        return $this->podeGerenciar($user);
    }

    public function create(User $user): bool
    {
        return $this->podeGerenciar($user);
    }

    public function update(User $user, Trabalho $trabalho): bool
    {
        return $this->podeGerenciar($user);
    }

    public function delete(User $user, Trabalho $trabalho): bool
    {
        return $this->podeGerenciar($user);
    }

    public function reabrir(User $user, Trabalho $trabalho): bool
    {
        return $user->nivel_acesso === 'administrador';
    }
}
