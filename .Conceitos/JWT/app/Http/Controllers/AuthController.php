<?php
namespace App\Http\Controllers;

use App\Services\AuthService;
use Illuminate\Http\Request;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\SignupRequest;

class AuthController
{
    private AuthService $authService;
    public function __construct(
        AuthService $authService
    ) {
        $this->authService = $authService;
    }

    public function signup(Request $request)
    {
        return response()->json($this->authService->signup($request->all()),
            201
        );
    }

    public function login(Request $request)
    {
        return response()->json(
            $this->authService->login($request->all())
        );
    }

    public function logout()
    {
        $this->authService->logout();

        return response()->json([
            'message' => 'Logout realizado com sucesso'
        ]);
    }
}