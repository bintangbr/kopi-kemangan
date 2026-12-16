<?php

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
        $middleware->alias(['role' => \App\Http\Middleware\CekRole::class]);

        // Webhook Xendit dikirim dari server Xendit, jadi tanpa token CSRF (diganti x-callback-token)
        $middleware->validateCsrfTokens(except: ['xendit/webhook']);

        // Halaman member diarahkan ke login member, sisanya ke login admin
        $middleware->redirectGuestsTo(fn (Request $request) => $request->routeIs('akun', 'pesan.*', 'bayar', 'keluar')
            ? route('masuk') : route('admin-login'));
        $middleware->redirectUsersTo(fn (Request $request) => $request->routeIs('masuk', 'masuk.*', 'daftar', 'daftar.*')
            ? route('akun') : route('admin-dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
