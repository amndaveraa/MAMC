<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        $allowed = in_array($user->role, $roles, true)
            || (in_array('admin', $roles, true) && $user->role === 'codl_admin');

        abort_unless($allowed, 403, 'Unauthorized access.');

        return $next($request);
    }
}