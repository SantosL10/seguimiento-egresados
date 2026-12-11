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
    const inputMetodoUsuario = document.getElementById('metodo-usuario');
    const cerrarModalUsuario = document.getElementById('cerrar-modal-usuario');
    const cancelarModalUsuario = document.getElementById('cancelar-modal-usuario');

    const inputId = document.getElementById('usuario-id');
    const inputNombre = document.getElementById('usuario-nombre');
    const inputCorreo = document.getElementById('usuario-correo');
    const campoRolContenedor = document.getElementById('campo-rol-contenedor');
    const selectUsuarioRol = document.getElementById('usuario-rol');
    const campoCarreraContenedor = document.getElementById('campo-carrera-contenedor');
    const selectCarrera = document.getElementById('usuario-carrera');
    const inputPassword = document.getElementById('usuario-password');
    const labelPassword = document.getElementById('label-usuario-password');

    const modalEstado = document.getElementById('modal-estado');
    const modalEstadoTitulo = document.getElementById('modal-estado-titulo');
    const modalEstadoMensaje = document.getElementById('modal-estado-mensaje');
    const formEstado = document.getElementById('form-estado');
    const cerrarModalEstado = document.getElementById('cerrar-modal-estado');
    const cancelarModalEstado = document.getElementById('cancelar-modal-estado');

    const normalizar = (texto) => (texto || '').toString().trim().toLowerCase();

    const obtenerClaveRolSeleccionado = () => {
        const opcion = selectUsuarioRol?.selectedOptions?.[0];
        return opcion?.dataset?.clave || '';
    };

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
        const esJefeCarrera = obtenerClaveRolSeleccionado() === 'jefe_carrera';

        if (campoCarreraContenedor) {
            campoCarreraContenedor.hidden = !esJefeCarrera;
        }

        if (selectCarrera) {
            selectCarrera.required = esJefeCarrera;
            selectCarrera.disabled = !esJefeCarrera;
            if (!esJefeCarrera) {
                selectCarrera.value = '';
            }
        }
    };

    const abrirModalCrear = () => {
        formUsuario?.reset();
        if (inputId) inputId.value = '';
        if (inputMetodoUsuario) inputMetodoUsuario.value = 'POST';
        if (formUsuario && formUsuario.dataset.storeUrl) {
            formUsuario.action = formUsuario.dataset.storeUrl;
        }
        if (modalUsuarioTitulo) modalUsuarioTitulo.textContent = 'Nuevo usuario';

        if (campoRolContenedor) campoRolContenedor.hidden = false;
        if (selectUsuarioRol) {
            selectUsuarioRol.required = true;
            selectUsuarioRol.disabled = false;
        }

        if (labelPassword) labelPassword.textContent = 'Contraseña';
        if (inputPassword) inputPassword.required = true;
        alternarCampoCarrera();
        if (modalUsuario) modalUsuario.hidden = false;
        inputNombre?.focus();
    };

    const abrirModalEditar = (fila) => {
        formUsuario?.reset();

        const id = fila.dataset.id || '';
        const rolId = fila.dataset.rolId || '';
        const rolClave = fila.dataset.rolClave || '';
        const esAdmin = rolClave === 'administrador';

        if (inputId) inputId.value = id;
        if (inputMetodoUsuario) inputMetodoUsuario.value = 'PUT';
        if (formUsuario && formUsuario.dataset.updateBaseUrl && id) {
            formUsuario.action = `${formUsuario.dataset.updateBaseUrl}/${id}`;
        }
        if (inputNombre) inputNombre.value = fila.dataset.nombre || '';
        if (inputCorreo) inputCorreo.value = fila.dataset.correo || '';

        if (esAdmin) {
            if (campoRolContenedor) campoRolContenedor.hidden = true;
            if (selectUsuarioRol) {
                selectUsuarioRol.required = false;
                selectUsuarioRol.disabled = true;
                selectUsuarioRol.value = '';
            }
            if (campoCarreraContenedor) campoCarreraContenedor.hidden = true;
            if (selectCarrera) {
                selectCarrera.required = false;
                selectCarrera.disabled = true;
                selectCarrera.value = '';
            }
        } else {
            if (campoRolContenedor) campoRolContenedor.hidden = false;
            if (selectUsuarioRol) {
                selectUsuarioRol.required = true;
                selectUsuarioRol.disabled = false;
                selectUsuarioRol.value = rolId;
            }
            alternarCampoCarrera();

            if (selectCarrera && rolClave === 'jefe_carrera') {
                selectCarrera.value = fila.dataset.carreraId || '';
            }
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

            const id = fila.dataset.id || '';
            const accion = btn.dataset.accion;
            const nombre = fila.dataset.nombre || 'este usuario';

            if (formEstado && formEstado.dataset.estadoBaseUrl && id) {
                formEstado.action = `${formEstado.dataset.estadoBaseUrl}/${id}/estado`;
            }

            if (accion === 'baja') {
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
        btn?.addEventListener('click', () => cerrarModal(modalEstado));
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            if (modalUsuario && !modalUsuario.hidden) cerrarModal(modalUsuario);
            if (modalEstado && !modalEstado.hidden) cerrarModal(modalEstado);
        }
    });
});