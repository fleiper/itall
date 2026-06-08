<?php

// app/Http/Controllers/SubtarefaController.php
namespace App\Http\Controllers;

use App\Models\Subtarefa;
use App\Models\Tarefa;
use Illuminate\Http\Request;

class SubtarefaController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'tarefa_id' => 'required|exists:tarefas,id'
        ]);

        // Verifica propriedade indireta através da árvore de relações
        Tarefa::whereHas('projeto', function($q) {
            $q->where('usuario_id', auth('api')->id());
        })->findOrFail($request->tarefa_id);

        $subtarefa = Subtarefa::create($request->all());
        return response()->json($subtarefa, 201);
    }

    public function update(Request $request, $id)
    {
        $subtarefa = Subtarefa::whereHas('tarefa.projeto', function($q) {
            $q->where('usuario_id', auth('api')->id());
        })->findOrFail($id);

        $subtarefa->update($request->only(['titulo', 'concluida']));
        return response()->json($subtarefa);
    }

    public function destroy($id)
    {
        $subtarefa = Subtarefa::whereHas('tarefa.projeto', function($q) {
            $q->where('usuario_id', auth('api')->id());
        })->findOrFail($id);

        $subtarefa->delete();
        return response()->json(['message' => 'Subtarefa deletada']);
    }
}