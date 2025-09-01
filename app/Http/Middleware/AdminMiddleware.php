<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Closure;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next, string ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                // Si el usuario es 'profesor', lo redirige al dashboard de administrador.
                if (Auth::user()->role === 'profesor') {
                    return redirect()->route('admin.dashboard');
                }
                
                // Si el usuario no es 'profesor', lo redirige al dashboard por defecto (el del alumno).
                return redirect(RouteServiceProvider::HOME);
            }
        }

        return $next($request);
    }
}