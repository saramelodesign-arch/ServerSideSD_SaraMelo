<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class admin
{
    public function handle(Request $request, Closure $next)
    {
        // se não estiver autenticado
        if (!Auth::check()) {
            return redirect('/login');
        }

        // se não for administrador
        if (Auth::user()->user_type != 1) {
            return redirect('/home');
        }

        return $next($request);
    }
}
