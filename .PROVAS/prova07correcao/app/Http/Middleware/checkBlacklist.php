<?php

namespace App\Http\Middleware;

use App\Models\Blacklist;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class checkBlacklist
{

    public function handle(Request $request, Closure $next): Response
    {
        $token = request()->bearerToken();
        if (!$token) {
            return $next($request); //esqueci essa linha
        }
        $hash = hash('sha256', $token); //esqueci essa linha
        $expirado = Blacklist::where('token_hash', $hash)->exists(); //esqueci essa linha
        if ($expirado) {
            return response()->json([
                'message' => 'token expirado'
            ], 401);
        }
        return $next($request);
    }
}
