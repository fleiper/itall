<?php

// app/Http/Controllers/ProjetoController.php
namespace App\Http\Controllers;

use App\Models\Projeto;
use Illuminate\Http\Request;

class ProjetoController extends Controller
{
    public function index()
    {
        // Retorna apenas os projetos do usuário autenticado com suas relações aninhadas
        $projetos = Projeto::where('usuario_id', auth('api')->id())
            ->with('tarefas.subtarefas')
            ->get();
        return response()->json($projetos);
    }

    public function store(Request $request)
    {
        $request->validate(['nome' => 'required|string|max:255']);
        
        $projeto = Projeto::create([
            'nome' => $request->nome,
            'descricao' => $request->descricao,
            'usuario_id' => auth('api')->id()
        ]);

        return response()->json($projeto, 201);
    }

    public function update(Request $request, $id)
    {
        $projeto = Projeto::where('usuario_id', auth('api')->id())->findOrFail($id);
        $projeto->update($request->only(['nome', 'descricao']));
        return response()->json($projeto);
    }

    public function destroy($id)
    {
        $projeto = Projeto::where('usuario_id', auth('api')->id())->findOrFail($id);
        $projeto->delete();
        return response()->json(['message' => 'Projeto deletado com sucesso']);
    }
}