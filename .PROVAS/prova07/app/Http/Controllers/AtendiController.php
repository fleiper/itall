<?php

namespace App\Http\Controllers;

use App\Services\AtendimentoService;
use App\Http\FormRequest\Aten\StoreRequest;
use App\Http\FormRequest\Aten\UpdateRequest;

use Illuminate\Http\Request;

class AtendiController extends Controller
{
    private AtendimentoService $services;
    public function __construct(AtendimentoService $services)
    {
        $this->services = $services;
    }

    public function index()
    {
        return response()->json($this->services->all());
    }

    public function store(StoreRequest $request)
    {
        return response()->json($this->services->create($request->validated()));
    }


    public function show(string $id)
    {
        return response()->json($this->services->find($id));
    }


    public function update(UpdateRequest $request, string $id)
    {
        return response()->json($this->services->update($id, $request->validated()));
    }

    public function destroy(string $id)
    {
        return response()->json($this->services->delete($id));

    }
}
