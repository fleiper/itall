<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    private AuthService $services;
    public function __construct(AuthService $services)
    {
        $this->services = $services;
    }
    public function register(Request $request)
    {
        return response()->json(
            $this->services->register($request->all()),
            201
        );
    }

    public function login(Request $request)
    {
        return response()->json(
            $this->services->login($request->only('email', 'password'))
        );
    }

 
    public function me(Request $request)
    {
        return response()->json($this->services->me());
    }

  
   public function logout()
{
    $this->services->logout();

    return response()->json([
        'message' => 'Logout realizado com sucesso'
    ]);
}
   
}
