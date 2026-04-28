<?php

namespace App\Exceptions;

use Throwable;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;

// JWT EXCEPTION
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;

class Handler extends ExceptionHandler
{

    //  REPORT ERROR
    // Fungsi: Logging error ke sistem (biarkan default)
    public function report(Throwable $e): void
    {
        parent::report($e);
    }

    // RENDER ERROR KE JSON
    // Fungsi: Menampilkan response error sesuai standard API
    public function render($request, Throwable $e)
    {
        // VALIDATION ERROR → 400
        if ($e instanceof ValidationException) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal',
                'errors' => $e->errors() // detail field error
            ], 400);
        }

        // JWT TOKEN EXPIRED → 401
        if ($e instanceof TokenExpiredException) {
            return response()->json([
                'status' => 'error',
                'message' => 'Token expired'
            ], 401);
        }

   
        // JWT TOKEN INVALID → 401
        if ($e instanceof TokenInvalidException) {
            return response()->json([
                'status' => 'error',
                'message' => 'Token tidak valid'
            ], 401);
        }

        // JWT TOKEN TIDAK ADA → 401
        if ($e instanceof JWTException) {
            return response()->json([
                'status' => 'error',
                'message' => 'Token tidak ditemukan'
            ], 401);
        }

        // UNAUTHORIZED → 401   
        if ($e instanceof UnauthorizedHttpException) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized'
            ], 401);
        }

        // NOT FOUND → 404

        if ($e instanceof NotFoundHttpException) {
            return response()->json([
                'status' => 'error',
                'message' => 'Endpoint tidak ditemukan'
            ], 404);
        }

        // GENERAL HTTP ERROR
        // (400, 403, dll)
        if ($e instanceof HttpException) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage() ?: 'Terjadi kesalahan pada request'
            ], $e->getStatusCode());
        }

        // INTERNAL SERVER ERROR → 500
        return response()->json([
            'status' => 'error',
            'message' => config('app.debug')
                ? $e->getMessage() // tampilkan detail saat debug
                : 'Internal Server Error'
        ], 500);
    }
}

