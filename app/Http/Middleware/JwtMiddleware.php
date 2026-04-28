<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;

// JWT EXCEPTIONS
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;

class JwtMiddleware
{
    //  HANDLE REQUEST
    // Fungsi: Validasi JWT token menggunakan Laravel JWTAuth
    public function handle(Request $request, Closure $next)
    {
        try {
            // AMBIL & VALIDASI TOKEN
            $user = JWTAuth::parseToken()->authenticate();

            // CEK USER
            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'User tidak ditemukan'
                ], 401);
            }

            // SIMPAN USER KE REQUEST
            $request->merge([
                'auth_user' => $user
            ]);

        } catch (TokenExpiredException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Token expired'
            ], 401);

        } catch (TokenInvalidException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Token tidak valid'
            ], 401);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Token tidak ditemukan'
            ], 401);
        }

        return $next($request);
    }
}


