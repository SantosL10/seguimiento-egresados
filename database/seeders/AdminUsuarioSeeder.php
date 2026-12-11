<?php

namespace Database\Seeders;

use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUsuarioSeeder extends Seeder
{
    public function run(): void
    {
        $rolAdminId = DB::table('roles')->where('clave', 'administrador')->value('id');

        if (!$rolAdminId) {
            $this->command?->warn('No existe el rol "administrador" en roles; se omite AdminUsuarioSeeder.');
            return;
        }

        $correo = 'admin@ejemplo.com';
        $password = 'Admin123';

        $usuarioExistente = Usuario::where('correo', $correo)->first();

        $otrosAdminsActivos = DB::table('usuarios as u')
            ->join('roles as r', 'r.id', '=', 'u.rol_id')
            ->where('r.clave', 'administrador')
            ->where('u.activo', 1)
            ->when($usuarioExistente, fn ($q) => $q->where('u.id', '!=', $usuarioExistente->id))
            ->count();

        if ($otrosAdminsActivos >= 1) {
            $this->command?->warn('Ya existe un administrador activo; no se creó otro.');
            return;
        }

        $datos = [
            'nombre' => 'Administrador',
            'rol_id' => (int) $rolAdminId,
            'carrera_id' => null,
            'password_hash' => Hash::make($password),
            'activo' => 1,
        ];

        if ($usuarioExistente) {
            $usuarioExistente->update($datos);
        } else {
            Usuario::create($datos + ['correo' => $correo]);
        }
    }
}