<?php

namespace App\Http\Middleware;

use App\Models\Usuario;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class VerificarRol
{
    public function handle(Request $request, Closure $next, string ...$rolesPermitidos): Response
    {
        $usuarioId = $request->session()->get('usuario_id');

        if (!$usuarioId) {
            return redirect()->route('login');
        }

        $usuario = Usuario::find($usuarioId);

        if (!$usuario) {
            $request->session()->forget('usuario_id');
            return redirect()->route('login');
        }

        if ((int) ($usuario->activo ?? 1) !== 1) {
            abort(403, 'Tu cuenta está inactiva.');
        }

        $request->setUserResolver(fn () => $usuario);

        if (!empty($rolesPermitidos)) {
            $claveRol = DB::table('roles')
                ->where('id', $usuario->rol_id)
                ->value('clave');

            if (!$claveRol || !in_array($claveRol, $rolesPermitidos, true)) {
                abort(403, 'No tienes permisos para acceder a este módulo.');
            }
        }

        return $next($request);
    }
}