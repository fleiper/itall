<?php

namespace App\Services;

use Exception;
use Tymon\JWTAuth\JWTGuard;
use App\Models\Atendimento;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;

class AtendiService
{
    public function guard(): JWTGuard
    {
        return auth()->guard('api');
    }
    public function all(): Collection
    {
        return Atendimento::where('user_id', $this->guard()->id())->get();
    }
    public function find(int $id): Atendimento
    {
        $Atendimento = Atendimento::findOrFail($id);
        if ($Atendimento->user_id !== $this->guard()->id()) {
            abort(403);
        }
        return $Atendimento;
    }
    public function create(array $data): Atendimento
    {
        $data['user_id'] = $this->guard()->id();
        return Atendimento::create($data);
    }
    public function update(int $id, array $data): Atendimento {
        $Atendimento = Atendimento::findOrFail($id);
        if($Atendimento->user_id !== $this->guard()->id() ){
            abort(403);
        }
        $Atendimento->update($data);
        return $Atendimento;
    }
    public function delete(int $id): void
    {
        $Atendimento = Atendimento::findOrFail($id);
        if ($Atendimento->user_id !== $this->guard()->id()) {
            abort(403, 'erro');
        }
        $Atendimento->delete();
    }
}
