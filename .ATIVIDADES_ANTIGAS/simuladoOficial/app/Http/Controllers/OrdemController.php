<?php

namespace App\Http\Controllers;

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
        return response()->json($this->services->findAll());
    }

    public function store(Request $request)
    {
        return response()->json($this->services->create($request->all()));
    }


    public function update(Request $request, string $id)
    {
        return response()->json($this->services->update($id, $request->all()));
    }

   
    public function destroy(string $id)
    {
        return response()->json($this->services->delete($id));
    }
}
