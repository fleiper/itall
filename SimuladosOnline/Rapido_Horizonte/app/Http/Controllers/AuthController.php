<?php

namespace App\Http\Controllers;

use App\Http\FormRequest\Auth\Login;
use App\Http\FormRequest\Auth\Signup;
use App\Services\AuthService;
use Illuminate\Http\Request;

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

    
    public function logout()
    {
        return response()->json($this->services->logout());
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
