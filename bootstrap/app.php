<?php

use App\Http\Middleware\EnsureRole;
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
        $middleware->alias(['role' => EnsureRole::class]);

        // Webhook Xendit dikirim dari server Xendit (tanpa token CSRF); divalidasi lewat callback token
        $middleware->validateCsrfTokens(except: ['webhook/xendit']);

        // Pengguna yang sudah login diarahkan sesuai perannya
        $middleware->redirectUsersTo(fn () => auth()->user()?->isPengurus()
            ? route('admin.dashboard')
            : route('member.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
