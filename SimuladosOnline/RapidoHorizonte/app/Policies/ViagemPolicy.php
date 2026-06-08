<?php

namespace App\Policies;

use App\Enums\Equipe;
use App\Models\User;
use App\Models\Viagem;

class ViagemPolicy
{
    public function update(User $user, Viagem $viagem): bool
    {
        if ($user->equipe === Equipe::GERENTE) {
            return true;
        }

        return $user->frota === $viagem->frota;
    }

    public function delete(User $user, Viagem $viagem): bool
    {
        if ($user->equipe === Equipe::GERENTE) {
            return true;
        }

        return $user->frota === $viagem->frota;
    }
}