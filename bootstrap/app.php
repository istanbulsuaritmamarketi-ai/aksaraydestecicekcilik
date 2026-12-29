<?php

use App\Http\Middleware\EnsureUserRole;
use App\Http\Middleware\GuestPageCache;
use App\Http\Middleware\SatisKapaliyken;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => EnsureUserRole::class,
        ]);

        $middleware->web(append: [
            SecurityHeaders::class,
            GuestPageCache::class,
            SatisKapaliyken::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            'odeme/paytr/callback',
        ]);

        $middleware->redirectGuestsTo(fn (Request $request) => route('login'));
        $middleware->redirectUsersTo(fn (Request $request) => $request->user()
            ? route($request->user()->homeRoute())
            : route('home'));
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // 419 CSRF Zırhı: Kullanıcı asla ham beyaz 419 ekranına düşmez
        $handle419 = function (Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Oturum süresi doldu, lütfen sayfayı yenileyip tekrar deneyin.',
                ], 419);
            }

            if ($request->user()) {
                return redirect()->route($request->user()->homeRoute());
            }

            return redirect()
                ->route('login')
                ->with('status', 'Güvenlik oturumu yenilendi, lütfen tekrar deneyin.');
        };

        $exceptions->render(function (TokenMismatchException $e, Request $request) use ($handle419) {
            return $handle419($request);
        });

        $exceptions->render(function (HttpException $e, Request $request) use ($handle419) {
            if ($e->getStatusCode() === 419) {
                return $handle419($request);
            }

            return null;
        });
    })->create();
