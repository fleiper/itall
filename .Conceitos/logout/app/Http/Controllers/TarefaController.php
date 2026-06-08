<?php

namespace App\Http\Controllers;

use App\Http\FormRequest\Tarefa\Store;
use App\Http\FormRequest\Tarefa\Update;
use App\Services\TarefaService;
use Illuminate\Http\Request;


class TarefaController extends Controller
{
    private TarefaService $services;
    public function __construct(TarefaService $services)
    {
        $this->services = $services;
    }
    public function index()
    {
        return response()->json($this->services->all());
    }


    public function store(Store $request)
    {
        return response()->json($this->services->create($request->validated()));
    }


    public function show(string $id)
    {
        return response()->json($this->services->find($id));
    }


    public function update(Update $request, string $id)
    {
        return response()->json($this->services->update($id, $request->validated()));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return response()->json($this->services->delete($id));
    }
}
