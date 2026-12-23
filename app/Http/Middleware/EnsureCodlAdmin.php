<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCodlAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isCodlAdmin()) {
            abort(403, 'Access denied. Only CODL Admin accounts can access this page.');
        }

        return $next($request);
    }
}