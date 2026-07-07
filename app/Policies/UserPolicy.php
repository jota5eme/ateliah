<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    protected function podeGerenciar(User $user): bool
    {
        return in_array($user->nivel_acesso, ['administrador', 'gerente']);
    }

    public function viewAny(User $user): bool
    {
        return $this->podeGerenciar($user);
    }

    public function view(User $user, User $funcionario): bool
    {
        return $this->podeGerenciar($user);
    }

    public function create(User $user): bool
    {
        return $this->podeGerenciar($user);
    }

    public function update(User $user, User $funcionario): bool
    {
        return $this->podeGerenciar($user);
    }

    public function delete(User $user, User $funcionario): bool
    {
        return $this->podeGerenciar($user);
    }
}
