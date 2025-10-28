<?php

use App\Http\Middleware\CheckIfLoggedIn;
use App\Http\Middleware\CheckRoleAndPermission;
use App\Http\Middleware\CheckSystemAuth;
use App\Http\Middleware\LocalizationMiddleware;
use App\Http\Middleware\LoginLogs;
use App\Http\Middleware\ResolveDomain;
use App\Http\Middleware\TrackVisitors;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Global middleware

        $middleware->web(append: [
            LocalizationMiddleware::class,

        ]);

        $middleware->use([
            // \App\Http\Middleware\TrustHosts::class,
            \App\Http\Middleware\TrustProxies::class,
            \App\Http\Middleware\PreventRequestsDuringMaintenance::class,
            \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
            \App\Http\Middleware\TrimStrings::class,
            \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
            \App\Http\Middleware\LowBandwidthMiddleware::class,

        ]);

        // Middleware aliases
        $middleware->alias([
            'auth' => \App\Http\Middleware\Authenticate::class,
            'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
            'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
            'can' => \Illuminate\Auth\Middleware\Authorize::class,
            'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
            'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
            'signed' => \Illuminate\Routing\Middleware\ValidateSignature::class,
            'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
            'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
            'systemAuth' => CheckSystemAuth::class,
            'checkIfLoggedIn' => CheckIfLoggedIn::class,
            'loginLogs' => LoginLogs::class,
            'checkRolePermission' => CheckRoleAndPermission::class,
            'uniqueVisitorCount' => TrackVisitors::class,
            'PDF' => Barryvdh\Snappy\Facades\SnappyPdf::class,
            'SnappyImage' => Barryvdh\Snappy\Facades\SnappyImage::class,
            'SnappyPdf' => Barryvdh\Snappy\Facades\SnappyPdf::class,

        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
