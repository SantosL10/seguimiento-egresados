<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class EgresadoController extends Controller
{
    public function mostrar(): View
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

        $egresados = [
            [
                'no_control' => '19240108',
                'nombre' => 'Valeria Mendoza Castro',
                'carrera' => 'Ingeniería en Sistemas Computacionales',
                'situacion_laboral' => 'Ubicado',
                'verificado' => true,
            ],
            [
                'no_control' => '20240214',
                'nombre' => 'Carlos Alberto Ríos Vega',
                'carrera' => 'Ingeniería Industrial',
                'situacion_laboral' => 'Sin empleo',
                'verificado' => false,
            ],
            [
                'no_control' => '18240053',
                'nombre' => 'Fernanda Lizeth Camacho Cruz',
                'carrera' => 'Ingeniería en Gestión Empresarial',
                'situacion_laboral' => 'Estudia',
                'verificado' => true,
            ],
            [
                'no_control' => '21240319',
                'nombre' => 'Diego Alejandro Núñez Solís',
                'carrera' => 'Arquitectura',
                'situacion_laboral' => 'Sin ubicar',
                'verificado' => false,
            ],
        ];

        return view('admin.egresados.index', [
            'carreras' => $carreras,
            'egresados' => $egresados,
        ]);
    }
}