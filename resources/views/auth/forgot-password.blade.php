@extends('layouts.guest')

@section('titulo', 'Recuperar contraseña')

@push('estilos')
    @vite('resources/css/pages/auth.css')
@endpush

@section('contenido')
<main class="autenticacion">
    <section class="autenticacion__tarjeta">
        <img class="autenticacion__logo" src="{{ asset('images/logo-its.png') }}" alt="Logo del ITSCC">
        <h1 class="autenticacion__titulo">Recuperar contraseña</h1>
        <p class="autenticacion__subtitulo">Te enviaremos un código de verificación a tu correo.</p>

        @if ($errors->any())
            <div class="alerta-banner visible" role="alert">
                <span>{{ $errors->first() }}</span>
            </div>
        @elseif (session('status'))
            <div class="alerta-banner alerta-exito visible" role="status">
                <span>{{ session('status') }}</span>
            </div>
        @endif

        <form class="autenticacion__formulario" method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="campo">
                <label class="campo__etiqueta" for="correo">Correo</label>
                <input class="campo__entrada" id="correo" name="correo" type="email"
                       value="{{ old('correo') }}" placeholder="correo@ejemplo.com"
                       autocomplete="username" required autofocus>
            </div>

            <button class="boton boton--primario" type="submit">Enviar código</button>
        </form>

        <a class="autenticacion__enlace autenticacion__enlace--centrado" href="{{ route('password.reset') }}">Ya tengo un código</a>
        <a class="autenticacion__enlace autenticacion__enlace--centrado" href="{{ route('login') }}">Volver a iniciar sesión</a>
    </section>
</main>
@endsection