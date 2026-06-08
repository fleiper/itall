<?php

namespace App\Services;

use App\Enums\Equipe;
use App\Enums\Status;
use App\Models\Entrega;
use App\Models\Viagem;

class EntregaService
{
    public function guard()
    {
        return auth()->guard('api');
    }

    public function user()
    {
        return $this->guard()->user();
    }

    public function validarPermissao(Viagem $viagem)
    {
        $user = $this->user();

        if ($user->equipe === Equipe::GERENTE) {
            return;
        }

        if ($user->frota !== $viagem->frota) {

            abort(response()->json([
                'success' => false,
                'message' => 'Sem permissão'
            ], 403));
        }
    }

    public function atualizarStatusViagem(Viagem $viagem)
    {
        $pendentes = $viagem
            ->entregas()
            ->where('status', '!=', Status::CONCLUIDA)
            ->exists();

        if (!$pendentes) {

            $viagem->update([
                'status' => Status::CONCLUIDA
            ]);
        }
    }
}