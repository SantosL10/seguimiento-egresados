<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class VerificarRol
{
    public function handle(Request $request, Closure $next, string ...$rolesPermitidos): Response
    {
        $usuario = $request->user();

        if (!$usuario) {
            return redirect()->route('login');
        }

        if ((int) ($usuario->activo ?? 1) !== 1) {
            abort(403, 'Tu cuenta está inactiva.');
        }

        $claveRol = DB::table('roles')
            ->where('id', $usuario->rol_id)
            ->value('clave');

        if (!$claveRol || !in_array($claveRol, $rolesPermitidos, true)) {
            abort(403, 'No tienes permisos para acceder a este módulo.');
        }

        return $next($request);
    }
}