<?php

namespace App\Http\Controllers;

use App\Models\Projeto;
use Illuminate\Http\Request;

class ProjetoController extends Controller
{
    public function index()
    {
        return Projeto::with('tarefas')->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome'=>'required',
            'usuario_id'=>'required'
        ]);

        return Projeto::create($request->all());
    }

    public function show($id)
    {
        return Projeto::with('tarefas')->findOrFail($id);
    }

    public function update(Request $request,$id)
    {
        $projeto = Projeto::findOrFail($id);

        $projeto->update($request->all());

        return $projeto;
    }

    public function destroy($id)
    {
        Projeto::destroy($id);

        return response()->json([
            'mensagem'=>'Projeto removido'
        ]);
    }
}