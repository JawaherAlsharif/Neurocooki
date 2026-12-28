<?php

use App\Http\Middleware\CustomersOnly;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: fn () => Route::group([], base_path('routes/ops.php')),
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // behind Vercel's proxy, so links and redirects stay on https
        if (env('TRUST_PROXIES')) {
            $middleware->trustProxies(at: '*');
        }
        $middleware->web(append: [
            SetLocale::class,
        ]);
        $middleware->alias(['admin' => EnsureAdmin::class, 'customer' => CustomersOnly::class]);
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn ($request) => $request->user()?->is_admin ? $request->user()->adminHome() : route('account.orders'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
