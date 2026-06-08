<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AuthService;
use App\Http\FormRequest\Profi\LoginRequest;
use App\Http\FormRequest\Profi\SignupRequest;
use App\Http\FormRequest\Profi\MyselfRequest;

class AuthController extends Controller
{
    private AuthService $services;
    public function __construct(AuthService $services)
    {
        $this->services = $services;
    }

    public function signup(SignupRequest $request)
    {
        return response()->json($this->services->signup($request->validated()));
    }


    public function login(LoginRequest $request)
    {
        return response()->json($this->services->login($request->validated()));
    }


    public function me()
    {
        return response()->json($this->services->me());
    }


    public function myself(MyselfRequest $request)
    {

        return response()->json($this->services->myself($request->validated()));
    }
}
