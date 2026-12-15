@extends('layouts.app')

@section('titulo', 'Estadísticas')

@push('estilos')
    @vite('resources/css/pages/admin-stats.css')
@endpush

@section('contenido')
    <h1 class="pagina__titulo">Estadísticas de seguimiento</h1>
    @if (session('error'))
        <div class="alerta-banner visible" role="alert">
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <section class="tarjeta stats-barra">
        <form class="stats-barra__filtros" method="GET" action="{{ route('admin.estadisticas.index') }}">
            <select name="carrera" class="campo-select" aria-label="Filtrar por carrera" onchange="this.form.submit()">
                <option value="">Todas las carreras</option>
                @foreach ($carreras as $carrera)
                    <option value="{{ $carrera->id }}" @selected((int) request('carrera') === $carrera->id)>
                        {{ $carrera->nombre }}
                    </option>
                @endforeach
            </select>

            <select name="plan" class="campo-select" aria-label="Filtrar por plan" onchange="this.form.submit()">
                <option value="">Todos los planes</option>
                @foreach ($planes as $plan)
                    <option value="{{ $plan }}" @selected(request('plan') === $plan)>Plan {{ $plan }}</option>
                @endforeach
            </select>
        </form>

        <a class="boton boton--primario"
        href="{{ route('admin.estadisticas.exportar', request()->only(['carrera', 'plan'])) }}">
            Exportar reporte
        </a>
    </section>
    <!--
    <p class="stats-nota">
        Se muestra el último registro capturado de cada programa y plan.
    </p>-->

    <section class="stats-kpis">
        <article class="tarjeta stats-kpi">
            <span class="stats-kpi__valor">{{ $resumen['total_egresados'] }}</span>
            <span class="stats-kpi__etiqueta">Egresados contabilizados</span>
        </article>

        <article class="tarjeta stats-kpi">
            <span class="stats-kpi__valor">{{ $resumen['ubicados'] }}</span>
            <span class="stats-kpi__etiqueta">Ubicados</span>
        </article>

        <article class="tarjeta stats-kpi">
            <span class="stats-kpi__valor">{{ $resumen['sin_ubicar'] }}</span>
            <span class="stats-kpi__etiqueta">Sin ubicar</span>
        </article>

        <article class="tarjeta stats-kpi">
            <span class="stats-kpi__valor">{{ $resumen['estudiantes'] }}</span>
            <span class="stats-kpi__etiqueta">Estudiando</span>
        </article>

        <article class="tarjeta stats-kpi">
            <span class="stats-kpi__valor">{{ $resumen['sin_empleo'] }}</span>
            <span class="stats-kpi__etiqueta">Sin empleo</span>
        </article>
    </section>

    <section class="tarjeta tabla-tarjeta">
        <div class="tabla__contenedor">
            <table class="tabla tabla--etapa1">
                <thead>
                    <tr>
                        <th rowspan="2">Plan</th>
                        <th rowspan="2">Programa</th>
                        <th rowspan="2">Nivel</th>
                        <th colspan="4" class="tabla__grupo">Sector</th>
                        <th colspan="2" class="tabla__grupo">Institución</th>
                        <th colspan="3" class="tabla__grupo">A su perfil</th>
                        <th rowspan="2">Año</th>
                    </tr>
                    <tr>
                        <th>Educativo</th>
                        <th>Primario</th>
                        <th>Secundario</th>
                        <th>Terciario</th>
                        <th>Pública</th>
                        <th>Privada</th>
                        <th>Sí</th>
                        <th>No</th>
                        <th>Parcial</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($filas as $fila)
                        <tr>
                            <td>{{ $fila['plan'] }}</td>
                            <td>{{ $fila['programa'] }}</td>
                            <td>{{ $fila['nivel'] }}</td>
                            @foreach ($columnas as $columna)
                                <td class="tabla__numero">{{ $fila[$columna] }}</td>
                            @endforeach
                            <td>{{ $fila['anio'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="tabla__vacia" colspan="13">No hay información estadística disponible.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if (count($filas))
                    <tfoot>
                        <tr class="tabla__totales">
                            <th colspan="3">Totales</th>
                            @foreach ($columnas as $columna)
                                <th class="tabla__numero">{{ $totales[$columna] }}</th>
                            @endforeach
                            <th></th>
                        </tr>
                        <tr class="tabla__totales">
                            <th colspan="3">Totales de seguimiento</th>
                            <th class="tabla__numero">{{ $totalSeguimiento }}</th>
                            <th colspan="9"></th>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </section>
@endsection