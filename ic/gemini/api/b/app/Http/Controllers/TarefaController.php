<?php

namespace App\Http\Controllers;

use App\Models\Tarefa;
use Illuminate\Http\Request;

class TarefaController extends Controller
{
    public function index()
    {
        return Tarefa::with('subtarefas')->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo'=>'required',
            'projeto_id'=>'required'
        ]);

        return Tarefa::create($request->all());
    }

    public function show($id)
    {
        return Tarefa::with('subtarefas')->findOrFail($id);
    }

    public function update(Request $request,$id)
    {
        $tarefa = Tarefa::findOrFail($id);

        $tarefa->update($request->all());

        return $tarefa;
    }

    public function destroy($id)
    {
        Tarefa::destroy($id);

        return response()->json([
            'mensagem'=>'Tarefa removida'
        ]);
    }
}