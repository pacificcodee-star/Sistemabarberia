<?php

namespace App\Http\Middleware;

use App\Models\Business;
use App\Support\BusinessContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** Resuelve qué negocio se está usando y lo deja disponible para los scopes y las vistas. */
class ResolveBusinessContext
{
    public function handle(Request $request, Closure $next): Response
    {
        BusinessContext::reset();

        $business = null;
        $param = $request->route('business');

        if ($param instanceof Business) {
            $business = $param;
        } elseif (is_string($param) && $param !== '') {
            $business = Business::query()->where('slug', $param)->first();
        }

        // Al entrar con la URL corta, ese negocio queda fijado en la sesión del visitante.
        if ($business !== null && $request->routeIs('business.short') && $request->hasSession()) {
            $request->session()->put('business_id', $business->id);
        }

        if ($business === null && Auth::check() && Auth::user()->business_id) {
            $business = Business::query()->find(Auth::user()->business_id);
        }

        if ($business === null && $request->hasSession() && $request->session()->has('business_id')) {
            $business = Business::query()->find($request->session()->get('business_id'));
        }

        // El root no pertenece a ningún negocio: necesita ver y administrar todos.
        // El bypass se activa antes de cualquier consulta para que la sesión pueda recuperarlo.
        $isRoot = Auth::check() && Auth::user()->role === 'root';
        BusinessContext::setBypassed($isRoot);
        if ($isRoot && ! $request->routeIs('business.short', 'business.blocked')) {
            $business = null;
        }

        if ($business === null && ! $request->routeIs('root.*', 'health', 'login', 'login.store')) {
            $business = BusinessContext::resolveDefault();
        }

        BusinessContext::set($business);

        try {
            return $next($request);
        } finally {
            // El bypass es privilegio de esta petición; el negocio resuelto se conserva para el resto del ciclo.
            BusinessContext::setBypassed(false);
        }
    }
}
