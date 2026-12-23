<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Context;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/** Gives each request an id that appears on every log line it produces. */
class TraceRequest
{
    public function handle(Request $request, Closure $next)
    {
        $id = (string) Str::uuid();
        $start = microtime(true);
        Context::add('trace_id', $id);

        $response = $next($request);
        $response->headers->set('X-Request-Id', $id);

        Log::info('http.request', [
            'method' => $request->method(),
            'path' => $request->path(),
            'status' => $response->getStatusCode(),
            'user' => $request->user()?->id,
            'ms' => round((microtime(true) - $start) * 1000, 1),
        ]);

        return $response;
    }
}
