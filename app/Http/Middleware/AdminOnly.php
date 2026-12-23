<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminOnly
{
    public function handle(Request $request, Closure $next)
    {
        if (! $request->user()?->isAdmin()) {
            Log::warning('access.denied', ['user' => $request->user()?->id, 'path' => $request->path()]);
            abort(403, 'Admins only.');
        }

        return $next($request);
    }
}
