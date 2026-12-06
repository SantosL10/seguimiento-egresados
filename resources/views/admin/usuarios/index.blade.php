@extends('layouts.app')

@section('titulo', 'Administración de usuarios')

@push('estilos')
    @vite('resources/css/pages/admin-users.css')
@endpush

@section('contenido')
    <h1 class="pagina__titulo">Administración de usuarios</h1>

    <section class="tarjeta usuarios-barra">
        <div class="usuarios-barra__filtros">
            <input
                type="search"
                class="campo-texto usuarios-barra__busqueda"
                placeholder="Buscar por nombre o correo"
                aria-label="Buscar por nombre o correo"
            >

            <select class="campo-select" aria-label="Filtrar por rol">
                <option value="">Todos los roles</option>
                @foreach ($roles as $rol)
                    <option value="{{ $rol }}">{{ $rol }}</option>
                @endforeach
            </select>

            <select class="campo-select" aria-label="Filtrar por estado">
                <option value="">Todos los estados</option>
                @foreach ($estados as $estado)
                    <option value="{{ $estado }}">{{ $estado }}</option>
                @endforeach
            </select>
        </div>

        <button type="button" class="boton boton--primario">Nuevo usuario</button>
    </section>

    <section class="tarjeta tabla-tarjeta">
        <div class="tabla__contenedor">
            <table class="tabla">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($usuarios as $usuario)
                        <tr>
                            <td>{{ $usuario['nombre'] }}</td>
                            <td>{{ $usuario['correo'] }}</td>
                            <td>
                                <span>{{ $usuario['rol'] }}</span>
                                @if (!empty($usuario['carrera']) && $usuario['rol'] === 'Jefe de carrera')
                                    <small class="tabla__subtexto">({{ $usuario['carrera'] }})</small>
                                @endif
                            </td>
                            <td>
                                @if ($usuario['estado'] === 'Activo')
                                    <span class="insignia insignia--activa">Activo</span>
                                @else
                                    <span class="insignia insignia--inactiva">Inactivo</span>
                                @endif
                            </td>
                            <td class="tabla__acciones">
                                <span class="tabla__acciones-grupo">
                                    <button type="button" class="enlace-accion">Editar</button>

                                    @unless ($usuario['es_admin_unico'] ?? false)
                                        @if ($usuario['estado'] === 'Activo')
                                            <button type="button" class="enlace-accion enlace-accion--peligro">Dar de baja</button>
                                        @else
                                            <button type="button" class="enlace-accion">Reactivar</button>
                                        @endif
                                    @endunless
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="tabla__vacia" colspan="5">No hay usuarios registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection