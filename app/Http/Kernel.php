<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{

    //  GLOBAL MIDDLEWARE
    protected $middleware = [
        \Illuminate\Http\Middleware\HandleCors::class,
        \App\Http\Middleware\TrustProxies::class,
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
        \App\Http\Middleware\TrimStrings::class,
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
    ];

    //  MIDDLEWARE GROUPS
    protected $middlewareGroups = [
        'web' => [
            \App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],

        'api' => [
            \Illuminate\Routing\Middleware\ThrottleRequests::class . ':api',
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],
    ];


    //  MIDDLEWARE ALIASES (Laravel baru)
    protected $middlewareAliases = [
        'auth' => \App\Http\Middleware\Authenticate::class,

        // 🔐 JWT
        'jwt' => \App\Http\Middleware\JwtMiddleware::class,

        // 👤 ROLE CHECK (optional)
        'role' => \App\Http\Middleware\RoleMiddleware::class,

        // 📝 LOGGING (optional)
        'log.request' => \App\Http\Middleware\LogRequestMiddleware::class,
    ];
}