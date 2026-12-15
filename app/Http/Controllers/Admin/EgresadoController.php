<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Carrera;
use App\Models\Egresado;
use App\Models\Ubicacion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EgresadoController extends Controller
{
    private const CAMPOS_UBICACION = [
        'situacion', 'sector', 'tipo_institucion', 'relacion_perfil', 'empresa_cargo',
    ];

    public function mostrar(Request $request): View
    {
        $carreras = Carrera::orderBy('nombre')->get(['id', 'clave', 'nombre']);

        $egresados = Egresado::query()
            ->with(['carrera:id,nombre', 'ubicacionActual'])
            ->buscar($request->query('buscar'))
            ->when(
                $request->filled('carrera'),
                fn ($q) => $q->where('carrera_id', $request->integer('carrera'))
            )
            ->orderBy('nombre')
            ->paginate(15)
            ->withQueryString();

        return view('admin.egresados.index', [
            'carreras' => $carreras,
            'egresados' => $egresados,
            'sexos' => Egresado::SEXOS,
            'estadosCiviles' => Egresado::ESTADOS_CIVILES,
            'situaciones' => Ubicacion::SITUACIONES,
            'sectores' => Ubicacion::SECTORES,
            'instituciones' => Ubicacion::INSTITUCIONES,
            'perfiles' => Ubicacion::PERFILES,
            'especialidades' => $carreras->mapWithKeys(fn ($c) => [
                $c->id => config('especialidades.' . Str::before((string) $c->clave, '-'), []),
            ])->all(),
        ]);
    }

    public function guardar(Request $request): RedirectResponse
    {
        $this->normalizar($request);
        $datos = $request->validate($this->reglas(), $this->mensajes(), $this->atributos());

        DB::transaction(function () use ($datos, $request) {
            $egresado = Egresado::create(
                Arr::except($datos, self::CAMPOS_UBICACION)
                + ['registrado_por' => $request->user()?->id]
            );

            $egresado->ubicaciones()->create(Arr::only($datos, self::CAMPOS_UBICACION));
        });

        return back()->with('exito', 'Egresado registrado correctamente.');
    }

    public function actualizar(Request $request, int $id): RedirectResponse
    {
        $egresado = Egresado::findOrFail($id);

        $this->normalizar($request);
        $datos = $request->validate($this->reglas($egresado->id), $this->mensajes(), $this->atributos());

        DB::transaction(function () use ($egresado, $datos) {
            $egresado->update(Arr::except($datos, self::CAMPOS_UBICACION));

            $datosUbicacion = Arr::only($datos, self::CAMPOS_UBICACION);
            $ubicacion = $egresado->ubicacionActual;

            if ($ubicacion) {
                $ubicacion->update($datosUbicacion);
            } else {
                $egresado->ubicaciones()->create($datosUbicacion);
            }
        });

        return back()->with('exito', 'Egresado actualizado correctamente.');
    }

    public function cambiarVerificacion(int $id): RedirectResponse
    {
        $egresado = Egresado::findOrFail($id);
        $egresado->update(['verificado' => ! $egresado->verificado]);

        return back()->with(
            'exito',
            $egresado->verificado
                ? 'Egresado marcado como verificado.'
                : 'Se quitó la verificación del egresado.'
        );
    }

    private function normalizar(Request $request): void
    {
        $curp = strtoupper(preg_replace('/\s+/', '', (string) $request->input('curp')));

        $request->merge([
            'no_control' => trim((string) $request->input('no_control')),
            'nombre' => trim((string) $request->input('nombre')),
            'curp' => $curp !== '' ? $curp : null,
        ]);
    }

    private function reglas(?int $ignorarId = null): array
    {
        return [
            'carrera_id' => ['required', 'integer', Rule::exists('carreras', 'id')],
            'no_control' => ['required', 'string', 'max:20', Rule::unique('egresados', 'no_control')->ignore($ignorarId)],
            'nombre' => ['required', 'string', 'max:150'],
            'fecha_nacimiento' => ['nullable', 'date', 'before_or_equal:today'],
            'curp' => ['bail', 'nullable', 'string', 'size:18', 'regex:' . Egresado::CURP_REGEX, Rule::unique('egresados', 'curp')->ignore($ignorarId)],
            'sexo' => ['nullable', Rule::in(Egresado::SEXOS)],
            'estado_civil' => ['nullable', Rule::in(Egresado::ESTADOS_CIVILES)],
            'domicilio' => ['nullable', 'string', 'max:200'],
            'ciudad' => ['nullable', 'string', 'max:80'],
            'municipio' => ['nullable', 'string', 'max:80'],
            'estado' => ['nullable', 'string', 'max:80'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'especialidad' => ['nullable', 'string', 'max:100', function ($atributo, $valor, $fallar) use ($ignorarId) {
                if ($valor === null || $valor === '') {
                    return;
                }

                $clave = Carrera::whereKey(request()->integer('carrera_id'))->value('clave');
                $permitidas = config('especialidades.' . Str::before((string) $clave, '-'), []);

                // Se permite conservar la especialidad que el egresado ya tenía guardada
                $actual = $ignorarId
                    ? Egresado::whereKey($ignorarId)->value('especialidad')
                    : null;

                if (! in_array($valor, $permitidas, true) && $valor !== $actual) {
                    $fallar('La especialidad no corresponde a la carrera seleccionada.');
                }
            }],
            'fecha_egreso' => ['nullable', 'date'],
            'titulado' => ['nullable', Rule::in(['0', '1'])],
            'dominio_ingles' => ['nullable', 'integer', 'between:0,100'],
            'dominio_otro_idioma' => ['nullable', 'integer', 'between:0,100'],
            'manejo_paqueteria' => ['nullable', 'integer', 'between:0,100'],

            'situacion' => ['required', Rule::in(array_keys(Ubicacion::SITUACIONES))],
            'sector' => ['nullable', Rule::in(array_keys(Ubicacion::SECTORES))],
            'tipo_institucion' => ['nullable', Rule::in(array_keys(Ubicacion::INSTITUCIONES))],
            'relacion_perfil' => ['nullable', Rule::in(array_keys(Ubicacion::PERFILES))],
            'empresa_cargo' => ['nullable', 'string', 'max:200'],
        ];
    }

    private function mensajes(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'string' => 'El campo :attribute no es válido.',
            'max' => 'El campo :attribute no debe exceder :max caracteres.',
            'size' => 'El campo :attribute debe tener :size caracteres.',
            'unique' => 'Ya existe un egresado con ese valor en :attribute.',
            'exists' => 'El valor de :attribute no es válido.',
            'in' => 'El valor de :attribute no es válido.',
            'integer' => 'El campo :attribute debe ser un número entero.',
            'between' => 'El campo :attribute debe estar entre :min y :max.',
            'date' => 'El campo :attribute no es una fecha válida.',
            'before_or_equal' => 'El campo :attribute no puede ser una fecha futura.',
            'curp.regex' => 'La CURP no tiene un formato válido. Revisa que esté completa y sin espacios.',
        ];
    }

    private function atributos(): array
    {
        return [
            'carrera_id' => 'carrera',
            'no_control' => 'número de control',
            'fecha_nacimiento' => 'fecha de nacimiento',
            'curp' => 'CURP',
            'estado_civil' => 'estado civil',
            'telefono' => 'teléfono',
            'fecha_egreso' => 'fecha de egreso',
            'dominio_ingles' => 'dominio de inglés',
            'dominio_otro_idioma' => 'dominio de otro idioma',
            'manejo_paqueteria' => 'manejo de paquetería',
            'situacion' => 'situación laboral',
            'tipo_institucion' => 'tipo de institución',
            'relacion_perfil' => 'relación con el perfil',
            'empresa_cargo' => 'empresa y cargo',
        ];
    }
}