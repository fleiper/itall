<?php
namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthService
{
    public function guard(){
        return Auth::guard('api');
    }
    public function register(array $data): array{
        $data['password'] = bcrypt($data['password']);
        $user = User::create($data);
        $token = $this->guard()->login($user);
        return [
            'user'=>$user,
            'token'=>$token,
            'type'=>'bearer'
        ];
    }
    public function login(array $credentials): array{
        if(!$token = $this->guard()->attempt($credentials)){
            abort(401, 'Unauthorized');
        }
        return[
            'user'=>$this->guard()->user(),
            'token'=>$token,
            'type'=>'bearer'
        ];
    }
    public function me(){
        return $this->guard()->user();
    }
    public function logout(){
        $this->guard()->logout();
    }
}