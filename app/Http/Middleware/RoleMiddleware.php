<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    //  HANDLE ROLE CHECK
    //  Fungsi: Memastikan user memiliki role tertentu
    public function handle(Request $request, Closure $next, $role)
    {

        // AMBIL USER DARI AUTH
        $user = auth()->user();

         // SUPPORT MULTI ROLE (admin|seller)
        $roles = explode('|', $role);

        // CEK USER LOGIN
        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized'
            ], 401);
        }

        // CEK ROLE
        if (!in_array($user->role, $roles)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Akses ditolak (role tidak sesuai)'
            ], 403);
        }

        return $next($request);
    }
}