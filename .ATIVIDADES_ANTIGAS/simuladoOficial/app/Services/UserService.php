<?php


namespace App\Services;

use Exception;
use Tymon\JWTAuth\JWTGuard;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function TokenUser(string $token, User $user)
    {
        return [
            'user' => $user,
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => 3600
        ];
    }

    public function guard(): JWTGuard
    {
        return auth()->guard('api');
    }
    public function signup(array $data): array
    {
        $user = User::create($data);
        $token = $this->guard()->login($user);
        return $this->TokenUser($token, $user);
    }
    public function login(array $credentials): array
    {
        if (!$token = $this->guard()->attempt($credentials)) {
            throw new Exception('Invalido');
        }
        return $this->TokenUser($token, $this->guard()->user());
    }
    public function me()
    {
        return $this->guard()->user();
    }
    
    public function myself(array $data)
    {
        $user = User::findOrFail($this->guard()->id());
        
        // criptografa só se vier senha
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);

        return [
            'message' => 'Perfil atualizado com sucesso',
            'user' => [
                'id' => $user->id,
                'nome' => $user->nome,
                'email' => $user->email,
            ]
        ];
    }
}
