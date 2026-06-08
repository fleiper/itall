<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CompraService;

class CompraController extends Controller
{
    private CompraService $service;

    public function __construct(CompraService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return response()->json($this->service->getAll());
    }

    public function store(Request $request)
    {
        $data = $request->all();

        // 🔥 vincula automaticamente ao usuário logado
        $data['user_id'] = auth('api')->id();

        return response()->json(
            $this->service->create($data),
            201
        );
    }

    public function show(string $id)
    {
        return response()->json($this->service->getById($id));
    }

    public function update(Request $request, string $id)
    {
        return response()->json(
            $this->service->update($id, $request->all())
        );
    }

    public function destroy(string $id)
    {
        $this->service->delete($id);

        return response()->json(['message' => 'Compra deletada']);
    }


}