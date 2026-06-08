<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\MedicoService;
use App\Http\FormRequests\Medico\MedicoStoreRequests;
use App\Http\FormRequests\Medico\MedicoUpdateRequests;

class MedicoController extends Controller
{
    private MedicoService $services;
    public function __construct(MedicoService $services)
    {
        $this->services = $services;
    }

    public function index()
    {
        return response()->json($this->services->getAll());
    }

    public function store(MedicoStoreRequests $request)
    {
        return response()->json($this->services->create($request->validated()),201);
    }

   
    public function show(string $id)
    {
        return response()->json($this->services->getById($id));
    }

    public function update(MedicoUpdateRequests $request, string $id)
    {
        return response()->json($this->services->update($id, $request->validated()));
    }

    
    public function destroy(string $id)
    {
        return response()->json($this->services->delete($id));
    }
    public function Agendando($id){
        $agendamentos = $this->services->getAgendas($id);
        return response()->json($agendamentos);
    }
}
