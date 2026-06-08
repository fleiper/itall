<?php

namespace App\Services;

use App\Models\Empresa;
use App\Models\Produto;

class EmpresaService
{
    public function listarAtivo()
    {
        return Empresa::where('ativo', true)->get();
    }
    public function listarDesativados()
    {
        return Empresa::where('ativo', false)->get();
    }
    public function FindById(int $id)
    {
        return Empresa::with('produtos')->where('ativo', true)->where('id', $id)->firstOrFail();
    }
    public function createEmpresa(array $data)
    {
        return Empresa::create($data);
    }
    public function update(int $id, array $data)
    {
        $empresa = Empresa::findOrFail($id);
        $empresa->update($data);
        return $empresa;
    }
    public function desativarEmpresa(int $id)
    {
        $empresa = Empresa::with('produtos')->findOrFail($id);
        $empresa->ativo = false;
        $empresa->save();

        $empresa->produtos()->update(['oculto' => true]);
        // foreach ($empresa->produtos as $item) {
        //     $item->ativo = false;
        //     $item->save();
        // }
        return [
            'message' => 'Empresa desativada'
        ];
    }
}
