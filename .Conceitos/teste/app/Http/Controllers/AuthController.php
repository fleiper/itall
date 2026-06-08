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
    public function signup(Request $request)
    {
        return response()->json($this->services->signup($request->all()));
    }


    public function login(Request $request)
    {
        return response()->json($this->services->login($request->all()));
    }

    public function me()
    {
        return response()->json($this->services->me());
    }


    public function myself(Request $request)
    {
        return response()->json($this->services->myself($request->all()));
    }

  
    public function logout()
    {
        return response()->json($this->services->logout());
    }
}
