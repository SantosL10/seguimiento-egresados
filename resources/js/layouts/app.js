function iniciarMenuLateral() {
    const aplicacion = document.querySelector('#aplicacion');
    if (!aplicacion) return;

    const botonAbrir = document.querySelector('[data-abrir-menu]');
    const fondo = document.querySelector('[data-cerrar-menu]');
    const claseAbierto = 'aplicacion--menu-abierto';

    botonAbrir?.addEventListener('click', () => aplicacion.classList.add(claseAbierto));
    fondo?.addEventListener('click', () => aplicacion.classList.remove(claseAbierto));
    document.addEventListener('keydown', (evento) => {
        if (evento.key === 'Escape') aplicacion.classList.remove(claseAbierto);
    });
}

document.addEventListener('DOMContentLoaded', iniciarMenuLateral);