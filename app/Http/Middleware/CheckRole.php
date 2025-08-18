<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
   /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        // Verifica si el usuario está autenticado y si tiene el rol correcto
        if (Auth::check() && $request->user()->hasRole($role)) {
            return $next($request);// Si tiene el rol, permite continuar con la solicitud
        }

        // Si el usuario no tiene el rol, redirige a una página de error o a otra ruta
        return redirect('/')->with('error', 'No tienes permiso para acceder a esta página.');
    }
}
