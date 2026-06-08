<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\OrdemService;
use App\Http\FormRequests\Ordem\OrdemStoreRequests;
use App\Http\FormRequests\Ordem\OrdemUpdateRequests;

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


    public function store(OrdemStoreRequests $request)
    {
        return response()->json($this->services->create($request->validated()));
    }


    public function show(string $id)
    {
        return response()->json($this->services->getById($id));
    }

    public function update(OrdemUpdateRequests $request, string $id)
    {
        return response()->json($this->services->update($id, $request->validated()));
    }

    public function destroy(string $id)
    {
        return response()->json($this->services->delete($id));
    }

    public function Ati($colaboradorId)
    {
        return response()->json(
            $this->services->getByColaboradorId($colaboradorId)
        );
    }
}
