<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ordens;
use App\Enums\Status;
use Illuminate\Validation\Rule;

class OrdemController extends Controller
{
      public function index()
    {
        return Ordens::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descricao' => 'required|string|max:255',
            'status' => Rule::in(Status::class),
            'colaborador_id'=>''

        ]);

        $Ordens = Ordens::create($validated);
        return response()->json($Ordens, 201);
    }

    public function show(string $id)
    {
        $Ordens = Ordens::findOrFail($id);

        return response()->json($Ordens, 200);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'titulo' => 'sometimes|string|max:255',
            'descricao' => 'sometimes|string|max:255',
            'status' => Rule::in(Status::class),
        ]);
        $Ordens = Ordens::findOrFail($id);
        $Ordens->update($validated);

        return response()->json($Ordens, 200);
    }

    public function destroy(string $id)
    {
        $Ordens = Ordens::findOrFail($id);
        $Ordens->delete();

        return response()->json(null, 204);
    }
}