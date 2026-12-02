<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsRoot
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->role !== 'root') {
            abort(403, 'Solo el usuario root puede administrar los negocios.');
        }

        return $next($request);
    }
}
