<?php

namespace App\Http\Controllers;

use App\Models\Subtarefa;
use Illuminate\Http\Request;

class SubtarefaController extends Controller
{
    public function index()
    {
        return Subtarefa::all();
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo'=>'required',
            'tarefa_id'=>'required'
        ]);

        return Subtarefa::create($request->all());
    }

    public function show($id)
    {
        return Subtarefa::findOrFail($id);
    }

    public function update(Request $request,$id)
    {
        $sub = Subtarefa::findOrFail($id);

        $sub->update($request->all());

        return $sub;
    }

    public function destroy($id)
    {
        Subtarefa::destroy($id);

        return response()->json([
            'mensagem'=>'Subtarefa removida'
        ]);
    }
}