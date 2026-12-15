<?php

namespace App\Http\Controllers\Admin;

use App\Services\ReporteEtapa1;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Http\Controllers\Controller;
use App\Models\Carrera;
use App\Models\SeguimientoEtapa1;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EstadisticaController extends Controller
{
    public function index(Request $request): View
    {
        $carreras = Carrera::orderBy('nombre')->get(['id', 'nombre']);

        $planes = collect(['2004', '2010'])
            ->merge(SeguimientoEtapa1::query()->distinct()->pluck('plan'))
            ->unique()
            ->sort()
            ->values();

        // Último año capturado de cada combinación programa + plan + nivel
        $registros = SeguimientoEtapa1::ultimos(
            $request->integer('carrera') ?: null,
            $request->string('plan')->toString() ?: null
        );

        $columnas = [
            'sector_educativo', 'sector_primario', 'sector_secundario', 'sector_terciario',
            'institucion_publica', 'institucion_privada',
            'perfil_si', 'perfil_no', 'perfil_parcial',
        ];

        $filas = $registros->map(function ($r) use ($columnas) {
            $fila = [
                'plan' => $r->plan,
                'programa' => mb_strtoupper($r->carrera->nombre)
                    . ($r->carrera->clave ? '-' . $r->carrera->clave : ''),
                'nivel' => $r->nivel,
                'anio' => $r->anio,
            ];

            foreach ($columnas as $columna) {
                $fila[$columna] = $r->{$columna};
            }

            return $fila;
        })->all();

        $totales = collect($columnas)
            ->mapWithKeys(fn ($columna) => [$columna => $registros->sum($columna)])
            ->all();

        $resumen = [
            'total_egresados' => $registros->sum('total_egresados'),
            'ubicados' => $registros->sum('total_en_sector'),
            'sin_ubicar' => $registros->sum('sin_ubicar'),
            'estudiantes' => $registros->sum('estudiantes'),
            'sin_empleo' => $registros->sum('sin_empleo'),
        ];

        return view('admin.estadisticas.index', [
            'carreras' => $carreras,
            'planes' => $planes,
            'columnas' => $columnas,
            'filas' => $filas,
            'totales' => $totales,
            'totalSeguimiento' => $registros->sum('total_en_sector'),
            'resumen' => $resumen,
        ]);
        
    }
   public function exportar(Request $request, ReporteEtapa1 $reporte): StreamedResponse|RedirectResponse
    {
        $registros = SeguimientoEtapa1::ultimos(
            $request->integer('carrera') ?: null,
            $request->string('plan')->toString() ?: null
        );

        if ($registros->isEmpty()) {
            return redirect()
                ->route('admin.estadisticas.index')
                ->with('error', 'No hay información para exportar con esos filtros.');
        }

        return $reporte->descargar($registros);
    }   
  

}