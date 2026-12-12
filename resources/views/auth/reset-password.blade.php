@extends('layouts.guest')

@section('titulo', 'Restablecer contraseña')

@push('estilos')
    @vite('resources/css/pages/auth.css')
@endpush

@section('contenido')
<main class="autenticacion">
    <section class="autenticacion__tarjeta">
        <img class="autenticacion__logo" src="{{ asset('images/logo-its.png') }}" alt="Logo del ITSCC">
        <h1 class="autenticacion__titulo">Restablecer contraseña</h1>
        <p class="autenticacion__subtitulo">Ingresa el código enviado a tu correo y define tu nueva contraseña.</p>

        <form class="autenticacion__formulario" method="POST" action="{{ route('password.update') }}">
            @csrf

            @if (session('status'))
                <p class="campo__exito">{{ session('status') }}</p>
            @endif

            <div class="campo">
                <label class="campo__etiqueta" for="correo">Correo</label>
                <input class="campo__entrada" id="correo" name="correo" type="email"
                       value="{{ old('correo', $correo) }}" placeholder="correo@ejemplo.com"
                       autocomplete="username" required>
                @error('correo')<p class="campo__error">{{ $message }}</p>@enderror
            </div>

            <div class="campo">
                <label class="campo__etiqueta" for="codigo">Código de 6 dígitos</label>
                <input class="campo__entrada" id="codigo" name="codigo" type="text"
                       inputmode="numeric" maxlength="6" pattern="[0-9]{6}"
                       value="{{ old('codigo') }}" placeholder="123456" required autofocus>
                @error('codigo')<p class="campo__error">{{ $message }}</p>@enderror
            </div>

            <div class="campo">
                <label class="campo__etiqueta" for="password">Nueva contraseña</label>
                <input class="campo__entrada" id="password" name="password" type="password"
                       placeholder="Mínimo 8 caracteres" autocomplete="new-password" required>
                @error('password')<p class="campo__error">{{ $message }}</p>@enderror
            </div>

            <div class="campo">
                <label class="campo__etiqueta" for="password_confirmation">Confirmar contraseña</label>
                <input class="campo__entrada" id="password_confirmation" name="password_confirmation"
                       type="password" placeholder="Repite la contraseña" autocomplete="new-password" required>
            </div>

            <button class="boton boton--primario" type="submit">Cambiar contraseña</button>
        </form>

        <a class="autenticacion__enlace autenticacion__enlace--centrado" href="{{ route('password.request') }}">Solicitar otro código</a>
        <a class="autenticacion__enlace autenticacion__enlace--centrado" href="{{ route('login') }}">Volver a iniciar sesión</a>
    </section>
</main>
@endsection