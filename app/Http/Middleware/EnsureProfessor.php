<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class EnsureProfessor
{
    public function handle($request, Closure $next)
    {
        if (!Auth::check() || Auth::user()->role !== 'profesor') {
            abort(403); // o return redirect()->route('dashboard');
        }
        return $next($request);
    }
}
