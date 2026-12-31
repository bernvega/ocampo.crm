<?php

use \App\Http\Middleware\CsrfDebugMiddleware;
use App\Http\Middleware\CheckPermission;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;



return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
            $middleware->alias([
                'bucket.connection' => \App\Http\Middleware\ConfigureBucketConnection::class,
                'permission' => CheckPermission::class,
        ]);        
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })    
    ->create();
