<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AuthService;
use App\Http\FormRequest\Auth\SignRequest;
use App\Http\FormRequest\Auth\LoginRequest;

class AuthController extends Controller
{
    private AuthService $services;
    public function __construct(AuthService $services)
    {
        $this->services = $services;
    }

    public function signup(SignRequest $request)
    {
        return response()->json($this->services->signup($request->validated()), 201);
    }


    public function login(LoginRequest $request)
    {
        return response()->json($this->services->login($request->validated()));
    }


    public function me()
    {
        return response()->json($this->services->me());
    }

    public function myself(Request $request)
    {
        return response()->json($this->services->myself($request->all()));
    }
}
