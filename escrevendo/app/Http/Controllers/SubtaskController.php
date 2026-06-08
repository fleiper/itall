<?php

namespace App\Http\Controllers;

use App\Http\FormRequest\Subtask\Store;
use App\Http\FormRequest\Subtask\Update;
use App\Services\SubtaskService;
use Illuminate\Http\Request;

class SubtaskController extends Controller
{
    private SubtaskService $services;
    public function __construct(SubtaskService $services)
    {
        $this->services = $services;
    }
    public function store(Store $request)
    {
        return response()->json($this->services->create($request->validated()));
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
