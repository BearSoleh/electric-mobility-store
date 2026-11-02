<?php

use App\Http\Middleware\EnsureCustomer;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\StartLockedSession;
use App\Support\CheckoutDestination;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\Middleware\StartSession;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(replace: [StartSession::class => StartLockedSession::class]);
        $middleware->alias(['admin' => EnsureUserIsAdmin::class, 'customer' => EnsureCustomer::class]);
        $middleware->redirectGuestsTo(function (Request $request): string {
            CheckoutDestination::remember($request);

            return $request->is('admin*') ? route('admin.login') : route('login');
        });
        $middleware->redirectUsersTo(fn (Request $request) => $request->user()?->isAdmin() ? route('admin.dashboard') : route('account'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(fn (LockTimeoutException $e, Request $request) => response()->view('errors.503', [], 503)->header('Retry-After', '10'));
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
