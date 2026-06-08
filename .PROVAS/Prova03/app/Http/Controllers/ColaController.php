<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Colaboradores;

class ColaController extends Controller
{
    public function index()
    {
        return Colaboradores::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|unique|email',
        ]);

        $colaboradores = Colaboradores::create($validated);

        return response()->json($colaboradores, 201);
    }

    public function show(string $id)
    {
        $colaboradores = Colaboradores::findOrFail($id);

        return response()->json($colaboradores, 200);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nome' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|unique|string|max:255',
        ]);

        $colaboradores = Colaboradores::findOrFail($id);
        $colaboradores->update($validated);

        return response()->json($colaboradores, 200);
    }

    public function destroy(string $id)
    {
        $colaboradores = Colaboradores::findOrFail($id);
        $colaboradores->delete();

        return response()->json(null, 204);
    }
}