<?php

namespace App\Http\Controllers;

use App\Services\LivroService;

use App\Http\FormRequest\User\UserStoreRequest;
use App\Http\FormRequest\User\UserUpdateRequest;

class LivroController extends Controller
{
    private LivroService $services;
    public function __construct(LivroService $services)
    {
        $this->services = $services;
    }
    public function index()
    {
        return response()->json($this->services->getAll());
    }


    public function store(UserStoreRequest $request)
    {
        return response()->json($this->services->create($request->validated()), 201);
    }


    public function show(string $id)
    {
        return response()->json($this->services->findById($id));
    }

    public function update(UserUpdateRequest $request, string $id)
    {
        return response()->json($this->services->update($id, $request->validated()));
    }

    public function destroy(string $id)
    {
        return response()->json($this->services->delete($id));
    }
    public function tudo(int $bibliotecario_id)
    {
        return response()->json($this->services->tudo($bibliotecario_id));
    }
}
