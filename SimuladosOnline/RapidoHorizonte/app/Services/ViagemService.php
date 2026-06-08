<?php

namespace App\Services;

use App\Enums\Equipe;
use App\Enums\Status;
use App\Models\User;
use App\Models\Viagem;
use Tymon\JWTAuth\JWTGuard;

class ViagemService
{
    public function guard(): JWTGuard
    {
        return auth()->guard('api');
    }

    public function user()
    {
        return $this->guard()->user();
    }

    public function validarCriacao()
    {
        if ($this->user()->equipe !== Equipe::GERENTE) {

            abort(response()->json([
                'success' => false,
                'message' => 'Apenas gerente pode criar viagens'
            ], 403));
        }
    }

    public function validarResponsavel(User $motorista, string $frota)
    {
        if ($motorista->frota !== $frota) {

            abort(response()->json([
                'success' => false,
                'message' => 'Motorista incompatível com a frota'
            ], 422));
        }
    }

    public function validarConclusao(Viagem $viagem)
    {
        $pendentes = $viagem
            ->entregas()
            ->where('status', '!=', Status::CONCLUIDA)
            ->exists();

        if ($pendentes) {

            abort(response()->json([
                'success' => false,
                'message' => 'Existem entregas pendentes'
            ], 422));
        }
    }

    public function validarDelete(Viagem $viagem)
    {
        $pendentes = $viagem
            ->entregas()
            ->where('status', '!=', Status::CONCLUIDA)
            ->exists();

        if ($pendentes) {

            abort(response()->json([
                'success' => false,
                'message' => 'Não é permitido deletar viagem com entregas pendentes'
            ], 422));
        }
    }

    public function validarPermissaoEdicao(Viagem $viagem)
    {
        $user = $this->user();

        if ($user->equipe === Equipe::GERENTE) {
            return;
        }

        if ($user->frota !== $viagem->frota) {

            abort(response()->json([
                'success' => false,
                'message' => 'Sem permissão para editar esta viagem'
            ], 403));
        }
    }
}