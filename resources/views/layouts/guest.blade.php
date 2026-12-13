<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Seguimiento de egresados') | ITSCC</title>
    @vite(['resources/css/base.css', 'resources/css/components.css'])
    @stack('estilos')
</head>
<body>
    @yield('contenido')
    @stack('scripts')
</body>
</html>