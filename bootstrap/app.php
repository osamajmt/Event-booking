<?php

use App\Exceptions\BusinessException;
use App\Http\Middleware\AdminOnly;
use App\Http\Middleware\ApiTokenAuth;
use App\Http\Middleware\TraceRequest;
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
        $middleware->append(TraceRequest::class);
        $middleware->alias(['admin' => AdminOnly::class, 'api.token' => ApiTokenAuth::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->dontReport(BusinessException::class);
        $exceptions->shouldRenderJsonWhen(fn (Request $r) => $r->is('api/*') || $r->expectsJson());
        $exceptions->render(function (BusinessException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json(['message' => $e->getMessage()], $e->status);
            }
            if ($e->status === 403) {
                abort(403, $e->getMessage());
            }

            return back()->withInput()->with('error', $e->getMessage());
        });
    })->create();
