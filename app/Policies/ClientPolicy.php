<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\User;

class ClientPolicy
{
    protected function podeGerenciar(User $user): bool
    {
        return in_array($user->nivel_acesso, ['administrador', 'gerente', 'funcionario']);
    }

    public function viewAny(User $user): bool
    {
        return $this->podeGerenciar($user);
    }

    public function view(User $user, Client $client): bool
    {
        return $this->podeGerenciar($user);
    }

    public function create(User $user): bool
    {
        return $this->podeGerenciar($user);
    }

    public function update(User $user, Client $client): bool
    {
        return $this->podeGerenciar($user);
    }

    public function delete(User $user, Client $client): bool
    {
        return $this->podeGerenciar($user);
    }
}
