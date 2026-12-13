<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function mostrar(): View
    {
        return view('auth.login');
    }

    public function iniciarSesion(Request $request): RedirectResponse
    {
        $request->merge([
            'correo' => strtolower(trim((string) $request->input('correo'))),
        ]);

        $datos = $request->validate([
            'correo' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'correo.required' => 'Ingresa tu correo institucional.',
            'correo.email' => 'Ingresa un correo electrónico válido.',
            'password.required' => 'Ingresa tu contraseña.',
        ]);

        $usuario = Usuario::where('correo', $datos['correo'])->first();

        if (!$usuario || !Hash::check($datos['password'], $usuario->password_hash)) {
            return back()
                ->withInput($request->only('correo'))
                ->withErrors([
                    'correo' => 'Las credenciales no coinciden con nuestros registros.',
                ]);
        }

        if (!$usuario->activo) {
            return back()
                ->withInput($request->only('correo'))
                ->withErrors([
                    'correo' => 'Tu cuenta se encuentra inactiva. Contacta al administrador.',
                ]);
        }

        $claveRol = DB::table('roles')
            ->where('id', $usuario->rol_id)
            ->value('clave');

        $rutaDestino = match ($claveRol) {
            'jefe_carrera' => route('encuesta.index'),
            default        => route('admin.dashboard'),
        };

        $request->session()->put('usuario_id', $usuario->id);
        $request->session()->regenerate();

        return redirect($rutaDestino);
    }

    public function cerrarSesion(Request $request): RedirectResponse
    {
        $request->session()->forget('usuario_id');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}