<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
{
    $user = $request->user(); 

    if (!$user) {
        return response()->json(['message' => 'No autenticado'], 401);  // Si no está autenticado devolver 401
    }

    if (!isset($user->role)) {
        return response()->json(['message' => 'El usuario no tiene rol asignado'], 403);  // Si no tiene rol asignado  403
    }

    if (!in_array($user->role, $roles)) {
        return response()->json(['message' => 'No tienes permisos'], 403);  // Si no tiene el rol necesario  403
    }

    return $next($request); 
}

}
