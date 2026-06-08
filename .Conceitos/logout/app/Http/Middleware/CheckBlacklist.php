<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Blacklist;

class CheckBlacklist
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->bearerToken();

        if (!$token) {
            return $next($request);
        }

        $hash = hash('sha256', $token);

        $exists = Blacklist::where('token_hash', $hash)->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Token inválido (revogado)'
            ], 401);
        }

        return $next($request);
    }
}

//middleare criada especificamente para validação de tokens, avaliando se são validos ou expirados