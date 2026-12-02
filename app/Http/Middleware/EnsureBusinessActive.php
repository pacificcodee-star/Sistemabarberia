<?php

namespace App\Http\Middleware;

use App\Models\Business;
use App\Support\BusinessContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** Bloquea el panel y las reservas públicas cuando la membresía venció o el root desactivó el negocio. */
class EnsureBusinessActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $business = BusinessContext::current();

        if ($business === null
            || ! $business->isExpired()
            || $request->routeIs('root.*', 'business.blocked', 'business.qr', 'business.qr.legacy', 'logout', 'health')) {
            return $next($request);
        }

        $user = Auth::user();
        if ($user !== null && $user->role === 'root') {
            return $next($request);
        }

        if ($user !== null) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Este negocio no está disponible en este momento. Comunícate con soporte para renovar la membresía.',
                'business' => $business->name,
                'support' => config('business.support'),
            ], 403)->header('Cache-Control', 'no-store');
        }

        return redirect()->route('business.blocked', ['business' => $business->slug])
            ->header('Cache-Control', 'no-store');
    }
}
