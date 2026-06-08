<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TarefaResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'titulo' => $this->titulo,
            'descricao' => $this->descricao,
            'prazo' => $this->prazo?->toDateString(),

            'prioridade' => $this->prioridade,
            'status' => $this->status,

            // relacionamento (se quiser evoluir)
            'usuario' => [
                'id' => $this->user_id,
            ],

            'criado_em' => $this->created_at?->toDateTimeString(),
        ];
    }
}