<?php

namespace App\Http\Controllers;

use App\Services\AtendiService;
use Illuminate\Http\Request;

class AtendiController extends Controller
{
    private AtendiService $services;
    public function __construct(AtendiService $services)
    {
        $this->services = $services;
    }
    public function index()
    {
        return response()->json($this->services->all());
    }

    public function store(Request $request)
    {
        return response()->json($this->services->create($request->all()));
    }

    public function show(string $id)
    {
        return response()->json($this->services->find($id));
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
