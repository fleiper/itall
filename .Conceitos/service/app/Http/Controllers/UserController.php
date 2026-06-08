<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    private UserService $services;
    public function __construct(UserService $services)
    {
        $this->services = $services;
    }
    public function index()
    {
        return response()->json($this->services->listar());
    }

    public function show(string $id)
    {
        return response()->json($this->services->find($id));
    }
    public function store(Request $request)
    {
        return response()->json($this->services->create($request->all()), 201);
    }

    public function update(Request $request, string $id)
    {
        return response()->json($this->services->update($id, $request->all()));
    }

    public function destroy(string $id)
    {
        return response()->json($this->services->delete($id), 204);
    }
}
