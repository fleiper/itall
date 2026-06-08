<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Tymon\JWTAuth\JWTGuard;

class AuthService
{
    private function guard(): JWTGuard
    {
        $guard = Auth::guard('api');
        //Ela pega o guard de autenticação da API.
        //Tradução humana: “Me devolva o mecanismo que controla autenticação JWT da API.”
        return $guard;
    }

    public function signup(array $data): array
    {
        return DB::transaction(function () use ($data) {
            $user = User::create($data);

            $token = $this->guard()->login($user);

            return [
                'user' => $user,
                'token' => $token,
                'type' => 'bearer',
            ];
        });
    }

    public function login(array $credentials): array
    {
        if (!$token = $this->guard()->attempt($credentials)) {
            throw new UnauthorizedHttpException('', 'Credenciais inválidas.');
        }

        $user = $this->guard()->user();

        return [
            'user' => $user,
            'token' => $token,
            'type' => 'bearer',
        ];
    }

    public function logout(): void
    {
        $this->guard()->logout();
    }

    public function refresh(): array
    {
        $token = $this->guard()->refresh();

        return [
            'user' => $this->guard()->user(),
            'token' => $token,
            'type' => 'bearer',
        ];
    }

    public function me(): ?User
    {
        return $this->guard()->user();
    }
}