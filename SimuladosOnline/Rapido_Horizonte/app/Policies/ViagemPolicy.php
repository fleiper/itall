<?php

namespace App\Policies;

use App\Enums\Equipe;
use App\Enums\Frota;
use App\Models\User;
use App\Models\Viagem;

class ViagemPolicy
{
    public function find(User $user, Viagem $viagem){
        if($user->equipe === Equipe::CARROS && $viagem->frota === Frota::CARROS){
            return true;
        }
        if($user->equipe === Equipe::CAMINHAO && $viagem->frota === Frota::CAMINHAO){
            return true;
        }
        if($user->equipe === Equipe::GERENTE){
            return true;
        }
        else{
            return false;
        }
    }
    //versão exugada
    public function view(User $user, Viagem $viagem){
        if($user->equipe === Equipe::GERENTE){
            return true;
        }
        return match($user->equipe){
            Equipe::CAMINHAO => $viagem->frota === Frota::CAMINHAO,
            Equipe::CARROS => $viagem->frota === Frota::CARROS,
            default => false,
        };
    }
}
