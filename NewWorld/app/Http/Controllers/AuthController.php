<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    
    public function login(Request $request)
    {
        $request->validate(['password' => 'required']);

        if($request->password !== 'admin'){
              return back()->with(
                'erro',
                'Senha inválida'
            );
        }

        session([
            'admin' => true
        ]);
        return redirect('/Brasil_moduloB/dashboard');
    }

    
    public function logout()
    {
        session()->forget('admin');
        return redirect('/Brasil_moduloB/login');
    }

   
}
