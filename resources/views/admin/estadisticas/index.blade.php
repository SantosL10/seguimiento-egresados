@extends('layouts.app')

@section('titulo', 'Estadísticas')

@push('estilos')
    @vite('resources/css/pages/admin-stats.css')
@endpush

@section('contenido')
    <h1 class="pagina__titulo">Estadísticas de seguimiento</h1>

    <section class="tarjeta stats-barra">
        <div class="stats-barra__filtros">
            <select class="campo-select" aria-label="Filtrar por carrera">
                <option value="">Todas las carreras</option>
                @foreach ($carreras as $carrera)
                    <option value="{{ $carrera }}">{{ $carrera }}</option>
                @endforeach
            </select>

            <select class="campo-select" aria-label="Filtrar por plan">
                <option value="">Todos los planes</option>
                <option value="2004">Plan 2004</option>
                <option value="2010">Plan 2010</option>
            </select>
        </div>

        <button type="button" class="boton boton--primario">Exportar reporte</button>
    </section>

    <section class="stats-kpis">
        <article class="tarjeta stats-kpi">
            <span class="stats-kpi__valor">{{ $resumen['total_egresados'] ?? 0 }}</span>
            <span class="stats-kpi__etiqueta">Egresados registrados</span>
        </article>

        <article class="tarjeta stats-kpi">
            <span class="stats-kpi__valor">{{ $resumen['ubicados'] ?? 0 }}</span>
            <span class="stats-kpi__etiqueta">Ubicados</span>
        </article>

        <article class="tarjeta stats-kpi">
            <span class="stats-kpi__valor">{{ $resumen['sin_ubicar'] ?? 0 }}</span>
            <span class="stats-kpi__etiqueta">Sin ubicar</span>
        </article>

        <article class="tarjeta stats-kpi">
            <span class="stats-kpi__valor">{{ $resumen['estudiantes'] ?? 0 }}</span>
            <span class="stats-kpi__etiqueta">Estudiando</span>
        </article>

        <article class="tarjeta stats-kpi">
            <span class="stats-kpi__valor">{{ $resumen['sin_empleo'] ?? 0 }}</span>
            <span class="stats-kpi__etiqueta">Sin empleo</span>
        </article>
    </section>

    <section class="tarjeta tabla-tarjeta">
        <div class="tabla__contenedor">
            <table class="tabla">
                <thead>
                    <tr>
                        <th>Programa / Carrera</th>
                        <th>Plan</th>
                        <th>Ubicados</th>
                        <th>Sin ubicar</th>
                        <th>Estudiantes</th>
                        <th>Sin empleo</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($filas as $fila)
                        <tr>
                            <td>{{ $fila['programa'] }}</td>
                            <td>{{ $fila['plan'] }}</td>
                            <td>{{ $fila['ubicados'] }}</td>
                            <td>{{ $fila['sin_ubicar'] }}</td>
                            <td>{{ $fila['estudiantes'] }}</td>
                            <td>{{ $fila['sin_empleo'] }}</td>
                            <td>{{ $fila['total'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="tabla__vacia" colspan="7">No hay información estadística disponible.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection