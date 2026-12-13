@extends('layouts.guest')

@section('titulo', 'Iniciar sesión')

@push('estilos')
    @vite('resources/css/pages/auth.css')
@endpush

@push('scripts')
    @vite('resources/js/pages/login.js')
@endpush

@section('contenido')
<main class="autenticacion">
    <section class="autenticacion__tarjeta">
        <img class="autenticacion__logo" src="{{ asset('images/logo-its.png') }}" alt="Logo del ITSCC">
        <h1 class="autenticacion__titulo">Seguimiento de egresados</h1>
        <p class="autenticacion__subtitulo">Instituto Tecnológico Superior de Ciudad Constitución</p>

        @if ($errors->any())
            <div class="alerta-banner visible" role="alert">
                <span>{{ $errors->first() }}</span>
            </div>
        @elseif (session('status'))
            <div class="alerta-banner alerta-exito visible" role="status">
                <span>{{ session('status') }}</span>
            </div>
        @endif

        <form class="autenticacion__formulario" method="POST" action="{{ route('login.store') }}">
            @csrf
            <div class="campo">
                <label class="campo__etiqueta" for="correo">Correo</label>
                <input class="campo__entrada" id="correo" name="correo" type="email"
                       value="{{ old('correo') }}" placeholder="correo@ejemplo.com"
                       autocomplete="username" required autofocus>
            </div>

            <div class="campo">
                <label class="campo__etiqueta" for="contrasena">Contraseña</label>
                <div class="campo__control">
                    <input class="campo__entrada" id="contrasena" name="password" type="password"
                        placeholder="Contraseña" autocomplete="current-password" required>
                    <button class="campo__alternar" type="button" data-alternar-contrasena
                            aria-label="Mostrar contraseña">
                        <svg class="campo__icono" data-icono-mostrar viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg class="campo__icono campo__icono--oculto" data-icono-ocultar viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a21.77 21.77 0 0 1 5.06-5.94"/>
                            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a21.85 21.85 0 0 1-2.16 3.19"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                    </button>
                </div>
                <a class="autenticacion__enlace" href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a>
            </div>

            <button class="boton boton--primario" type="submit">Iniciar sesión</button>
        </form>

        <p class="autenticacion__pie">Tecnológico Nacional de México</p>
    </section>
</main>
@endsection