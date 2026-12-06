<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function mostrar(): View
    {
        // Datos de ejemplo para maquetado frontend; se sustituirán por consultas a BD.
        $usuarios = [
            [
                'id' => 1,
                'nombre' => 'Carlos Mendoza Ruiz',
                'correo' => 'admin@itscc.edu.mx',
                'rol' => 'Administrador',
                'carrera' => 'Todas las carreras',
                'estado' => 'Activo',
                'es_admin_unico' => true,
            ],
            [
                'id' => 2,
                'nombre' => 'Juan Francisco Salmeron Delgado',
                'correo' => 'sistemas.jefatura@itscc.edu.mx',
                'rol' => 'Jefe de carrera',
                'carrera' => 'Ing. en Sistemas Computacionales',
                'estado' => 'Activo',
                'es_admin_unico' => false,
            ],
            [
                'id' => 3,
                'nombre' => 'Roberto Navarro Díaz',
                'correo' => 'industrial.jefatura@itscc.edu.mx',
                'rol' => 'Jefe de carrera',
                'carrera' => 'Ing. Industrial',
                'estado' => 'Activo',
                'es_admin_unico' => false,
            ],
        ];

        $roles = [
            'Administrador',
            'Jefe de carrera',
        ];

        $estados = [
            'Activo',
            'Inactivo',
        ];

        return view('admin.usuarios.index', compact('usuarios', 'roles', 'estados'));
    }
}