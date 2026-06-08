<?php

namespace App\Http\Controllers;

use App\Http\FormRequest\Atendi\Store;
use App\Http\FormRequest\Atendi\Update;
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


    public function store(Store $request)
    {
        return response()->json($this->services->create($request->validated()),201);
    }


    public function show(string $id)
    {
        return response()->json($this->services->find($id));
    }


    public function update(Update $request, string $id)
    {
        return response()->json($this->services->update($id, $request->validated()));
    }


    public function destroy(string $id)
    {
        return response()->json($this->services->delete($id));
    }
}
