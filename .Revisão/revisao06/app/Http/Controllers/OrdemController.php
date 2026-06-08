<?php

namespace App\Http\Controllers;

use App\Http\FormRequest\Ordem\UpdateRequest;
use App\Http\FormRequest\Ordem\StoreRequest;


use App\Services\OrdemService;
use Illuminate\Http\Request;

class OrdemController extends Controller
{
    private OrdemService $services;
    public function __construct(OrdemService $services)
    {
        $this->services = $services;
    }
    public function index()
    {
        return response()->json($this->services->getAll());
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
