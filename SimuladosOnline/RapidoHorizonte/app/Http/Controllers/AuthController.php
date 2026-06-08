<?php

namespace App\Http\Controllers;

use App\Http\FormRequest\Auth\Login;
use App\Http\FormRequest\Auth\Signup;
use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
   private AuthService $services;
   public function __construct(AuthService $services){
    $this->services = $services;

   }
    public function signup(Signup $request)
    {
        return response()->json($this->services->signup($request->validated()));
    }

 
    public function login(Login $request)
    {
        return response()->json($this->services->login($request->validated()));
    }

    /**
     * Display the specified resource.
     */
    public function logout()
    {
        return response()->json($this->services->logout());
    }

}
