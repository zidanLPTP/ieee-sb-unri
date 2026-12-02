<?php

use App\Http\Middleware\AturBahasa;
use App\Http\Middleware\CacheHalamanPublik;
use App\Http\Middleware\HeaderKeamananHttp;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(HeaderKeamananHttp::class);

        $middleware->alias([
            'atur.bahasa' => AturBahasa::class,
            'cache.publik' => CacheHalamanPublik::class,
        ]);

        $middleware->redirectGuestsTo(fn () => route('admin.masuk'));
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
