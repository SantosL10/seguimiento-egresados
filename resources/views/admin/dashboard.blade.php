@extends('layouts.app')

@section('titulo', 'Inicio')

@push('estilos')
    @vite('resources/css/pages/admin-home.css')
@endpush

@section('contenido')
    <h1 class="pagina__titulo">Inicio</h1>

    <section class="resumen">
        @foreach ($resumen as $dato)
            <article class="tarjeta resumen__dato">
                <strong class="resumen__valor">{{ $dato['valor'] }}</strong>
                <span class="resumen__titulo">{{ $dato['titulo'] }}</span>
            </article>
        @endforeach
    </section>

    <section class="tarjeta">
        <h2 class="tarjeta__titulo">Pendientes por verificar</h2>
        <div class="tabla__contenedor">
            <table class="tabla">
                <thead>
                    <tr>
                        <th>No. control</th>
                        <th>Nombre</th>
                        <th>Carrera</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pendientes as $egresado)
                        <tr>
                            <td>{{ $egresado->no_control }}</td>
                            <td>{{ $egresado->nombre }}</td>
                            <td>{{ $egresado->carrera?->nombre ?? '—' }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.egresados.verificacion', $egresado) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="boton boton--secundario boton--chico" type="submit">
                                        Verificar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="tabla__vacia" colspan="4">No hay egresados pendientes de verificar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection