<?php

namespace App\Http\Controllers;

use App\Http\FormRequest\Ent\Store;
use App\Http\FormRequest\Ent\Update;
use App\Models\Entrega;
use App\Models\Viagem;
use App\Services\EntregaService;

class EntregaController extends Controller
{
    public function store(Store $request, EntregaService $service)
    {
        $dados = $request->validated();

        $viagem = Viagem::findOrFail($dados['viagem_id']);

        $this->authorize('create', $viagem);

        $service->validarPermissao($viagem);

        $entrega = Entrega::create($dados);

        return response()->json([
            'success' => true,
            'message' => 'Entrega criada com sucesso',
            'data' => $entrega
        ], 201);
    }

    public function update(
        Update $request,
        $id,
        EntregaService $service
    ) {
        $entrega = Entrega::findOrFail($id);

        $this->authorize('update', $entrega);

        $service->validarPermissao($entrega->viagem);

        $entrega->update($request->validated());

        $service->atualizarStatusViagem($entrega->viagem);

        return response()->json([
            'success' => true,
            'message' => 'Entrega atualizada com sucesso',
            'data' => $entrega
        ], 200);
    }

    public function destroy($id)
    {
        $entrega = Entrega::findOrFail($id);

        $this->authorize('delete', $entrega);

        $entrega->delete();

        return response()->json([
            'success' => true,
            'message' => 'Entrega removida com sucesso'
        ], 200);
    }
}