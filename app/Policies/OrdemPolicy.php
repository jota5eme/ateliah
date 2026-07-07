<?php

namespace App\Policies;

use App\Models\Ordem;
use App\Models\User;

class OrdemPolicy
{
    protected function podeGerenciar(User $user): bool
    {
        return in_array($user->nivel_acesso, ['administrador', 'gerente', 'funcionario']);
    }

    public function viewAny(User $user): bool
    {
        return $this->podeGerenciar($user);
    }

    public function view(User $user, Ordem $ordem): bool
    {
        return $this->podeGerenciar($user);
    }

    public function create(User $user): bool
    {
        return $this->podeGerenciar($user);
    }

    public function update(User $user, Ordem $ordem): bool
    {
        return $this->podeGerenciar($user);
    }

    public function delete(User $user, Ordem $ordem): bool
    {
        return $this->podeGerenciar($user);
    }
}
