<?php
// app/Http/Controllers/TarefaController.php
namespace App\Http\Controllers;

use App\Models\Tarefa;
use App\Models\Projeto;
use Illuminate\Http\Request;

class TarefaController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'projeto_id' => 'required|exists:projetos,id'
        ]);

        // Valida se o projeto pertence ao usuário logado
        Projeto::where('usuario_id', auth('api')->id())->findOrFail($request->projeto_id);

        $tarefa = Tarefa::create($request->all());
        return response()->json($tarefa, 201);
    }

    public function update(Request $request, $id)
    {
        $tarefa = Tarefa::whereHas('projeto', function($q) {
            $q->where('usuario_id', auth('api')->id());
        })->findOrFail($id);

        $tarefa->update($request->only(['titulo', 'status']));
        return response()->json($tarefa);
    }

    public function destroy($id)
    {
        $tarefa = Tarefa::whereHas('projeto', function($q) {
            $q->where('usuario_id', auth('api')->id());
        })->findOrFail($id);

        $tarefa->delete();
        return response()->json(['message' => 'Tarefa deletada']);
    }
}