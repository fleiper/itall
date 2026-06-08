<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Manutencao;
use App\Enums\Status;
use Illuminate\Validation\Rules\Enum;

class ManutencaoController extends Controller
{
    public function index()
    {
        return Manutencao::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'equipamento' => 'required|string|max:255',
            'descricao' => 'nullable|string|max:255',
            'status' => ['required', new Enum(Status::class)],
        ]);

        $manutencao = Manutencao::create($validated);

        return response()->json($manutencao, 201);
    }

    public function show(string $id)
    {
        $manutencao = Manutencao::findOrFail($id);

        return response()->json($manutencao, 200);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'equipamento' => 'sometimes|required|string|max:255',
            'descricao' => 'sometimes|nullable|string|max:255',
            'status' => ['sometimes', 'required', new Enum(Status::class)],
        ]);

        $manutencao = Manutencao::findOrFail($id);
        $manutencao->update($validated);

        return response()->json($manutencao, 200);
    }

    public function destroy(string $id)
    {
        $manutencao = Manutencao::findOrFail($id);
        $manutencao->delete();

        return response()->json(null, 204);
    }
}