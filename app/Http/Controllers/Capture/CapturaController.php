<?php

namespace App\Http\Controllers\Capture;

use App\Http\Controllers\Controller;
use App\Models\Carrera;
use App\Models\SeguimientoEtapa1;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CapturaController extends Controller
{
    private const CONTEOS = [
        'sector_educativo', 'sector_primario', 'sector_secundario', 'sector_terciario',
        'institucion_publica', 'institucion_privada',
        'perfil_si', 'perfil_no', 'perfil_parcial',
        'estudiantes', 'sin_empleo', 'sin_ubicar',
    ];

    public function index(Request $request): View
    {
        $usuario = $request->user();
        $anioActual = now()->year;
        $anioSiguiente = $anioActual + 1;

        $registroActual = $this->buscarCapturaExistente($usuario->carrera_id, $anioActual);

        return view('capture.index', [
            'carreras' => $this->carrerasDelUsuario($request),
            'anioActual' => $anioActual,
            'anioSiguiente' => $anioSiguiente,
            'yaCapturo' => $registroActual !== null,
            'registroActual' => $registroActual,
        ]);
    }

    public function guardar(Request $request): RedirectResponse
    {
        $usuario = $request->user();
        $anioActual = now()->year;
        $anioMaximo = $anioActual + 1;

        $reglas = [
            'carrera_id' => ['required', 'integer', Rule::in(array_filter([$usuario->carrera_id]))],
            'anio' => ['required', 'integer', "between:2000,{$anioMaximo}"],
            'plan' => ['required', Rule::in(['2004', '2010'])],
            'nivel' => ['required', Rule::in(['Licenciatura', 'Posgrado'])],
        ];

        foreach (self::CONTEOS as $campo) {
            $reglas[$campo] = ['required', 'integer', 'min:0', 'max:100000'];
        }

        $datos = $request->validate($reglas, [
            'required' => 'El campo :attribute es obligatorio.',
            'integer' => 'El campo :attribute debe ser un número entero.',
            'min' => 'El campo :attribute no puede ser negativo.',
            'max' => 'El campo :attribute es demasiado grande.',
            'between' => 'El campo :attribute debe estar entre :min y :max.',
            'in' => 'El valor de :attribute no es válido.',
        ], [
            'carrera_id' => 'programa',
            'anio' => 'año de seguimiento',
            'sector_educativo' => 'sector educativo',
            'sector_primario' => 'sector primario',
            'sector_secundario' => 'sector secundario',
            'sector_terciario' => 'sector terciario',
            'institucion_publica' => 'institución pública',
            'institucion_privada' => 'institución privada',
            'perfil_si' => 'perfil (sí)',
            'perfil_no' => 'perfil (no)',
            'perfil_parcial' => 'perfil (parcial)',
            'sin_empleo' => 'sin empleo',
            'sin_ubicar' => 'sin ubicar',
        ]);

        // Bloqueo en backend: si ya existe captura para esta carrera y año, no se permite volver a guardar
        if ($this->buscarCapturaExistente((int) $datos['carrera_id'], (int) $datos['anio']) !== null) {
            return redirect()
                ->route('encuesta.index')
                ->withErrors([
                    'captura_bloqueada' => "Los datos de seguimiento del año {$datos['anio']} ya fueron registrados para este programa. La captura permanece bloqueada hasta el siguiente ciclo.",
                ]);
        }

        // Cada ubicado se clasifica en sector, institución y perfil: las tres sumas deben coincidir
        $porSector = $datos['sector_educativo'] + $datos['sector_primario']
            + $datos['sector_secundario'] + $datos['sector_terciario'];
        $porInstitucion = $datos['institucion_publica'] + $datos['institucion_privada'];
        $porPerfil = $datos['perfil_si'] + $datos['perfil_no'] + $datos['perfil_parcial'];

        if ($porSector !== $porInstitucion || $porSector !== $porPerfil) {
            return back()->withInput()->withErrors([
                'conteos' => "Los ubicados no coinciden: sector suma {$porSector}, "
                    . "institución {$porInstitucion} y perfil {$porPerfil}. Las tres sumas deben ser iguales.",
            ]);
        }

        $registro = new SeguimientoEtapa1();
        $registro->fill($datos);
        $registro->capturado_por = $usuario->id;
        $registro->save();

        return redirect()
            ->route('encuesta.index')
            ->with('exito', 'Registro guardado correctamente. La captura para este ciclo ha quedado cerrada.');
    }

    private function buscarCapturaExistente(?int $carreraId, int $anio): ?SeguimientoEtapa1
    {
        if (!$carreraId) {
            return null;
        }

        return SeguimientoEtapa1::query()
            ->where('carrera_id', $carreraId)
            ->where('anio', $anio)
            ->first();
    }

    private function carrerasDelUsuario(Request $request): Collection
    {
        // El jefe de carrera solo captura la carrera que tiene asignada
        return Carrera::query()
            ->where('id', $request->user()->carrera_id)
            ->get(['id', 'clave', 'nombre']);
    }
}