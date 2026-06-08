<?php

namespace App\Http\Controllers;
use App\Http\FormRequest\Auth\LoginRequest;
use App\Http\FormRequest\Auth\SignupRequest;
use App\Http\FormRequest\Auth\MyselfRequest;

use Illuminate\Http\Request;
use App\Services\AuthService;

class AuthController extends Controller
{
    private AuthService $services;
    public function __construct(AuthService $services){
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

    /**
     * Display the specified resource.
     */
    public function myself(MyselfRequest $request)
    {
        return response()->json($this->services->myself($request->validated()));
    }

    
}
