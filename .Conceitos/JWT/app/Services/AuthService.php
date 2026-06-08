<?php
namespace App\Services;

use App\Models\User;
use Tymon\JWTAuth\JWTGuard;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

class AuthService
{
    protected function guard(): JWTGuard
    {
        return auth('api');
    }

    public function signup(array $data): array
    {
        $user = User::create($data);

        $token = $this->guard()->login($user);

        return $this->respond($token, $user);
    }

    public function login(array $credentials): array
    {
        if (!$token = $this->guard()->attempt($credentials)) {
            throw new UnauthorizedHttpException('', 'Credenciais inválidas');
        }

        return $this->respond($token, $this->guard()->user());
    }

    public function logout(): void
    {
        $this->guard()->logout();
    }

    public function me(): User
    {
        return $this->guard()->user();
    }

    private function respond(string $token, User $user): array
    {
        return [
            'user' => $user,
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => $this->guard()->factory()->getTTL() * 60,
        ];
    }
}