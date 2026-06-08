<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'nome'=>'required',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|min:6'
        ]);

        $user = User::create([
            'nome'=>$request->nome,
            'email'=>$request->email,
            'password'=>Hash::make($request->password)
        ]);

        return response()->json($user,201);
    }

    public function login(Request $request)
    {
        $credenciais = [
            'email'=>$request->email,
            'password'=>$request->password
        ];

        if(!$token = auth()->attempt($credenciais))
        {
            return response()->json([
                'erro'=>'Credenciais inválidas'
            ],401);
        }

        return response()->json([
            'token'=>$token
        ]);
    }
}