<?php

use App\Http\Middleware\HandleInertiaRequests;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        // Trust Traefik and the internal reverse-proxy chain.
        $middleware->trustProxies(
            at: '*',
            headers: Request::HEADER_X_FORWARDED_FOR |
                Request::HEADER_X_FORWARDED_HOST |
                Request::HEADER_X_FORWARDED_PORT |
                Request::HEADER_X_FORWARDED_PROTO
        );

        // Accept only your application domains.
        $middleware->trustHosts(
            at: fn() => [
                '^' . preg_quote(config('domain.public'), '/') . '$',
                '^' . preg_quote(config('domain.admin'), '/') . '$',
            ],
            subdomains: false
        );

        $middleware->web(append: [
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);
        $middleware->alias([
            'ensureAdminAuth' => \App\Http\Middleware\Auth\EnsureAdminAuthenticated::class,
            'ensureAuth' => \App\Http\Middleware\Auth\EnsureAuthenticated::class,
            'ensureNotAuth' => \App\Http\Middleware\Auth\EnsureNotAuthenticated::class,
            'adminAuth' => \App\Http\Middleware\Admin\AuthAdmin::class,
            'guestUser' => \App\Http\Middleware\Admin\GuestUser::class,
            'accountAccess' => \App\Http\Middleware\Admin\AccountAccess::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
