<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EstadisticaController extends Controller
{
    public function index(Request $request)
    {
        $carreras = [
            'Ingeniería en Gestión Empresarial',
            'Arquitectura',
            'Ingeniería Electromecánica',
            'Gastronomía',
            'Ingeniería en Industrias Alimentarias',
            'Ingeniería en Sistemas Computacionales',
            'Ingeniería Industrial',
            'Licenciatura en Administración',
        ];

        $resumen = [
            'total_egresados' => 0,
            'ubicados' => 0,
            'sin_ubicar' => 0,
            'estudiantes' => 0,
            'sin_empleo' => 0,
        ];

        $filas = [
            [
                'programa' => 'Ingeniería en Gestión Empresarial',
                'plan' => '2004',
                'ubicados' => 0,
                'sin_ubicar' => 0,
                'estudiantes' => 0,
                'sin_empleo' => 0,
                'total' => 0,
            ],
            [
                'programa' => 'Arquitectura',
                'plan' => '2004',
                'ubicados' => 0,
                'sin_ubicar' => 0,
                'estudiantes' => 0,
                'sin_empleo' => 0,
                'total' => 0,
            ],
            [
                'programa' => 'Ingeniería en Sistemas Computacionales',
                'plan' => '2010',
                'ubicados' => 0,
                'sin_ubicar' => 0,
                'estudiantes' => 0,
                'sin_empleo' => 0,
                'total' => 0,
            ],
            [
                'programa' => 'Ingeniería Industrial',
                'plan' => '2010',
                'ubicados' => 0,
                'sin_ubicar' => 0,
                'estudiantes' => 0,
                'sin_empleo' => 0,
                'total' => 0,
            ],
        ];

        return view('admin.estadisticas.index', compact('carreras', 'resumen', 'filas'));
    }
}