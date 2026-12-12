<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Captura') | ITSCC</title>
    @vite(['resources/css/base.css', 'resources/css/components.css', 'resources/css/layouts/app.css'])
    @stack('estilos')
</head>
<body>
    <div class="franja-superior"></div>

    <div class="aplicacion" id="aplicacion">
        @php
            $grupos = [
                [
                    'titulo' => null,
                    'elementos' => [
                        ['etiqueta' => 'Encuesta', 'ruta' => 'encuesta.index', 'patron' => 'encuesta.*'],
                    ],
                ],
            ];
        @endphp

        <nav class="menu" aria-label="Menú principal">
            <p class="menu__titulo">Seguimiento de egresados</p>

            @foreach ($grupos as $grupo)
                @if ($grupo['titulo'])
                    <p class="menu__grupo">{{ $grupo['titulo'] }}</p>
                @endif

                @foreach ($grupo['elementos'] as $elemento)
                    @php
                        $patron = $elemento['patron'] ?? $elemento['ruta'];
                        $activo = $patron ? request()->routeIs($patron) : false;
                    @endphp
                    <a class="menu__enlace {{ $activo ? 'menu__enlace--activo' : '' }}"
                       href="{{ $elemento['ruta'] ? route($elemento['ruta']) : '#' }}"
                       @if ($activo) aria-current="page" @endif>{{ $elemento['etiqueta'] }}</a>
                @endforeach
            @endforeach

            <form class="menu__salir" method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="menu__enlace menu__enlace--boton" type="submit">Cerrar sesión</button>
            </form>
        </nav>

        <div class="aplicacion__principal">
            <header class="barra">
                <button class="barra__menu" type="button" data-abrir-menu aria-label="Abrir menú">☰</button>
                <img class="barra__logo" src="{{ asset('images/logo-its.png') }}" alt="Logo del ITSCC">
                <span class="barra__institucion">Instituto Tecnológico Superior de Ciudad Constitución</span>
                <span class="barra__usuario">Jefe de carrera</span>
            </header>

            <main class="contenido">
                @yield('contenido')
            </main>
        </div>

        <div class="aplicacion__fondo" data-cerrar-menu></div>
    </div>

    @vite('resources/js/layouts/app.js')
    @stack('scripts')
</body>
</html>