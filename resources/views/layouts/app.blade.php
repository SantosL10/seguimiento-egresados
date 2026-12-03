<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Panel') | ITSCC</title>
    @vite(['resources/css/base.css', 'resources/css/components.css', 'resources/css/layouts/app.css'])
    @stack('estilos')
</head>
<body>
    <div class="franja-superior"></div>

    <div class="aplicacion" id="aplicacion">
        @include('partials.sidebar')

        <div class="aplicacion__principal">
            @include('partials.topbar')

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