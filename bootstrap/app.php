<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        // Tamu yang membuka halaman wajib login:
        // area administrator -> login administrator, selain itu -> login pelanggan
        $middleware->redirectGuestsTo(function (Request $request) {
            return ($request->routeIs('administrator.*') || $request->is('putriayurentbike/administrator*'))
                ? route('administrator.login')
                : route('pelanggan.auth.login');
        });

        // Pelanggan yang sudah login membuka halaman khusus tamu (login/register)
        $middleware->redirectUsersTo(fn (Request $request) => route('beranda'));

        $middleware->validateCsrfTokens(except: ['xendit/webhook']);
        $middleware->appendToGroup('web', \App\Http\Middleware\JalankanPengingatSewa::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();