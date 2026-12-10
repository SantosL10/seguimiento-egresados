document.addEventListener('DOMContentLoaded', () => {
    const inputBusqueda = document.getElementById('filtro-busqueda');
    const selectRol = document.getElementById('filtro-rol');
    const selectEstado = document.getElementById('filtro-estado');

    const filasUsuario = Array.from(document.querySelectorAll('#tabla-usuarios tbody tr[data-id]'));
    const filaSinCoincidencias = document.getElementById('fila-sin-coincidencias');

    const btnNuevoUsuario = document.getElementById('btn-nuevo-usuario');
    const modalUsuario = document.getElementById('modal-usuario');
    const modalUsuarioTitulo = document.getElementById('modal-usuario-titulo');
    const formUsuario = document.getElementById('form-usuario');
    const cerrarModalUsuario = document.getElementById('cerrar-modal-usuario');
    const cancelarModalUsuario = document.getElementById('cancelar-modal-usuario');

    const inputId = document.getElementById('usuario-id');
    const inputNombre = document.getElementById('usuario-nombre');
    const inputCorreo = document.getElementById('usuario-correo');
    const selectUsuarioRol = document.getElementById('usuario-rol');
    const campoCarreraContenedor = document.getElementById('campo-carrera-contenedor');
    const selectCarrera = document.getElementById('usuario-carrera');
    const inputPassword = document.getElementById('usuario-password');
    const labelPassword = document.getElementById('label-usuario-password');

    const modalEstado = document.getElementById('modal-estado');
    const modalEstadoTitulo = document.getElementById('modal-estado-titulo');
    const modalEstadoMensaje = document.getElementById('modal-estado-mensaje');
    const cerrarModalEstado = document.getElementById('cerrar-modal-estado');
    const cancelarModalEstado = document.getElementById('cancelar-modal-estado');
    const btnConfirmarEstado = document.getElementById('confirmar-cambio-estado');

    let filaObjetivoEstado = null;
    let accionObjetivoEstado = null;

    const normalizar = (texto) => (texto || '').toString().trim().toLowerCase();

    const aplicarFiltros = () => {
        const texto = normalizar(inputBusqueda?.value);
        const rolElegido = selectRol?.value || '';
        const estadoElegido = selectEstado?.value || '';

        let visibles = 0;

        filasUsuario.forEach((fila) => {
            const nombre = normalizar(fila.dataset.nombre);
            const correo = normalizar(fila.dataset.correo);
            const rol = fila.dataset.rol || '';
            const estado = fila.dataset.estado || '';

            const coincideTexto = !texto || nombre.includes(texto) || correo.includes(texto);
            const coincideRol = !rolElegido || rol === rolElegido;
            const coincideEstado = !estadoElegido || estado === estadoElegido;

            const mostrar = coincideTexto && coincideRol && coincideEstado;
            fila.hidden = !mostrar;
            if (mostrar) visibles += 1;
        });

        if (filaSinCoincidencias) {
            filaSinCoincidencias.hidden = visibles > 0 || filasUsuario.length === 0;
        }
    };

    const alternarCampoCarrera = () => {
        const esJefeCarrera = selectUsuarioRol?.value === 'Jefe de carrera';
        if (campoCarreraContenedor) {
            campoCarreraContenedor.hidden = !esJefeCarrera;
        }
        if (!esJefeCarrera && selectCarrera) {
            selectCarrera.value = '';
        }
    };

    const abrirModalCrear = () => {
        formUsuario?.reset();
        if (inputId) inputId.value = '';
        if (modalUsuarioTitulo) modalUsuarioTitulo.textContent = 'Nuevo usuario';
        if (labelPassword) labelPassword.textContent = 'Contraseña';
        if (inputPassword) inputPassword.required = true;
        alternarCampoCarrera();
        if (modalUsuario) modalUsuario.hidden = false;
        inputNombre?.focus();
    };

    const abrirModalEditar = (fila) => {
        formUsuario?.reset();
        if (inputId) inputId.value = fila.dataset.id || '';
        if (inputNombre) inputNombre.value = fila.dataset.nombre || '';
        if (inputCorreo) inputCorreo.value = fila.dataset.correo || '';
        if (selectUsuarioRol) selectUsuarioRol.value = fila.dataset.rol || '';
        alternarCampoCarrera();
        if (selectCarrera && fila.dataset.rol === 'Jefe de carrera') {
            selectCarrera.value = fila.dataset.carrera || '';
        }
        if (modalUsuarioTitulo) modalUsuarioTitulo.textContent = 'Editar usuario';
        if (labelPassword) labelPassword.textContent = 'Nueva contraseña (opcional)';
        if (inputPassword) inputPassword.required = false;
        if (modalUsuario) modalUsuario.hidden = false;
        inputNombre?.focus();
    };

    const cerrarModal = (modal) => {
        if (modal) modal.hidden = true;
    };

    inputBusqueda?.addEventListener('input', aplicarFiltros);
    selectRol?.addEventListener('change', aplicarFiltros);
    selectEstado?.addEventListener('change', aplicarFiltros);

    selectUsuarioRol?.addEventListener('change', alternarCampoCarrera);

    btnNuevoUsuario?.addEventListener('click', abrirModalCrear);

    document.querySelectorAll('.js-editar-usuario').forEach((btn) => {
        btn.addEventListener('click', () => {
            const fila = btn.closest('tr[data-id]');
            if (fila) abrirModalEditar(fila);
        });
    });

    document.querySelectorAll('.js-cambiar-estado').forEach((btn) => {
        btn.addEventListener('click', () => {
            const fila = btn.closest('tr[data-id]');
            if (!fila) return;

            filaObjetivoEstado = fila;
            accionObjetivoEstado = btn.dataset.accion;

            const nombre = fila.dataset.nombre || 'este usuario';
            if (accionObjetivoEstado === 'baja') {
                if (modalEstadoTitulo) modalEstadoTitulo.textContent = 'Dar de baja usuario';
                if (modalEstadoMensaje) {
                    modalEstadoMensaje.textContent = `¿Deseas dar de baja a ${nombre}? El usuario dejará de tener acceso al sistema.`;
                }
            } else {
                if (modalEstadoTitulo) modalEstadoTitulo.textContent = 'Reactivar usuario';
                if (modalEstadoMensaje) {
                    modalEstadoMensaje.textContent = `¿Deseas reactivar a ${nombre}? El usuario recuperará su acceso según su rol.`;
                }
            }

            if (modalEstado) modalEstado.hidden = false;
        });
    });

    [cerrarModalUsuario, cancelarModalUsuario].forEach((btn) => {
        btn?.addEventListener('click', () => cerrarModal(modalUsuario));
    });

    [cerrarModalEstado, cancelarModalEstado].forEach((btn) => {
        btn?.addEventListener('click', () => {
            filaObjetivoEstado = null;
            accionObjetivoEstado = null;
            cerrarModal(modalEstado);
        });
    });

    btnConfirmarEstado?.addEventListener('click', () => {
        // Por ahora solo cierra el modal y limpia la selección en UI;
        // la actualización real se conectará cuando entremos al controlador y base de datos.
        filaObjetivoEstado = null;
        accionObjetivoEstado = null;
        cerrarModal(modalEstado);
    });

    formUsuario?.addEventListener('submit', (e) => {
        e.preventDefault();
        // Interacción frontend lista; el envío real al backend se conecta en el siguiente paso.
        cerrarModal(modalUsuario);
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            if (modalUsuario && !modalUsuario.hidden) cerrarModal(modalUsuario);
            if (modalEstado && !modalEstado.hidden) {
                filaObjetivoEstado = null;
                accionObjetivoEstado = null;
                cerrarModal(modalEstado);
            }
        }
    });
});