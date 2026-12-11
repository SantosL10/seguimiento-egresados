<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function mostrar(): View
    {
        $rolesCatalogo = DB::table('roles')->orderBy('id')->get();
        $rolesAltaCatalogo = $rolesCatalogo
            ->where('clave', '!=', 'administrador')
            ->values();
        $carrerasCatalogo = DB::table('carreras')->orderBy('nombre')->get();

        $totalAdminsActivos = DB::table('usuarios as u')
            ->join('roles as r', 'r.id', '=', 'u.rol_id')
            ->where('r.clave', 'administrador')
            ->where('u.activo', 1)
            ->count();

        $filas = DB::table('usuarios as u')
            ->join('roles as r', 'r.id', '=', 'u.rol_id')
            ->leftJoin('carreras as c', 'c.id', '=', 'u.carrera_id')
            ->select([
                'u.id',
                'u.nombre',
                'u.correo',
                'u.rol_id',
                'u.carrera_id',
                'u.activo',
                'r.clave as rol_clave',
                'r.nombre as rol_nombre',
                'c.nombre as carrera_nombre',
            ])
            ->orderBy('u.id')
            ->get();

        $usuarios = $filas->map(function ($fila) use ($totalAdminsActivos) {
            $esUltimoAdminActivo = $fila->rol_clave === 'administrador'
                && (int) $fila->activo === 1
                && $totalAdminsActivos <= 1;

            return [
                'id' => $fila->id,
                'nombre' => $fila->nombre,
                'correo' => $fila->correo,
                'rol_id' => $fila->rol_id,
                'rol_clave' => $fila->rol_clave,
                'rol' => $fila->rol_nombre,
                'carrera_id' => $fila->carrera_id,
                'carrera' => $fila->rol_clave === 'jefe_carrera'
                    ? ($fila->carrera_nombre ?? 'Sin carrera asignada')
                    : 'Todas las carreras',
                'estado' => (int) $fila->activo === 1 ? 'Activo' : 'Inactivo',
                'es_admin_unico' => $esUltimoAdminActivo,
            ];
        })->all();

        $roles = $rolesCatalogo->pluck('nombre')->all();
        $estados = ['Activo', 'Inactivo'];

        return view('admin.usuarios.index', compact(
            'usuarios',
            'roles',
            'estados',
            'rolesCatalogo',
            'rolesAltaCatalogo',
            'carrerasCatalogo'
        ));
    }

    public function guardar(Request $request): RedirectResponse
    {
        $request->merge([
            'nombre' => trim((string) $request->input('nombre')),
            'correo' => strtolower(trim((string) $request->input('correo'))),
        ]);

        $rolesPermitidosIds = DB::table('roles')
            ->whereIn('clave', ['jefe_carrera', 'usuario_estandar'])
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $rolJefeId = (int) DB::table('roles')->where('clave', 'jefe_carrera')->value('id');

        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'correo' => ['required', 'email', 'max:120', Rule::unique('usuarios', 'correo')],
            'rol_id' => ['required', 'integer', Rule::in($rolesPermitidosIds)],
            'carrera_id' => [
                Rule::requiredIf(fn () => (int) $request->input('rol_id') === $rolJefeId),
                'nullable',
                'integer',
                Rule::exists('carreras', 'id'),
            ],
            'password' => ['required', 'string', 'min:8', 'max:100'],
        ]);

        $carreraId = ((int) $datos['rol_id'] === $rolJefeId)
            ? (int) $datos['carrera_id']
            : null;

        Usuario::create([
            'nombre' => $datos['nombre'],
            'correo' => $datos['correo'],
            'rol_id' => (int) $datos['rol_id'],
            'carrera_id' => $carreraId,
            'password_hash' => Hash::make($datos['password']),
            'activo' => 1,
        ]);

        return redirect()
            ->route('admin.usuarios.index')
            ->with('exito', 'Usuario registrado correctamente.');
    }

    public function actualizar(Request $request, int $id): RedirectResponse
    {
        $usuario = Usuario::findOrFail($id);

        $request->merge([
            'nombre' => trim((string) $request->input('nombre')),
            'correo' => strtolower(trim((string) $request->input('correo'))),
        ]);

        $rolAdminId = (int) DB::table('roles')->where('clave', 'administrador')->value('id');
        $esAdminActual = (int) $usuario->rol_id === $rolAdminId;

        $rolesPermitidosIds = $esAdminActual
            ? [$rolAdminId]
            : DB::table('roles')
                ->whereIn('clave', ['jefe_carrera', 'usuario_estandar'])
                ->pluck('id')
                ->map(fn ($idRol) => (int) $idRol)
                ->all();

        $rolJefeId = (int) DB::table('roles')->where('clave', 'jefe_carrera')->value('id');

        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'correo' => [
                'required',
                'email',
                'max:120',
                Rule::unique('usuarios', 'correo')->ignore($usuario->id),
            ],
            'rol_id' => ['required', 'integer', Rule::in($rolesPermitidosIds)],
            'carrera_id' => [
                Rule::requiredIf(fn () => (int) $request->input('rol_id') === $rolJefeId),
                'nullable',
                'integer',
                Rule::exists('carreras', 'id'),
            ],
            'password' => ['nullable', 'string', 'min:8', 'max:100'],
        ], [
            'rol_id.in' => $esAdminActual
                ? 'No se puede cambiar el rol de un usuario administrador.'
                : 'El rol seleccionado no es válido.',
        ]);

        $rolFinalId = $esAdminActual ? $rolAdminId : (int) $datos['rol_id'];
        $carreraId = ((int) $rolFinalId === $rolJefeId)
            ? (int) $datos['carrera_id']
            : null;

        $payload = [
            'nombre' => $datos['nombre'],
            'correo' => $datos['correo'],
            'rol_id' => $rolFinalId,
            'carrera_id' => $carreraId,
        ];

        if (!empty($datos['password'])) {
            $payload['password_hash'] = Hash::make($datos['password']);
        }

        $usuario->update($payload);

        return redirect()
            ->route('admin.usuarios.index')
            ->with('exito', 'Usuario actualizado correctamente.');
    }

    public function cambiarEstado(int $id): RedirectResponse
    {
        $usuario = Usuario::findOrFail($id);

        if (Auth::check() && (int) Auth::id() === (int) $usuario->id && (int) $usuario->activo === 1) {
            return redirect()
                ->route('admin.usuarios.index')
                ->with('error', 'No puedes dar de baja tu propio usuario mientras tienes sesión activa.');
        }

        $esAdmin = DB::table('roles')->where('id', $usuario->rol_id)->value('clave') === 'administrador';
        if ($esAdmin && (int) $usuario->activo === 1) {
            $adminsActivos = DB::table('usuarios as u')
                ->join('roles as r', 'r.id', '=', 'u.rol_id')
                ->where('r.clave', 'administrador')
                ->where('u.activo', 1)
                ->count();

            if ($adminsActivos <= 1) {
                return redirect()
                    ->route('admin.usuarios.index')
                    ->with('error', 'Debe permanecer al menos un administrador activo en el sistema.');
            }
        }

        $nuevoEstado = (int) $usuario->activo === 1 ? 0 : 1;
        $usuario->update(['activo' => $nuevoEstado]);

        $mensaje = $nuevoEstado === 1
            ? 'Usuario reactivado correctamente.'
            : 'Usuario dado de baja correctamente.';

        return redirect()
            ->route('admin.usuarios.index')
            ->with('exito', $mensaje);
    }
}