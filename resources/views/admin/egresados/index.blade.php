@extends('layouts.app')

@section('titulo', 'Egresados')

@push('estilos')
    @vite('resources/css/pages/admin-graduates.css')
@endpush

@section('contenido')
    <h1 class="pagina__titulo">Egresados</h1>

    <section class="tarjeta egresados-barra">
        <div class="egresados-barra__filtros">
            <label class="egresados-barra__busqueda">
                <span class="sr-only">Buscar por nombre o número de control</span>
                <input
                    type="search"
                    class="campo-texto egresados-barra__campo"
                    placeholder="Buscar por nombre o número de control"
                    autocomplete="off"
                >
            </label>

            <label class="egresados-barra__carrera">
                <span class="sr-only">Filtrar por carrera</span>
                <select class="campo-select egresados-barra__select" aria-label="Filtrar por carrera">
                    <option value="">Todas las carreras</option>
                    @foreach ($carreras as $carrera)
                        <option value="{{ $carrera }}">{{ $carrera }}</option>
                    @endforeach
                </select>
            </label>
        </div>

        <div class="egresados-barra__acciones">
            <a class="boton boton--primario egresados-barra__boton" href="#">
                Nuevo egresado
            </a>
            <a class="boton boton--secundario egresados-barra__boton" href="#">
                Importar registros
            </a>
        </div>
    </section>

    <section class="tarjeta tabla-tarjeta">
        <div class="tabla__contenedor">
            <table class="tabla">
                <thead>
                    <tr>
                        <th>No. control</th>
                        <th>Nombre</th>
                        <th>Carrera</th>
                        <th>Situación laboral</th>
                        <th>Datos</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($egresados as $egresado)
                        <tr>
                            <td class="tabla__control">{{ $egresado['no_control'] }}</td>
                            <td>{{ $egresado['nombre'] }}</td>
                            <td>{{ $egresado['carrera'] }}</td>
                            <td>{{ $egresado['situacion_laboral'] }}</td>
                            <td>
                                @if ($egresado['verificado'])
                                    <span class="insignia insignia--verificado">Verificado</span>
                                @else
                                    <span class="insignia insignia--sin-verificar">Sin verificar</span>
                                @endif
                            </td>
                            <td class="tabla__acciones">
                                <a class="enlace-accion" href="#">Ver ficha</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="tabla__vacia" colspan="6">No hay egresados registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection 