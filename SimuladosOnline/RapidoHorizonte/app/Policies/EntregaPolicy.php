<?php

namespace App\Policies;

use App\Enums\Equipe;
use App\Models\Entrega;
use App\Models\User;
use App\Models\Viagem;

class EntregaPolicy
{
    public function create(User $user, Viagem $viagem): bool
    {
        if ($user->equipe === Equipe::GERENTE) {
            return true;
        }

        return $user->frota === $viagem->frota;
    }

    public function update(User $user, Entrega $entrega): bool
    {
        if ($user->equipe === Equipe::GERENTE) {
            return true;
        }

        return $user->frota === $entrega->viagem->frota;
    }

    public function delete(User $user, Entrega $entrega): bool
    {
        if ($user->equipe === Equipe::GERENTE) {
            return true;
        }

        return $user->frota === $entrega->viagem->frota;
    }
}