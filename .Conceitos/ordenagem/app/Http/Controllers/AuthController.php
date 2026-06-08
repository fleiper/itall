<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use Illuminate\Http\Request;
use App\Http\FormRequest\Auth\Login;
use App\Http\FormRequest\Auth\Signup;

use App\Http\FormRequest\Auth\Myself;

class AuthController extends Controller
{
    private AuthService $services;
    public function __construct(AuthService $services)
    {
        $this->services = $services;
    }
    public function signup(Signup $request)
    {
        return response()->json($this->services->signup($request->validated()),201);
    }


    public function login(Login $request)
    {
        return response()->json($this->services->login($request->validated()));
    }


    public function me()
    {
        return response()->json($this->services->me());
    }


    public function myself(Myself $request)
    {
        return response()->json($this->services->myself($request->validated()));
    }


    public function logout()
    {
        return response()->json($this->services->logout());
    }
}
