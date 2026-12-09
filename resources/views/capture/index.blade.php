@extends('layouts.capture')

@section('titulo', 'Encuesta de seguimiento')

@push('estilos')
    @vite('resources/css/pages/capture.css')
@endpush

@push('scripts')
    @vite('resources/js/pages/capture.js')
@endpush

@section('contenido')
    <h1 class="pagina__titulo">Encuesta de seguimiento de egresados (Etapa 1)</h1>

    <section class="tarjeta pasos-tarjeta" aria-label="Progreso de captura">
        <div class="pasos-lista">
            <button type="button" class="paso-pildora paso-pildora--activo" data-paso="1">
                1. Plan y programa
            </button>
            <button type="button" class="paso-pildora" data-paso="2">
                2. Sector, institución y perfil
            </button>
            <button type="button" class="paso-pildora" data-paso="3">
                3. Situaciones y totales
            </button>
        </div>
        <div class="pasos-progreso">
            <div class="pasos-progreso__barra" id="barra-progreso" style="width: 33.33%;"></div>
        </div>
    </section>

    <form id="form-encuesta-etapa1" action="#" method="POST">
        @csrf

        {{-- Paso 1: Identificación del Plan, Programa y Nivel --}}
        <section class="tarjeta captura-seccion captura-seccion--activa" data-paso-contenido="1">
            <h2 class="tarjeta__titulo">Plan, programa y nivel académico</h2>

            <div class="captura-grid">
                <div class="captura-campo">
                    <label for="plan">Plan</label>
                    <select id="plan" name="plan">
                        <option value="">Selecciona un plan</option>
                        <option value="2004">2004</option>
                        <option value="2010">2010</option>
                    </select>
                </div>

                <div class="captura-campo">
                    <label for="nivel">Nivel</label>
                    <select id="nivel" name="nivel">
                        <option value="">Selecciona el nivel</option>
                        <option value="Licenciatura" selected>Licenciatura</option>
                        <option value="Posgrado">Posgrado</option>
                    </select>
                </div>

                <div class="captura-campo captura-campo--completo">
                    <label for="programa">Programa</label>
                    <select id="programa" name="programa">
                        <option value="">Selecciona un programa</option>
                        <option value="INGENIERÍA EN GESTIÓN EMPRESARIAL-IGEM-2009-201">INGENIERÍA EN GESTIÓN EMPRESARIAL-IGEM-2009-201</option>
                        <option value="ARQUITECTURA-ARQU-2010-204">ARQUITECTURA-ARQU-2010-204</option>
                        <option value="INGENIERÍA ELECTROMECÁNICA-IEME-2010-210">INGENIERÍA ELECTROMECÁNICA-IEME-2010-210</option>
                        <option value="GASTRONOMÍA-GAST-2010-215">GASTRONOMÍA-GAST-2010-215</option>
                        <option value="INGENIERÍA EN INDUSTRIAS ALIMENTARIAS-IIAL-2010-219">INGENIERÍA EN INDUSTRIAS ALIMENTARIAS-IIAL-2010-219</option>
                        <option value="INGENIERÍA EN SISTEMAS COMPUTACIONALES-ISIC-2010-224">INGENIERÍA EN SISTEMAS COMPUTACIONALES-ISIC-2010-224</option>
                        <option value="INGENIERÍA INDUSTRIAL-IIND-2010-227">INGENIERÍA INDUSTRIAL-IIND-2010-227</option>
                        <option value="LICENCIATURA EN ADMINISTRACIÓN-LADM-2010-234">LICENCIATURA EN ADMINISTRACIÓN-LADM-2010-234</option>
                    </select>
                </div>
            </div>

            <div class="captura-acciones">
                <button type="button" class="boton boton--secundario" data-ir-paso="anterior" disabled>
                    Anterior
                </button>

                <div class="captura-acciones__derecha">
                    <button type="button" class="boton boton--secundario" id="btn-guardar-avance">
                        Guardar avance
                    </button>
                    <button type="button" class="boton boton--primario" data-ir-paso="siguiente">
                        Siguiente
                    </button>
                </div>
            </div>
        </section>

        {{-- Paso 2: Conteos de Sector, Institución y A su perfil --}}
        <section class="tarjeta captura-seccion" data-paso-contenido="2" hidden>
            <h2 class="tarjeta__titulo">Sector, institución y afinidad al perfil</h2>

            <div class="captura-grid">
                <div class="captura-campo">
                    <label for="sector_educativo">Sector — Educativo</label>
                    <input id="sector_educativo" name="sector_educativo" type="number" min="0" value="0" class="js-conteo-ubicados">
                </div>

                <div class="captura-campo">
                    <label for="sector_primario">Sector — Primario</label>
                    <input id="sector_primario" name="sector_primario" type="number" min="0" value="0" class="js-conteo-ubicados">
                </div>

                <div class="captura-campo">
                    <label for="sector_secundario">Sector — Secundario</label>
                    <input id="sector_secundario" name="sector_secundario" type="number" min="0" value="0" class="js-conteo-ubicados">
                </div>

                <div class="captura-campo">
                    <label for="sector_terciario">Sector — Terciario</label>
                    <input id="sector_terciario" name="sector_terciario" type="number" min="0" value="0" class="js-conteo-ubicados">
                </div>

                <div class="captura-campo">
                    <label for="institucion_publica">Institución — Pública</label>
                    <input id="institucion_publica" name="institucion_publica" type="number" min="0" value="0">
                </div>

                <div class="captura-campo">
                    <label for="institucion_privada">Institución — Privada</label>
                    <input id="institucion_privada" name="institucion_privada" type="number" min="0" value="0">
                </div>

                <div class="captura-campo">
                    <label for="perfil_si">A su perfil — Sí</label>
                    <input id="perfil_si" name="perfil_si" type="number" min="0" value="0">
                </div>

                <div class="captura-campo">
                    <label for="perfil_no">A su perfil — No</label>
                    <input id="perfil_no" name="perfil_no" type="number" min="0" value="0">
                </div>

                <div class="captura-campo captura-campo--completo">
                    <label for="perfil_parcial">A su perfil — Parcial</label>
                    <input id="perfil_parcial" name="perfil_parcial" type="number" min="0" value="0">
                </div>
            </div>

            <div class="captura-acciones">
                <button type="button" class="boton boton--secundario" data-ir-paso="anterior">
                    Anterior
                </button>

                <div class="captura-acciones__derecha">
                    <button type="button" class="boton boton--secundario" id="btn-guardar-avance-paso2">
                        Guardar avance
                    </button>
                    <button type="button" class="boton boton--primario" data-ir-paso="siguiente">
                        Siguiente
                    </button>
                </div>
            </div>
        </section>

        {{-- Paso 3: Otras situaciones y Totales --}}
        <section class="tarjeta captura-seccion" data-paso-contenido="3" hidden>
            <h2 class="tarjeta__titulo">Estudiantes, sin empleo, sin ubicar y totales</h2>

            <div class="captura-grid">
                <div class="captura-campo">
                    <label for="estudiantes">Estudiantes</label>
                    <input id="estudiantes" name="estudiantes" type="number" min="0" value="0" class="js-total-egresados">
                </div>

                <div class="captura-campo">
                    <label for="sin_empleo">Sin Empleo</label>
                    <input id="sin_empleo" name="sin_empleo" type="number" min="0" value="0" class="js-total-egresados">
                </div>

                <div class="captura-campo">
                    <label for="sin_ubicar">Sin Ubicar</label>
                    <input id="sin_ubicar" name="sin_ubicar" type="number" min="0" value="0" class="js-sin-ubicar">
                </div>

                <div class="captura-campo">
                    <label for="total_ubicados">Total Ubicados</label>
                    <input id="total_ubicados" name="total_ubicados" type="number" value="0" readonly>
                </div>

                <div class="captura-campo">
                    <label for="totales_sin_ubicar">Totales Sin Ubicar</label>
                    <input id="totales_sin_ubicar" name="totales_sin_ubicar" type="number" value="0" readonly>
                </div>

                <div class="captura-campo">
                    <label for="total_egresados">Total Egresados</label>
                    <input id="total_egresados" name="total_egresados" type="number" value="0" readonly>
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
@endsection