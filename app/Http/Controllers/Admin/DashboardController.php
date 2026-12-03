<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function mostrar(): View
    {
        // Datos de ejemplo: se reemplazarán por consultas a la base de datos.
        $resumen = [
            ['titulo' => 'Egresados registrados', 'valor' => 0],
            ['titulo' => 'Sin verificar', 'valor' => 0],
            ['titulo' => 'Encuestas contestadas', 'valor' => 0],
        ];

        $pendientes = [
            ['numero_control' => '', 'nombre' => 'Nombre Apellido', 'carrera' => 'Carrera'],
            ['numero_control' => '', 'nombre' => 'Nombre Apellido', 'carrera' => 'Carrera'],
            ['numero_control' => '', 'nombre' => 'Nombre Apellido', 'carrera' => 'Carrera'],
        ];

        return view('admin.dashboard', compact('resumen', 'pendientes'));
    }
}