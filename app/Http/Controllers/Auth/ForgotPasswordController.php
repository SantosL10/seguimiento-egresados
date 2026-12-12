<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ForgotPasswordController extends Controller
{
    public function mostrar(): View
    {
        return view('auth.forgot-password');
    }

    public function enviarCodigo(Request $request): RedirectResponse
    {
        $request->merge([
            'correo' => strtolower(trim((string) $request->input('correo'))),
        ]);

        $datos = $request->validate([
            'correo' => ['required', 'string', 'email', 'max:120'],
        ], [
            'correo.required' => 'Ingresa tu correo.',
            'correo.email' => 'Ingresa un correo válido.',
        ]);

        $usuario = Usuario::where('correo', $datos['correo'])->first();

        if ($usuario) {
            $codigoPlano = (string) random_int(100000, 999999);
            $ahora = Carbon::now();

            DB::table('codigo_verificacion')
                ->where('correo', $datos['correo'])
                ->where('usado', 0)
                ->update(['usado' => 1]);

            DB::table('codigo_verificacion')->insert([
                'usuario_id' => $usuario->id,
                'correo' => $datos['correo'],
                'codigo' => hash('sha256', $codigoPlano),
                'expira_en' => $ahora->copy()->addMinutes(15),
                'usado' => 0,
                'creado_en' => $ahora,
            ]);

            Mail::raw(
                "Hola {$usuario->nombre},\n\n"
                . "Tu código de verificación para restablecer tu contraseña es:\n\n"
                . "{$codigoPlano}\n\n"
                . "Vigencia: 15 minutos.\n"
                . "Si no solicitaste este cambio, ignora este correo.",
                function ($mensaje) use ($usuario) {
                    $mensaje->to($usuario->correo)
                        ->subject('Código de recuperación - Seguimiento de egresados');
                }
            );
        }

        return redirect()
            ->route('password.reset', ['correo' => $datos['correo']])
            ->with('status', 'Si el correo está registrado, enviamos un código de 6 dígitos (vigente por 15 minutos).');
    }

    public function mostrarRestablecer(Request $request): View
    {
        return view('auth.reset-password', [
            'correo' => strtolower(trim((string) $request->query('correo', ''))),
        ]);
    }

    public function actualizarContrasena(Request $request): RedirectResponse
    {
        $request->merge([
            'correo' => strtolower(trim((string) $request->input('correo'))),
            'codigo' => trim((string) $request->input('codigo')),
        ]);

        $datos = $request->validate([
            'correo' => ['required', 'string', 'email', 'max:120'],
            'codigo' => ['required', 'string', 'digits:6'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'correo.required' => 'Ingresa tu correo.',
            'correo.email' => 'Ingresa un correo válido.',
            'codigo.required' => 'Ingresa el código de verificación.',
            'codigo.digits' => 'El código debe tener 6 dígitos.',
            'password.required' => 'Ingresa tu nueva contraseña.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $registro = DB::table('codigo_verificacion')
            ->where('correo', $datos['correo'])
            ->where('usado', 0)
            ->orderByDesc('id')
            ->first();

        if (
            !$registro ||
            !hash_equals($registro->codigo, hash('sha256', $datos['codigo'])) ||
            Carbon::now()->gt(Carbon::parse($registro->expira_en))
        ) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['codigo' => 'El código es inválido, ya fue usado o expiró.']);
        }

        $usuario = Usuario::where('correo', $datos['correo'])->first();

        if (!$usuario) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['correo' => 'No se encontró una cuenta asociada a este correo.']);
        }

        DB::transaction(function () use ($usuario, $registro, $datos) {
            $usuario->update([
                'password_hash' => Hash::make($datos['password']),
            ]);

            DB::table('codigo_verificacion')
                ->where('id', $registro->id)
                ->update(['usado' => 1]);
        });

        return redirect()
            ->route('login')
            ->with('status', 'Contraseña actualizada correctamente. Ya puedes iniciar sesión.');
    }
}