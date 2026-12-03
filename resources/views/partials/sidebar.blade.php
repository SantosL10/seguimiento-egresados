@php
    // Cuando una pantalla ya exista, se cambia su 'ruta' (null) por el nombre de la ruta.
    $grupos = [
        [
            'titulo' => null,
            'elementos' => [
                ['etiqueta' => 'Inicio', 'ruta' => 'admin.dashboard'],
                ['etiqueta' => 'Egresados', 'ruta' => null],
                ['etiqueta' => 'Estadísticas', 'ruta' => null],
                ['etiqueta' => 'Usuarios', 'ruta' => null],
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
            @php $activo = $elemento['ruta'] && request()->routeIs($elemento['ruta']); @endphp
            <a class="menu__enlace {{ $activo ? 'menu__enlace--activo' : '' }}"
               href="{{ $elemento['ruta'] ? route($elemento['ruta']) : '#' }}"
               @if ($activo) aria-current="page" @endif>{{ $elemento['etiqueta'] }}</a>
        @endforeach
    @endforeach

    <form class="menu__salir" method="POST" action="#">
        @csrf
        <button class="menu__enlace menu__enlace--boton" type="submit">Cerrar sesión</button>
    </form>
</nav>