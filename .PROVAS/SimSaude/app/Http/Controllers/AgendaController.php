<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AgendaService;
use App\Http\FormRequests\Agenda\AgendaStoreRequests;
use App\Http\FormRequests\Agenda\AgendaUpdateRequests;

class AgendaController extends Controller
{
    private AgendaService $services;
    public function __construct(AgendaService $services)
    {
        $this->services = $services;
    }

    public function index()
    {
        return response()->json($this->services->getAll());
    }

    public function store(AgendaStoreRequests $request)
    {
        return response()->json($this->services->create($request->validated()),201);
    }

    public function show(string $id)
    {
        return response()->json($this->services->getById($id));
    }

        public function update(Request $request, string $id)
    {
        return response()->json($this->services->update($id,$request->all()));
    }
    public function destroy(string $id)
    {
        return response()->json($this->services->delete($id));
    }
  
}
