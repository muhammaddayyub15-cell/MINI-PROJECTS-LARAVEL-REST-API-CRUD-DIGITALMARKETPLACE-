<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LogRequestMiddleware
{
    //  HANDLE LOGGING
    //  Fungsi: Mencatat request & response API secara aman
    public function handle(Request $request, Closure $next)
    {

        // FILTER DATA SENSITIF
        $data = $request->except([
            'password',
            'password_confirmation'
        ]);

        // LOG REQUEST
        Log::info('API Request', [
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'body' => $data,
            'ip' => $request->ip()
        ]);

        // PROSES REQUEST
        $response = $next($request);

        // LOG RESPONSE
        Log::info('API Response', [
            'status' => $response->getStatusCode(),
            'url' => $request->fullUrl()
        ]);

        return $response;
    }
}

