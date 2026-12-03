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
        <p class="autenticacion__subtitulo">Escribe tu correo y te enviaremos un enlace para restablecerla.</p>

        <form class="autenticacion__formulario" method="POST" action="#">
            @csrf
            <div class="campo">
                <label class="campo__etiqueta" for="correo">Correo</label>
                <input class="campo__entrada" id="correo" name="email" type="email"
                       value="{{ old('email') }}" placeholder="correo@ejemplo.com"
                       autocomplete="username" required autofocus>
                @error('email')<p class="campo__error">{{ $message }}</p>@enderror
            </div>

            <button class="boton boton--primario" type="submit">Enviar enlace</button>
        </form>

        <a class="autenticacion__enlace autenticacion__enlace--centrado" href="{{ route('login') }}">Volver a iniciar sesión</a>
    </section>
</main>
@endsection