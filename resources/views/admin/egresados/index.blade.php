@extends('layouts.app')

@section('titulo', 'Egresados')

@push('estilos')
    @vite('resources/css/pages/admin-graduates.css')
@endpush

@push('scripts')
    @vite('resources/js/pages/admin-graduates.js')
@endpush

@section('contenido')
    <h1 class="pagina__titulo">Egresados</h1>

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

    {{-- Los errores del formulario se muestran dentro del modal, no aquí --}}
    @if ($errors->any() && ! old('_modo'))
        <div class="alerta-banner visible" role="alert">
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <section class="tarjeta egresados-barra">
        <form
            id="form-filtros-egresados"
            class="egresados-barra__filtros"
            method="GET"
            action="{{ route('admin.egresados.index') }}"
        >
            <label class="egresados-barra__busqueda">
                <span class="sr-only">Buscar por nombre o número de control</span>
                <input
                    type="search"
                    id="buscar-egresado"
                    name="buscar"
                    value="{{ request('buscar') }}"
                    class="campo-texto egresados-barra__campo"
                    placeholder="Buscar por nombre o número de control"
                    autocomplete="off"
                >
            </label>

            <label class="egresados-barra__carrera">
                <span class="sr-only">Filtrar por carrera</span>
                <select
                    id="filtro-carrera"
                    name="carrera"
                    class="campo-select egresados-barra__select"
                    aria-label="Filtrar por carrera"
                >
                    <option value="">Todas las carreras</option>
                    @foreach ($carreras as $carrera)
                        <option value="{{ $carrera->id }}" @selected((int) request('carrera') === $carrera->id)>
                            {{ $carrera->nombre }}
                        </option>
                    @endforeach
                </select>
            </label>

            @if (request()->hasAny(['buscar', 'carrera']))
                <a class="enlace-accion" href="{{ route('admin.egresados.index') }}">Limpiar</a>
            @endif
        </form>

        <div class="egresados-barra__acciones">
            <button type="button" id="btn-nuevo-egresado" class="boton boton--primario egresados-barra__boton">
                Nuevo egresado
            </button>
        </div>
    </section>

    <section class="tarjeta tabla-tarjeta" id="egresados-tabla-seccion">
        <div class="tabla__contenedor">
            <table class="tabla" id="tabla-egresados">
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
                        @php
                            $ubicacion = $egresado->ubicacionActual;
                            $datos = [
                                'id' => $egresado->id,
                                'carrera_id' => $egresado->carrera_id,
                                'no_control' => $egresado->no_control,
                                'nombre' => $egresado->nombre,
                                'fecha_nacimiento' => $egresado->fecha_nacimiento?->format('Y-m-d'),
                                'curp' => $egresado->curp,
                                'sexo' => $egresado->sexo,
                                'estado_civil' => $egresado->estado_civil,
                                'domicilio' => $egresado->domicilio,
                                'ciudad' => $egresado->ciudad,
                                'municipio' => $egresado->municipio,
                                'estado' => $egresado->estado,
                                'telefono' => $egresado->telefono,
                                'especialidad' => $egresado->especialidad,
                                'fecha_egreso' => $egresado->fecha_egreso?->format('Y-m-d'),
                                'titulado' => is_null($egresado->titulado) ? '' : ($egresado->titulado ? '1' : '0'),
                                'dominio_ingles' => $egresado->dominio_ingles,
                                'dominio_otro_idioma' => $egresado->dominio_otro_idioma,
                                'manejo_paqueteria' => $egresado->manejo_paqueteria,
                                'situacion' => $ubicacion?->situacion,
                                'sector' => $ubicacion?->sector,
                                'tipo_institucion' => $ubicacion?->tipo_institucion,
                                'relacion_perfil' => $ubicacion?->relacion_perfil,
                                'empresa_cargo' => $ubicacion?->empresa_cargo,
                                'verificado' => (bool) $egresado->verificado,
                            ];
                        @endphp
                        <tr data-egresado="{{ json_encode($datos, JSON_UNESCAPED_UNICODE) }}">
                            <td class="tabla__control">{{ $egresado->no_control }}</td>
                            <td>{{ $egresado->nombre }}</td>
                            <td>{{ $egresado->carrera->nombre }}</td>
                            <td>{{ $ubicacion?->situacion_etiqueta ?? 'Sin registro' }}</td>
                            <td>
                                @if ($egresado->verificado)
                                    <span class="insignia insignia--verificado">Verificado</span>
                                @else
                                    <span class="insignia insignia--sin-verificar">Sin verificar</span>
                                @endif
                            </td>
                            <td class="tabla__acciones">
                                <span class="tabla__acciones-grupo">
                                    <button type="button" class="enlace-accion js-ver-ficha">Ver ficha</button>
                                    <button type="button" class="enlace-accion js-editar-egresado">Editar</button>
                                    <form method="POST" action="{{ route('admin.egresados.verificacion', $egresado->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="enlace-accion">
                                            {{ $egresado->verificado ? 'Quitar verificación' : 'Verificar' }}
                                        </button>
                                    </form>
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="tabla__vacia" colspan="6">No hay egresados registrados.</td>
                        </tr>
                    @endforelse
                    <tr id="fila-sin-coincidencias" hidden>
                        <td class="tabla__vacia" colspan="6">No se encontraron egresados con esos filtros.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{ $egresados->links('partials.paginacion') }}
    </section>

    {{-- Modal: Nuevo / Editar egresado --}}
    <div class="modal-backdrop" id="modal-egresado" hidden>
        <div class="tarjeta modal-caja modal-caja--ancha" role="dialog" aria-modal="true" aria-labelledby="modal-egresado-titulo">
            <div class="modal-encabezado">
                <h2 class="modal-titulo" id="modal-egresado-titulo">Nuevo egresado</h2>
                <button type="button" class="modal-cerrar" id="cerrar-modal-egresado" aria-label="Cerrar">&times;</button>
            </div>

            {{-- Aquí se muestran los errores de validación --}}
            <div class="modal-errores" id="modal-egresado-errores" role="alert" hidden></div>

            <form
                id="form-egresado"
                method="POST"
                action="{{ route('admin.egresados.store') }}"
                data-store-url="{{ route('admin.egresados.store') }}"
                data-update-base-url="{{ url('/panel/egresados') }}"
            >
                @csrf
                <input type="hidden" name="_method" id="metodo-egresado" value="POST">
                <input type="hidden" name="_modo" id="modo-egresado" value="crear">
                <input type="hidden" name="egresado_id" id="egresado-id" value="">

                <h3 class="modal-seccion">Datos personales</h3>
                <div class="egresado-grid">
                    <div class="modal-campo">
                        <label for="egresado-no-control">No. de control</label>
                        <input type="text" id="egresado-no-control" name="no_control" class="campo-texto" maxlength="20" required>
                    </div>

                    <div class="modal-campo">
                        <label for="egresado-carrera">Carrera</label>
                        <select id="egresado-carrera" name="carrera_id" class="campo-select" required>
                            <option value="">Selecciona una carrera</option>
                            @foreach ($carreras as $carrera)
                                <option value="{{ $carrera->id }}">{{ $carrera->nombre }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="modal-campo egresado-grid__completo">
                        <label for="egresado-nombre">Nombre completo</label>
                        <input type="text" id="egresado-nombre" name="nombre" class="campo-texto" maxlength="150" required>
                    </div>

                    <div class="modal-campo">
                        <label for="egresado-fecha-nacimiento">Fecha de nacimiento</label>
                        <input type="date" id="egresado-fecha-nacimiento" name="fecha_nacimiento" class="campo-texto">
                    </div>

                    <div class="modal-campo">
                        <label for="egresado-curp">CURP</label>
                        <input type="text" id="egresado-curp" name="curp" class="campo-texto" maxlength="18">
                    </div>

                    <div class="modal-campo">
                        <label for="egresado-sexo">Sexo</label>
                        <select id="egresado-sexo" name="sexo" class="campo-select">
                            <option value="">Sin especificar</option>
                            @foreach ($sexos as $sexo)
                                <option value="{{ $sexo }}">{{ $sexo }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="modal-campo">
                        <label for="egresado-estado-civil">Estado civil</label>
                        <select id="egresado-estado-civil" name="estado_civil" class="campo-select">
                            <option value="">Sin especificar</option>
                            @foreach ($estadosCiviles as $estadoCivil)
                                <option value="{{ $estadoCivil }}">{{ $estadoCivil }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="modal-campo">
                        <label for="egresado-telefono">Teléfono</label>
                        <input type="tel" id="egresado-telefono" name="telefono" class="campo-texto" maxlength="20">
                    </div>

                    <div class="modal-campo egresado-grid__completo">
                        <label for="egresado-domicilio">Domicilio</label>
                        <input type="text" id="egresado-domicilio" name="domicilio" class="campo-texto" maxlength="200">
                    </div>

                    <div class="modal-campo">
                        <label for="egresado-estado">Estado</label>
                        <select id="egresado-estado" name="estado" class="campo-select">
                            <option value="">Selecciona un estado</option>
                        </select>
                    </div>

                    <div class="modal-campo">
                        <label for="egresado-municipio">Municipio</label>
                        <select id="egresado-municipio" name="municipio" class="campo-select" disabled>
                            <option value="">Selecciona un municipio</option>
                        </select>
                    </div>

                    <div class="modal-campo">
                        <label for="egresado-ciudad">Ciudad</label>
                        <select id="egresado-ciudad" name="ciudad" class="campo-select" disabled>
                            <option value="">Selecciona una ciudad</option>
                        </select>
                    </div>
                </div>

                <h3 class="modal-seccion">Datos académicos</h3>
                <div class="egresado-grid">
                    <div class="modal-campo">
                        <label for="egresado-especialidad">Especialidad</label>
                        <select id="egresado-especialidad" name="especialidad" class="campo-select">
                            <option value="">Primero elige una carrera</option>
                        </select>
                    </div>

                    <div class="modal-campo">
                        <label for="egresado-fecha-egreso">Fecha de egreso</label>
                        <input type="date" id="egresado-fecha-egreso" name="fecha_egreso" class="campo-texto">
                    </div>

                    <div class="modal-campo">
                        <label for="egresado-titulado">¿Titulado?</label>
                        <select id="egresado-titulado" name="titulado" class="campo-select">
                            <option value="">Sin especificar</option>
                            <option value="1">Sí</option>
                            <option value="0">No</option>
                        </select>
                    </div>
                </div>

                <h3 class="modal-seccion">Idiomas y paquetería (0 a 100 %)</h3>
                <div class="egresado-grid egresado-grid--tres">
                    <div class="modal-campo">
                        <label for="egresado-ingles">Inglés</label>
                        <input type="number" id="egresado-ingles" name="dominio_ingles" class="campo-texto" min="0" max="100">
                    </div>

                    <div class="modal-campo">
                        <label for="egresado-otro-idioma">Otro idioma</label>
                        <input type="number" id="egresado-otro-idioma" name="dominio_otro_idioma" class="campo-texto" min="0" max="100">
                    </div>

                    <div class="modal-campo">
                        <label for="egresado-paqueteria">Paquetería</label>
                        <input type="number" id="egresado-paqueteria" name="manejo_paqueteria" class="campo-texto" min="0" max="100">
                    </div>
                </div>

                <h3 class="modal-seccion">Situación laboral</h3>
                <div class="egresado-grid">
                    <div class="modal-campo">
                        <label for="egresado-situacion">Situación</label>
                        <select id="egresado-situacion" name="situacion" class="campo-select" required>
                            @foreach ($situaciones as $clave => $etiqueta)
                                <option value="{{ $clave }}" @selected($clave === 'no_ubicado')>{{ $etiqueta }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="modal-campo">
                        <label for="egresado-sector">Sector</label>
                        <select id="egresado-sector" name="sector" class="campo-select">
                            <option value="">Sin especificar</option>
                            @foreach ($sectores as $clave => $etiqueta)
                                <option value="{{ $clave }}">{{ $etiqueta }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="modal-campo">
                        <label for="egresado-institucion">Tipo de institución</label>
                        <select id="egresado-institucion" name="tipo_institucion" class="campo-select">
                            <option value="">Sin especificar</option>
                            @foreach ($instituciones as $clave => $etiqueta)
                                <option value="{{ $clave }}">{{ $etiqueta }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="modal-campo">
                        <label for="egresado-perfil">Relación con su perfil</label>
                        <select id="egresado-perfil" name="relacion_perfil" class="campo-select">
                            <option value="">Sin especificar</option>
                            @foreach ($perfiles as $clave => $etiqueta)
                                <option value="{{ $clave }}">{{ $etiqueta }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="modal-campo egresado-grid__completo">
                        <label for="egresado-empresa-cargo">Empresa y cargo</label>
                        <input type="text" id="egresado-empresa-cargo" name="empresa_cargo" class="campo-texto" maxlength="200">
                    </div>
                </div>

                <div class="modal-acciones">
                    <button type="button" class="boton boton--secundario" id="cancelar-modal-egresado">Cancelar</button>
                    <button type="submit" class="boton boton--primario">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal: Ficha del egresado --}}
    <div class="modal-backdrop" id="modal-ficha" hidden>
        <div class="tarjeta modal-caja modal-caja--ancha" role="dialog" aria-modal="true" aria-labelledby="modal-ficha-titulo">
            <div class="modal-encabezado">
                <h2 class="modal-titulo" id="modal-ficha-titulo">Ficha del egresado</h2>
                <button type="button" class="modal-cerrar" id="cerrar-modal-ficha" aria-label="Cerrar">&times;</button>
            </div>

            <p><span class="insignia" id="ficha-verificado"></span></p>

            <h3 class="modal-seccion">Datos personales</h3>
            <dl class="ficha">
                <div><dt>No. de control</dt><dd data-ficha="no_control"></dd></div>
                <div><dt>Carrera</dt><dd data-ficha="carrera_id"></dd></div>
                <div><dt>Fecha de nacimiento</dt><dd data-ficha="fecha_nacimiento"></dd></div>
                <div><dt>CURP</dt><dd data-ficha="curp"></dd></div>
                <div><dt>Sexo</dt><dd data-ficha="sexo"></dd></div>
                <div><dt>Estado civil</dt><dd data-ficha="estado_civil"></dd></div>
                <div><dt>Teléfono</dt><dd data-ficha="telefono"></dd></div>
                <div class="ficha__completo"><dt>Domicilio</dt><dd data-ficha="domicilio"></dd></div>
                <div><dt>Ciudad</dt><dd data-ficha="ciudad"></dd></div>
                <div><dt>Municipio</dt><dd data-ficha="municipio"></dd></div>
                <div><dt>Estado</dt><dd data-ficha="estado"></dd></div>
            </dl>

            <h3 class="modal-seccion">Datos académicos</h3>
            <dl class="ficha">
                <div><dt>Especialidad</dt><dd data-ficha="especialidad"></dd></div>
                <div><dt>Fecha de egreso</dt><dd data-ficha="fecha_egreso"></dd></div>
                <div><dt>Titulado</dt><dd data-ficha="titulado"></dd></div>
                <div><dt>Inglés</dt><dd data-ficha="dominio_ingles"></dd></div>
                <div><dt>Otro idioma</dt><dd data-ficha="dominio_otro_idioma"></dd></div>
                <div><dt>Paquetería</dt><dd data-ficha="manejo_paqueteria"></dd></div>
            </dl>

            <h3 class="modal-seccion">Situación laboral</h3>
            <dl class="ficha">
                <div><dt>Situación</dt><dd data-ficha="situacion"></dd></div>
                <div><dt>Sector</dt><dd data-ficha="sector"></dd></div>
                <div><dt>Tipo de institución</dt><dd data-ficha="tipo_institucion"></dd></div>
                <div><dt>Relación con su perfil</dt><dd data-ficha="relacion_perfil"></dd></div>
                <div class="ficha__completo"><dt>Empresa y cargo</dt><dd data-ficha="empresa_cargo"></dd></div>
            </dl>

            <div class="modal-acciones">
                <button type="button" class="boton boton--secundario" id="cerrar-ficha">Cerrar</button>
            </div>
        </div>
    </div>

    {{-- Si la validación falló, se reabre el formulario con lo que se escribió y sus errores --}}
    @if ($errors->any() && old('_modo'))
        <script type="application/json" id="egresado-old">@json(collect(old())->except('_token'))</script>
        <script type="application/json" id="egresado-errores">@json(['mensajes' => $errors->all(), 'campos' => $errors->keys()])</script>
    @endif

    {{-- Especialidades disponibles por carrera (las usa admin-graduates.js) --}}
    <script type="application/json" id="especialidades-por-carrera">@json($especialidades)</script>
@endsection