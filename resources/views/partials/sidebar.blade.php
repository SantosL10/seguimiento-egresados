@php
    // Cuando una pantalla ya exista, se cambia su 'ruta' (null) por el nombre de la ruta.
    $grupos = [
        [
            'titulo' => null,
            'elementos' => [
                ['etiqueta' => 'Inicio', 'ruta' => 'admin.dashboard', 'patron' => 'admin.dashboard'],
                ['etiqueta' => 'Egresados', 'ruta' => 'admin.egresados.index', 'patron' => 'admin.egresados.*'],
                ['etiqueta' => 'Estadísticas', 'ruta' => null, 'patron' => 'admin.estadisticas.*'],
                ['etiqueta' => 'Usuarios', 'ruta' => 'admin.usuarios.index', 'patron' => 'admin.usuarios.*'],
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

    <form class="menu__salir" method="POST" action="#">
        @csrf
        <button class="menu__enlace menu__enlace--boton" type="submit">Cerrar sesión</button>
    </form>
</nav>