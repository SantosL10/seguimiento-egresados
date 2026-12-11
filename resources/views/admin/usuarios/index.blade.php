@extends('layouts.app')

@section('titulo', 'Administración de usuarios')

@push('estilos')
    @vite('resources/css/pages/admin-users.css')
@endpush

@push('scripts')
    @vite('resources/js/pages/admin-users.js')
@endpush

@section('contenido')
    <h1 class="pagina__titulo">Administración de usuarios</h1>

    @if (session('exito'))
        <div class="alerta-banner alerta-exito visible" role="status">
            <span>{{ session('exito') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="alerta-banner visible" role="alert">
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="alerta-banner visible" role="alert">
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <section class="tarjeta usuarios-barra">
        <div class="usuarios-barra__filtros">
            <input
                type="search"
                id="filtro-busqueda"
                class="campo-texto usuarios-barra__busqueda"
                placeholder="Buscar por nombre o correo"
                aria-label="Buscar por nombre o correo"
            >

            <select id="filtro-rol" class="campo-select" aria-label="Filtrar por rol">
                <option value="">Todos los roles</option>
                @foreach ($roles as $rol)
                    <option value="{{ $rol }}">{{ $rol }}</option>
                @endforeach
            </select>

            <select id="filtro-estado" class="campo-select" aria-label="Filtrar por estado">
                <option value="">Todos los estados</option>
                @foreach ($estados as $estado)
                    <option value="{{ $estado }}">{{ $estado }}</option>
                @endforeach
            </select>
        </div>

        <button type="button" id="btn-nuevo-usuario" class="boton boton--primario">Nuevo usuario</button>
    </section>

    <section class="tarjeta tabla-tarjeta">
        <div class="tabla__contenedor">
            <table class="tabla" id="tabla-usuarios">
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
                        <tr
                            data-id="{{ $usuario['id'] }}"
                            data-nombre="{{ $usuario['nombre'] }}"
                            data-correo="{{ $usuario['correo'] }}"
                            data-rol-id="{{ $usuario['rol_id'] ?? '' }}"
                            data-rol-clave="{{ $usuario['rol_clave'] ?? '' }}"
                            data-rol="{{ $usuario['rol'] }}"
                            data-carrera-id="{{ $usuario['carrera_id'] ?? '' }}"
                            data-carrera="{{ $usuario['carrera'] ?? '' }}"
                            data-estado="{{ $usuario['estado'] }}"
                        >
                            <td>{{ $usuario['nombre'] }}</td>
                            <td>{{ $usuario['correo'] }}</td>
                            <td>
                                <span>{{ $usuario['rol'] }}</span>
                                @if (!empty($usuario['carrera']) && ($usuario['rol_clave'] ?? '') === 'jefe_carrera')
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
                                    <button type="button" class="enlace-accion js-editar-usuario">Editar</button>

                                    @unless ($usuario['es_admin_unico'] ?? false)
                                        @if ($usuario['estado'] === 'Activo')
                                            <button type="button" class="enlace-accion enlace-accion--peligro js-cambiar-estado" data-accion="baja">Dar de baja</button>
                                        @else
                                            <button type="button" class="enlace-accion js-cambiar-estado" data-accion="reactivar">Reactivar</button>
                                        @endif
                                    @endunless
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr id="fila-sin-registros">
                            <td class="tabla__vacia" colspan="5">No hay usuarios registrados.</td>
                        </tr>
                    @endforelse
                    <tr id="fila-sin-coincidencias" hidden>
                        <td class="tabla__vacia" colspan="5">No se encontraron usuarios con esos filtros.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    {{-- Modal para Crear / Editar usuario --}}
    <div class="modal-backdrop" id="modal-usuario" hidden>
        <div class="tarjeta modal-caja" role="dialog" aria-modal="true" aria-labelledby="modal-usuario-titulo">
            <div class="modal-encabezado">
                <h2 class="modal-titulo" id="modal-usuario-titulo">Nuevo usuario</h2>
                <button type="button" class="modal-cerrar" id="cerrar-modal-usuario" aria-label="Cerrar">&times;</button>
            </div>

            <form
                id="form-usuario"
                action="{{ route('admin.usuarios.store') }}"
                method="POST"
                data-store-url="{{ route('admin.usuarios.store') }}"
                data-update-base-url="{{ url('/panel/usuarios') }}"
            >
                @csrf
                <input type="hidden" id="metodo-usuario" name="_method" value="POST">
                <input type="hidden" id="usuario-id" name="id" value="">

                <div class="modal-cuerpo">
                    <div class="modal-campo">
                        <label for="usuario-nombre">Nombre completo</label>
                        <input type="text" id="usuario-nombre" name="nombre" class="campo-texto" required>
                    </div>

                    <div class="modal-campo">
                        <label for="usuario-correo">Correo institucional</label>
                        <input type="email" id="usuario-correo" name="correo" class="campo-texto" required>
                    </div>

                    <div class="modal-campo" id="campo-rol-contenedor">
                        <label for="usuario-rol">Rol</label>
                        <select id="usuario-rol" name="rol_id" class="campo-select" required>
                            <option value="">Selecciona un rol</option>
                            @foreach ($rolesAltaCatalogo ?? [] as $rolItem)
                                <option value="{{ $rolItem->id }}" data-clave="{{ $rolItem->clave }}">
                                    {{ $rolItem->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="modal-campo" id="campo-carrera-contenedor" hidden>
                        <label for="usuario-carrera">Carrera</label>
                        <select id="usuario-carrera" name="carrera_id" class="campo-select">
                            <option value="">Selecciona una carrera</option>
                            @foreach ($carrerasCatalogo ?? [] as $carreraItem)
                                <option value="{{ $carreraItem->id }}">
                                    {{ $carreraItem->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="modal-campo" id="campo-password-contenedor">
                        <label for="usuario-password" id="label-usuario-password">Contraseña</label>
                        <input type="password" id="usuario-password" name="password" class="campo-texto" autocomplete="new-password">
                    </div>
                </div>

                <div class="modal-acciones">
                    <button type="button" class="boton boton--secundario" id="cancelar-modal-usuario">Cancelar</button>
                    <button type="submit" class="boton boton--primario">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal de confirmación para Dar de baja / Reactivar --}}
    <div class="modal-backdrop" id="modal-estado" hidden>
        <div class="tarjeta modal-caja modal-caja--pequena" role="dialog" aria-modal="true" aria-labelledby="modal-estado-titulo">
            <div class="modal-encabezado">
                <h2 class="modal-titulo" id="modal-estado-titulo">Confirmar acción</h2>
                <button type="button" class="modal-cerrar" id="cerrar-modal-estado" aria-label="Cerrar">&times;</button>
            </div>

            <p class="modal-texto" id="modal-estado-mensaje"></p>

            <form id="form-estado" action="#" method="POST" data-estado-base-url="{{ url('/panel/usuarios') }}">
                @csrf
                @method('PATCH')

                <div class="modal-acciones">
                    <button type="button" class="boton boton--secundario" id="cancelar-modal-estado">Cancelar</button>
                    <button type="submit" class="boton boton--primario" id="confirmar-cambio-estado">Confirmar</button>
                </div>
            </form>
        </div>
    </div>
@endsection