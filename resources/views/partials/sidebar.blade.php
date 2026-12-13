@php
    $usuarioId = session('usuario_id');
    $rolId = $usuarioId ? \App\Models\Usuario::where('id', $usuarioId)->value('rol_id') : null;
    $claveRol = $rolId ? \Illuminate\Support\Facades\DB::table('roles')->where('id', $rolId)->value('clave') : null;

    if ($claveRol === 'jefe_carrera') {
        $elementos = [
            ['etiqueta' => 'Captura', 'ruta' => 'capture.index', 'patron' => 'capture.*'],
        ];
    } else {
        $elementos = [
            ['etiqueta' => 'Inicio', 'ruta' => 'admin.dashboard', 'patron' => 'admin.dashboard'],
            ['etiqueta' => 'Egresados', 'ruta' => 'admin.egresados.index', 'patron' => 'admin.egresados.*'],
            ['etiqueta' => 'Estadísticas', 'ruta' => 'admin.estadisticas.index', 'patron' => 'admin.estadisticas.*'],
        ];

        if ($claveRol === 'administrador') {
            $elementos[] = [
                'etiqueta' => 'Usuarios',
                'ruta' => 'admin.usuarios.index',
                'patron' => 'admin.usuarios.*',
            ];
        }
    }

    $grupos = [
        [
            'titulo' => null,
            'elementos' => $elementos,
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