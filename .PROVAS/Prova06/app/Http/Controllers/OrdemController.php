<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\OrdemService;
use App\Http\FormRequest\Ordem\StoreRequest;
use App\Http\FormRequest\Ordem\UpdateRequest;

class OrdemController extends Controller
{
    private OrdemService $services;
    public function __construct(OrdemService $services)
    {
        $this->services = $services;
    }

    public function index()
    {
        return response()->json($this->services->all());
    }


    public function store(StoreRequest $request)
    {
        return response()->json($this->services->create($request->validated()),201);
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
