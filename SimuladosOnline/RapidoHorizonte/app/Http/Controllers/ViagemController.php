<?php

namespace App\Http\Controllers;

use App\Http\FormRequest\Via\Store;
use App\Http\FormRequest\Via\Update;
use App\Models\User;
use App\Models\Viagem;
use App\Services\ViagemService;

class ViagemController extends Controller
{
    public function index()
    {
        $viagens = Viagem::select(
            'id',
            'titulo',
            'destino',
            'prazo',
            'prioridade',
            'status',
            'frota',
            'user_id'
        )->get();

        return response()->json([
            'success' => true,
            'data' => $viagens
        ], 200);
    }

    public function show($id)
    {
        $viagem = Viagem::with('entregas')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $viagem
        ], 200);
    }

    public function store(Store $request, ViagemService $service)
    {
        $service->validarCriacao();

        $dados = $request->validated();

        if (isset($dados['user_id'])) {

            $motorista = User::findOrFail($dados['user_id']);

            $service->validarResponsavel(
                $motorista,
                $dados['frota']
            );
        }

        $viagem = Viagem::create($dados);

        return response()->json([
            'success' => true,
            'message' => 'Viagem criada com sucesso',
            'data' => $viagem
        ], 201);
    }

    public function update(
        Update $request,
        $id,
        ViagemService $service
    ) {
        $viagem = Viagem::findOrFail($id);

        $this->authorize('update', $viagem);

        $service->validarPermissaoEdicao($viagem);

        $dados = $request->validated();

        if (
            isset($dados['status']) &&
            $dados['status'] === 'concluida'
        ) {
            $service->validarConclusao($viagem);
        }

        if (isset($dados['user_id'])) {

            $motorista = User::findOrFail($dados['user_id']);

            $service->validarResponsavel(
                $motorista,
                $viagem->frota
            );
        }

        $viagem->update($dados);

        return response()->json([
            'success' => true,
            'message' => 'Viagem atualizada com sucesso',
            'data' => $viagem
        ], 200);
    }

    public function destroy($id, ViagemService $service)
    {
        $viagem = Viagem::findOrFail($id);

        $this->authorize('delete', $viagem);

        $service->validarDelete($viagem);

        $viagem->delete();

        return response()->json([
            'success' => true,
            'message' => 'Viagem removida com sucesso'
        ], 200);
    }

    public function frota($tipo)
    {
        $viagens = Viagem::where('frota', $tipo)->get();

        return response()->json([
            'success' => true,
            'data' => $viagens
        ], 200);
    }

    public function motorista($id)
    {
        $viagens = Viagem::where('user_id', $id)->get();

        return response()->json([
            'success' => true,
            'data' => $viagens
        ], 200);
    }
}