<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\Projeto;
use Illuminate\Support\Facades\Request;

class ProjetoController extends Controller
{
    public function index()
    {
        return Projeto::where('usuario_id', auth()->id())->get();
    }

    public function store(Request $r)
    {
        return Projeto::create([
            'nome'=>$r->nome,
            'descricao'=>$r->descricao,
            'usuario_id'=>auth()->id()
        ]);
    }

    public function show($id)
    {
        return Projeto::where('usuario_id',auth()->id())->findOrFail($id);
    }

    public function update(Request $r,$id)
    {
        $p = Projeto::where('usuario_id',auth()->id())->findOrFail($id);
        $p->update($r->all());
        return $p;
    }

    public function destroy($id)
    {
        Projeto::where('usuario_id',auth()->id())->findOrFail($id)->delete();
        return response()->json(['ok'=>true]);
    }
}