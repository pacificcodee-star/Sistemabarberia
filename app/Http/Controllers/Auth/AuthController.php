<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\User;
use App\Support\AuditLog;
use App\Support\BusinessContext;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->isRoot() ? 'root.dashboard' : 'dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // El root entra con el usuario "root" (o con el correo configurado); el resto usa su correo.
        $identifier = Str::lower(trim($credentials['email']));
        if ($identifier === 'root') {
            $identifier = Str::lower((string) config('business.root.email', 'root'));
        }

        // Contra fuerza bruta: 5 intentos fallidos por usuario + IP; después se espera.
        $throttleKey = 'login:'.$identifier.'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            Log::warning('auth.login_bloqueado', ['ip' => $request->ip()]);

            return back()
                ->withErrors(['email' => 'Demasiados intentos. Espera '.RateLimiter::availableIn($throttleKey).' segundos e inténtalo de nuevo.'])
                ->onlyInput('email');
        }

        // Se busca sin el filtro por negocio: el root no pertenece a ninguno y el correo se valida con hash.
        $user = User::withoutGlobalScopes()
            ->whereRaw('LOWER(email) = ?', [$identifier])
            ->first();

        if (! $user || ! $user->active || ! Hash::check($credentials['password'], $user->password)) {
            RateLimiter::hit($throttleKey, 60);
            Log::notice('auth.login_fallido', ['ip' => $request->ip()]);

            return back()
                ->withErrors(['email' => 'El usuario o la contraseña no son correctos.'])
                ->onlyInput('email');
        }

        if ($user->isRoot()) {
            RateLimiter::clear($throttleKey);
            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();
            AuditLog::record('auth.ingreso', $user);

            return redirect()->intended(route('root.dashboard'));
        }

        $business = Business::query()->find($user->business_id);
        if ($user->role !== 'admin' || $business === null || $business->isExpired()) {
            RateLimiter::hit($throttleKey, 60);

            if ($business !== null && $business->isExpired()) {
                return redirect()->route('business.blocked', ['business' => $business->slug]);
            }

            return back()
                ->withErrors(['email' => 'El usuario o la contraseña no son correctos.'])
                ->onlyInput('email');
        }

        RateLimiter::clear($throttleKey);
        BusinessContext::set($business);
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        AuditLog::record('auth.ingreso', $user);

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
