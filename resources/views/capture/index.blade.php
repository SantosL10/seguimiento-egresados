@extends('layouts.capture')

@section('titulo', 'Encuesta de seguimiento')

@push('estilos')
    @vite('resources/css/pages/capture.css')
@endpush

@push('scripts')
    @vite('resources/js/pages/capture.js')
@endpush

@section('contenido')
    @php
        $camposSector = [
            'sector_educativo' => 'Sector — Educativo',
            'sector_primario' => 'Sector — Primario',
            'sector_secundario' => 'Sector — Secundario',
            'sector_terciario' => 'Sector — Terciario',
        ];

        $camposPaso2 = $camposSector + [
            'institucion_publica' => 'Institución — Pública',
            'institucion_privada' => 'Institución — Privada',
            'perfil_si' => 'A su perfil — Sí',
            'perfil_no' => 'A su perfil — No',
            'perfil_parcial' => 'A su perfil — Parcial',
        ];

        $camposPaso3 = [
            'estudiantes' => 'Estudiantes',
            'sin_empleo' => 'Sin empleo',
            'sin_ubicar' => 'Sin ubicar',
        ];
    @endphp

    <h1 class="pagina__titulo">Encuesta de seguimiento de egresados (Etapa 1)</h1>

    @if (session('exito'))
        <div class="alerta-banner alerta-exito visible" role="status">
            <span>{{ session('exito') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="alerta-banner visible" role="alert">
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    @if ($carreras->isEmpty())
        <section class="tarjeta">
            <p>Tu usuario no tiene una carrera asignada. Contacta al administrador.</p>
        </section>
    @elseif ($yaCapturo)
        <section class="tarjeta captura-bloqueada" aria-live="polite">
            <h2 class="tarjeta__titulo">Captura registrada</h2>
            <p class="captura-bloqueada__mensaje">
                Los datos de seguimiento correspondientes a este periodo ya fueron capturados y guardados en el sistema.
                Para evitar duplicidad de información, la captura para este año permanece bloqueada hasta el siguiente ciclo ({{ $anioSiguiente }}).
            </p>

            @if ($registroActual)
                <div class="captura-bloqueada__resumen">
                    <span><strong>Año:</strong> {{ $registroActual->anio }}</span>
                    <span><strong>Plan:</strong> {{ $registroActual->plan }}</span>
                    <span><strong>Nivel:</strong> {{ $registroActual->nivel }}</span>
                </div>
            @endif
        </section>
    @else
        <section class="tarjeta pasos-tarjeta" aria-label="Progreso de captura">
            <div class="pasos-lista">
                <button type="button" class="paso-pildora paso-pildora--activo" data-paso="1">
1. Plan y programa
                </button>
                <button type="button" class="paso-pildora" data-paso="2">
2. Sector, institución y perfil
                </button>
                <button type="button" class="paso-pildora" data-paso="3">
3. Estudiantes, sin empleo y sin ubicar
                </button>
                <button type="button" class="paso-pildora" data-paso="4">
4. Totales
                </button>
            </div>
            <div class="pasos-progreso">
                <div class="pasos-progreso__barra" id="barra-progreso" style="width: 25%;"></div>
            </div>
        </section>

        <form id="form-encuesta-etapa1" action="{{ route('encuesta.store') }}" method="POST">
            @csrf

            {{-- Paso 1: Plan, programa y nivel --}}
            <section class="tarjeta captura-seccion captura-seccion--activa" data-paso-contenido="1">
                <h2 class="tarjeta__titulo">Plan, programa y nivel académico</h2>

                <div class="captura-grid">
                    <div class="captura-campo">
                        <label for="anio">Año de seguimiento</label>
                        <input id="anio" name="anio" type="number" min="2000" max="{{ $anioActual + 1 }}"
                               value="{{ old('anio', $anioActual) }}" required>
                    </div>

                    <div class="captura-campo">
                        <label for="plan">Plan</label>
                        <select id="plan" name="plan" required>
                            <option value="">Selecciona un plan</option>
                            @foreach (['2004', '2010'] as $plan)
                                <option value="{{ $plan }}" @selected(old('plan') === $plan)>{{ $plan }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="captura-campo">
                        <label for="nivel">Nivel</label>
                        <select id="nivel" name="nivel" required>
                            @foreach (['Licenciatura', 'Posgrado'] as $nivel)
                                <option value="{{ $nivel }}" @selected(old('nivel', 'Licenciatura') === $nivel)>{{ $nivel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="captura-campo captura-campo--completo">
                        <label for="programa">Programa</label>
                        <select id="programa" name="carrera_id" required>
                            @foreach ($carreras as $carrera)
                                <option value="{{ $carrera->id }}" selected>
                                    {{ mb_strtoupper($carrera->nombre) }}@if ($carrera->clave)-{{ $carrera->clave }}@endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="captura-acciones">
                    <button type="button" class="boton boton--secundario" data-ir-paso="anterior" disabled>
                        Anterior
                    </button>

                    <div class="captura-acciones__derecha">
                        <button type="button" class="boton boton--primario" data-ir-paso="siguiente">
                            Siguiente
                        </button>
                    </div>
                </div>
            </section>

            {{-- Paso 2: Sector, institución y afinidad al perfil --}}
            <section class="tarjeta captura-seccion" data-paso-contenido="2" hidden>
                <h2 class="tarjeta__titulo">Sector, institución y afinidad al perfil</h2>

                <div class="captura-grid">
                    @foreach ($camposPaso2 as $nombre => $etiqueta)
                        <div class="captura-campo">
                            <label for="{{ $nombre }}">{{ $etiqueta }}</label>
                            <input
                                id="{{ $nombre }}"
                                name="{{ $nombre }}"
                                type="number"
                                min="0"
                                value="{{ old($nombre, 0) }}"
                                required
                                @class(['js-conteo-ubicados' => array_key_exists($nombre, $camposSector)])
                            >
                        </div>
                    @endforeach
                </div>

                <div class="captura-acciones">
                    <button type="button" class="boton boton--secundario" data-ir-paso="anterior">
                        Anterior
                    </button>

                    <div class="captura-acciones__derecha">
                        <button type="button" class="boton boton--primario" data-ir-paso="siguiente">
                            Siguiente
                        </button>
                    </div>
                </div>
            </section>

            {{-- Paso 3: Estudiantes, sin empleo y sin ubicar --}}
            <section class="tarjeta captura-seccion" data-paso-contenido="3" hidden>
                <h2 class="tarjeta__titulo">Estudiantes, sin empleo y sin ubicar</h2>

                <div class="captura-grid">
                    @foreach ($camposPaso3 as $nombre => $etiqueta)
                        <div class="captura-campo">
                            <label for="{{ $nombre }}">{{ $etiqueta }}</label>
                            <input
                                id="{{ $nombre }}"
                                name="{{ $nombre }}"
                                type="number"
                                min="0"
                                value="{{ old($nombre, 0) }}"
                                required
                            >
                        </div>
                    @endforeach
                </div>

                <div class="captura-acciones">
                    <button type="button" class="boton boton--secundario" data-ir-paso="anterior">
                        Anterior
                    </button>

                    <div class="captura-acciones__derecha">
                        <button type="button" class="boton boton--primario" data-ir-paso="siguiente">
                            Siguiente
                        </button>
                    </div>
                </div>
            </section>

            {{-- Paso 4: Totales --}}
            <section class="tarjeta captura-seccion" data-paso-contenido="4" hidden>
                <h2 class="tarjeta__titulo">Totales</h2>

                <div class="captura-grid">
                    <div class="captura-campo">
                        <label for="total_ubicados">Total ubicados</label>
                        <input id="total_ubicados" type="number" value="0" readonly>
                    </div>

                    <div class="captura-campo">
                        <label for="totales_sin_ubicar">Totales sin ubicar</label>
                        <input id="totales_sin_ubicar" type="number" value="0" readonly>
                    </div>

                    <div class="captura-campo">
                        <label for="total_egresados">Total egresados</label>
                        <input id="total_egresados" type="number" value="0" readonly>
                    </div>
                </div>

                <div class="captura-acciones">
                    <button type="button" class="boton boton--secundario" data-ir-paso="anterior">
                        Anterior
                    </button>

                    <div class="captura-acciones__derecha">
                        <button type="submit" class="boton boton--primario">
                            Guardar registro
                        </button>
                    </div>
                </div>
            </section>
        </form>
    @endif
@endsection