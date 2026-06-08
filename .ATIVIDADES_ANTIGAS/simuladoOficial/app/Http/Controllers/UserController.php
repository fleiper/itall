<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\UserService;

class UserController extends Controller
{
    private UserService $services;
    public function __construct(UserService $services){
        $this->services = $services;
    }
  
    public function signup(Request $request)
    {
        return response()->json($this->services->signup($request->all()),201);
    }

    
    public function login(Request $request)
    {
        return response()->json($this->services->login($request->all()));
    }

 
    public function me(Request $request)
    {
        return response()->json($this->services->me());
    }

   
    // public function myself(string $id)
    // {
    //     return response()->json($this->services->myself());
    // }

   
}
