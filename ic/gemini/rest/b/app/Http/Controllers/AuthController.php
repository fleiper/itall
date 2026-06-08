<?php
namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Request;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $token = auth()->attempt([
            'email' => $request->email,
            'password' => $request->senha
        ]);

        if (!$token) {
            return response()->json(['error'=>'Credenciais inválidas'],401);
        }

        return response()->json(['token'=>$token]);
    }

    public function me()
    {
        return response()->json(auth()->user());
    }
}