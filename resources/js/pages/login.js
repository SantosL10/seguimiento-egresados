function iniciarAlternarContrasena() {
    const campoContrasena = document.querySelector('#contrasena');
    const botonAlternar = document.querySelector('[data-alternar-contrasena]');
    if (!campoContrasena || !botonAlternar) return;

    const iconoMostrar = botonAlternar.querySelector('[data-icono-mostrar]');
    const iconoOcultar = botonAlternar.querySelector('[data-icono-ocultar]');

    botonAlternar.addEventListener('click', () => {
        const estaOculta = campoContrasena.type === 'password';
        campoContrasena.type = estaOculta ? 'text' : 'password';
        iconoMostrar.classList.toggle('campo__icono--oculto', estaOculta);
        iconoOcultar.classList.toggle('campo__icono--oculto', !estaOculta);
        botonAlternar.setAttribute('aria-label', estaOculta ? 'Ocultar contraseña' : 'Mostrar contraseña');
    });
}

document.addEventListener('DOMContentLoaded', iniciarAlternarContrasena);