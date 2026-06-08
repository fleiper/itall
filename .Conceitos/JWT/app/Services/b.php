<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Tymon\JWTAuth\JWTGuard;

class AuthService
{
    public function guard(): JWTGuard
    {
        return auth('api');
    }

    public function respondWithToken(string $token, User $user): array{
        return [
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => $this->guard()->factory()->getTTL() * 60,
            'user' => $user
        ];
    }
    public function signup(array $data): array
    {
        return DB::transaction(function () use ($data) {

            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
            ]);

            $token = $this->guard()->login($user);
            return $this->respondWithToken($token, $user);
        });
    }
    public function login(array $credentials): array
    {
        if (!$token = $this->guard()->attempt($credentials)) {
            throw new UnauthorizedHttpException('', 'Credenciais inválidas');
        }
        $user = $this->guard()->user();
        return $this->respondWithToken($token, $user);
    }

    
    public function me() : User {
        return $this->guard()->user();
    }
    public function logout(): void{
        return $this->guard()->logout();
    }
    public function refresh(): array{
        $token =  $this->guard()->refresh();
        return $this->respondWithToken($token, $this->guard()->user());
    }
}
