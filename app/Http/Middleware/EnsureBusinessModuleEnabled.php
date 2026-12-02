<?php

namespace App\Http\Middleware;

use App\Support\BusinessContext;
use App\Support\BusinessModules;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Bloquea las rutas del panel que no están incluidas en la membresía del negocio. */
class EnsureBusinessModuleEnabled
{
    public function handle(Request $request, Closure $next): Response
    {
        $business = BusinessContext::current();
        $routeName = $request->route()?->getName();
        $module = $routeName !== null ? BusinessModules::moduleForRoute($routeName) : null;

        if ($business !== null && $module !== null && ! $business->hasModule($module)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Este módulo no está incluido en tu membresía.'], 403);
            }

            abort(403, 'Este módulo no está incluido en tu membresía.');
        }

        return $next($request);
    }
}
