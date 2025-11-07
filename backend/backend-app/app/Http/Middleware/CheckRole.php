<?php

namespace App\Http\Middleware;


use Closure;
use Illuminate\Http\Request;

class CheckRole{
    public function handle(Request $request, Closure $next, ...$roleNames) {

        $user = $request->user();

        if (!$user){
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        if (!$user->relationLoaded('role')) {
            $user->load('role');
        }

        if(!$user->role || !in_array($user->role->name, $roleNames)) {
            return response()->json([
                'error' => 'Forbidden',
                'requred_role' => $roleNames,
                'user_role' => $user->role ? $user->role->name : 'none',
            ], 403);
        }

        return $next($request);
    }
}