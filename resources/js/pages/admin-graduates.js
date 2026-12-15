import catalogoUbicaciones from '../../data/ubicaciones-mexico.json';

document.addEventListener('DOMContentLoaded', () => {
    const porId = (id) => document.getElementById(id);

    const formFiltros = porId('form-filtros-egresados');
    const inputBusqueda = porId('buscar-egresado');
    const selectCarrera = porId('filtro-carrera');

    const filasEgresado = Array.from(document.querySelectorAll('#tabla-egresados tbody tr[data-egresado]'));
    const filaSinCoincidencias = porId('fila-sin-coincidencias');

    const modalFormulario = porId('modal-egresado');
    const formulario = porId('form-egresado');
    const tituloFormulario = porId('modal-egresado-titulo');
    const campoMetodo = porId('metodo-egresado');
    const campoModo = porId('modo-egresado');
    const campoId = porId('egresado-id');
    const campoCurp = porId('egresado-curp');
    const cajaErrores = porId('modal-egresado-errores');

    const selectEstado = porId('egresado-estado');
    const selectMunicipio = porId('egresado-municipio');
    const selectCiudad = porId('egresado-ciudad');

    // Especialidad: depende de la carrera elegida en el formulario
    const selectCarreraFormulario = porId('egresado-carrera');
    const selectEspecialidad = porId('egresado-especialidad');
    const especialidadesPorCarrera = JSON.parse(
        porId('especialidades-por-carrera')?.textContent || '{}'
    );

    const modalFicha = porId('modal-ficha');
    const tituloFicha = porId('modal-ficha-titulo');
    const insigniaVerificado = porId('ficha-verificado');

    const CAMPOS_PORCENTAJE = ['dominio_ingles', 'dominio_otro_idioma', 'manejo_paqueteria'];
    // Campos cuyas opciones se arman por código (no se llenan con el .value directo)
    const CAMPOS_DINAMICOS = new Set(['estado', 'municipio', 'ciudad', 'especialidad']);

    const normalizar = (texto) => (texto || '').toString().trim().toLowerCase();

    const mostrar = (modal) => { if (modal) modal.hidden = false; };
    const ocultar = (modal) => { if (modal) modal.hidden = true; };

    const datosDeFila = (elemento) =>
        JSON.parse(elemento.closest('tr[data-egresado]').dataset.egresado);

    // Errores de validación dentro del modal
    const limpiarErrores = () => {
        if (cajaErrores) {
            cajaErrores.hidden = true;
            cajaErrores.innerHTML = '';
        }

        formulario
            .querySelectorAll('.campo-invalido')
            .forEach((campo) => campo.classList.remove('campo-invalido'));
    };

    const mostrarErrores = ({ mensajes = [], campos = [] } = {}) => {
        if (cajaErrores && mensajes.length > 0) {
            cajaErrores.innerHTML = '';

            const titulo = document.createElement('p');
            titulo.className = 'modal-errores__titulo';
            titulo.textContent = mensajes.length === 1 ? 'Revisa este dato:' : 'Revisa estos datos:';

            const lista = document.createElement('ul');
            mensajes.forEach((mensaje) => {
                const item = document.createElement('li');
                item.textContent = mensaje;
                lista.appendChild(item);
            });

            cajaErrores.append(titulo, lista);
            cajaErrores.hidden = false;
        }

        campos.forEach((nombre) => {
            formulario.elements[nombre]?.classList.add('campo-invalido');
        });
    };

    const rellenarSelect = (select, opciones, placeholder, valorSeleccionado = '') => {
        if (!select) return;

        select.innerHTML = '';
        const opcionVacia = document.createElement('option');
        opcionVacia.value = '';
        opcionVacia.textContent = placeholder;
        select.appendChild(opcionVacia);

        const lista = Array.isArray(opciones) ? [...opciones] : [];
        const valorLimpio = (valorSeleccionado ?? '').toString().trim();

        if (valorLimpio && !lista.includes(valorLimpio)) {
            lista.unshift(valorLimpio);
        }

        lista.forEach((item) => {
            const opt = document.createElement('option');
            opt.value = item;
            opt.textContent = item;
            select.appendChild(opt);
        });

        select.disabled = lista.length === 0;
        select.value = valorLimpio && lista.includes(valorLimpio) ? valorLimpio : '';
    };

    const establecerUbicacion = ({ estado = '', municipio = '', ciudad = '' } = {}) => {
        const estados = Object.keys(catalogoUbicaciones);
        rellenarSelect(selectEstado, estados, 'Selecciona un estado', estado);

        const estadoElegido = selectEstado?.value || '';
        const municipiosObj = estadoElegido ? (catalogoUbicaciones[estadoElegido] || {}) : {};
        const municipios = Object.keys(municipiosObj);
        rellenarSelect(selectMunicipio, municipios, 'Selecciona un municipio', municipio);

        const municipioElegido = selectMunicipio?.value || '';
        const ciudades = (estadoElegido && municipioElegido)
            ? (municipiosObj[municipioElegido] || [])
            : [];
        rellenarSelect(selectCiudad, ciudades, 'Selecciona una ciudad', ciudad);
    };

    // Arma las opciones de Especialidad según la carrera elegida en el formulario.
    // Si el egresado ya tenía una especialidad que no está en la lista, se conserva.
    const actualizarEspecialidades = (valorSeleccionado = '') => {
        if (!selectEspecialidad) return;

        const carreraId = selectCarreraFormulario?.value || '';
        const lista = Array.isArray(especialidadesPorCarrera[carreraId])
            ? especialidadesPorCarrera[carreraId]
            : [];

        let placeholder = 'Sin especificar';
        if (!carreraId) {
            placeholder = 'Primero elige una carrera';
        } else if (lista.length === 0) {
            placeholder = 'Esta carrera no tiene especialidades registradas';
        }

        rellenarSelect(selectEspecialidad, lista, placeholder, valorSeleccionado);

        // Siempre habilitado para que se envíe vacío y se pueda limpiar el valor
        selectEspecialidad.disabled = false;
    };

    selectEstado?.addEventListener('change', () => {
        establecerUbicacion({
            estado: selectEstado.value,
            municipio: '',
            ciudad: '',
        });
    });

    selectMunicipio?.addEventListener('change', () => {
        establecerUbicacion({
            estado: selectEstado?.value || '',
            municipio: selectMunicipio.value,
            ciudad: '',
        });
    });

    selectCarreraFormulario?.addEventListener('change', () => {
        actualizarEspecialidades('');
    });

    // Al corregir un campo se le quita el borde rojo
    formulario?.addEventListener('input', (evento) => {
        evento.target.classList?.remove('campo-invalido');
    });
    formulario?.addEventListener('change', (evento) => {
        evento.target.classList?.remove('campo-invalido');
    });

    const aplicarFiltros = () => {
        const texto = normalizar(inputBusqueda?.value);
        const carreraElegida = selectCarrera?.value || '';

        let visibles = 0;

        filasEgresado.forEach((fila) => {
            const datos = JSON.parse(fila.dataset.egresado || '{}');
            const nombre = normalizar(datos.nombre);
            const noControl = normalizar(datos.no_control);
            const carreraId = String(datos.carrera_id ?? '');

            const coincideTexto = !texto || nombre.includes(texto) || noControl.includes(texto);
            const coincideCarrera = !carreraElegida || carreraId === carreraElegida;

            const mostrarFila = coincideTexto && coincideCarrera;
            fila.hidden = !mostrarFila;
            if (mostrarFila) visibles += 1;
        });

        if (filaSinCoincidencias) {
            filaSinCoincidencias.hidden = visibles > 0 || filasEgresado.length === 0;
        }
    };

    const llenarFormulario = (datos) => {
        Object.entries(datos).forEach(([nombre, valor]) => {
            if (CAMPOS_DINAMICOS.has(nombre)) return;
            const campo = formulario.elements[nombre];
            if (!campo || valor === null || valor === undefined || valor === '') return;
            campo.value = valor;
        });

        establecerUbicacion({
            estado: datos.estado || '',
            municipio: datos.municipio || '',
            ciudad: datos.ciudad || '',
        });

        // La carrera ya quedó asignada arriba, así que ahora sí se arma la lista
        actualizarEspecialidades(datos.especialidad || '');
    };

    const abrirCrear = () => {
        limpiarErrores();
        formulario.reset();
        establecerUbicacion({ estado: '', municipio: '', ciudad: '' });
        actualizarEspecialidades();
        formulario.action = formulario.dataset.storeUrl;
        campoMetodo.value = 'POST';
        campoModo.value = 'crear';
        campoId.value = '';
        tituloFormulario.textContent = 'Nuevo egresado';
        mostrar(modalFormulario);
        formulario.elements.no_control?.focus();
    };

    const abrirEditar = (datos) => {
        limpiarErrores();
        formulario.reset();
        llenarFormulario(datos);
        formulario.action = `${formulario.dataset.updateBaseUrl}/${datos.id}`;
        campoMetodo.value = 'PUT';
        campoModo.value = 'editar';
        campoId.value = datos.id;
        tituloFormulario.textContent = 'Editar egresado';
        mostrar(modalFormulario);
        formulario.elements.no_control?.focus();
    };

    const textoParaFicha = (nombre, valor) => {
        if (valor === null || valor === undefined || valor === '') return '—';

        const campo = formulario.elements[nombre];
        if (campo && campo.tagName === 'SELECT') {
            const opcion = Array.from(campo.options).find((o) => o.value === String(valor));
            return opcion ? opcion.textContent.trim() : String(valor);
        }

        if (nombre.startsWith('fecha_')) {
            const [anio, mes, dia] = String(valor).split('-');
            return `${dia}/${mes}/${anio}`;
        }

        if (CAMPOS_PORCENTAJE.includes(nombre)) return `${valor} %`;

        return String(valor);
    };

    const abrirFicha = (datos) => {
        tituloFicha.textContent = datos.nombre || 'Ficha del egresado';

        modalFicha.querySelectorAll('[data-ficha]').forEach((elemento) => {
            const nombre = elemento.dataset.ficha;
            elemento.textContent = textoParaFicha(nombre, datos[nombre]);
        });

        if (insigniaVerificado) {
            insigniaVerificado.textContent = datos.verificado ? 'Verificado' : 'Sin verificar';
            insigniaVerificado.className = datos.verificado
                ? 'insignia insignia--verificado'
                : 'insignia insignia--sin-verificar';
        }

        mostrar(modalFicha);
    };

    inputBusqueda?.addEventListener('input', aplicarFiltros);
    selectCarrera?.addEventListener('change', aplicarFiltros);
    formFiltros?.addEventListener('submit', (evento) => {
        evento.preventDefault();
        aplicarFiltros();
    });

    porId('btn-nuevo-egresado')?.addEventListener('click', abrirCrear);

    document.addEventListener('click', (evento) => {
        const botonEditar = evento.target.closest('.js-editar-egresado');
        if (botonEditar) {
            abrirEditar(datosDeFila(botonEditar));
            return;
        }

        const botonFicha = evento.target.closest('.js-ver-ficha');
        if (botonFicha) {
            abrirFicha(datosDeFila(botonFicha));
        }
    });

    [porId('cerrar-modal-egresado'), porId('cancelar-modal-egresado')].forEach((boton) => {
        boton?.addEventListener('click', () => ocultar(modalFormulario));
    });

    [porId('cerrar-modal-ficha'), porId('cerrar-ficha')].forEach((boton) => {
        boton?.addEventListener('click', () => ocultar(modalFicha));
    });

    campoCurp?.addEventListener('input', () => {
        campoCurp.value = campoCurp.value.toUpperCase();
    });

    document.addEventListener('keydown', (evento) => {
        if (evento.key !== 'Escape') return;
        ocultar(modalFormulario);
        ocultar(modalFicha);
    });

    establecerUbicacion({ estado: '', municipio: '', ciudad: '' });
    actualizarEspecialidades();

    // Reabre el formulario con lo capturado cuando la validación falló
    const bloqueAnterior = porId('egresado-old');
    if (bloqueAnterior) {
        const anterior = JSON.parse(bloqueAnterior.textContent);

        if (anterior._modo === 'editar' && anterior.egresado_id) {
            abrirEditar({ ...anterior, id: anterior.egresado_id });
        } else {
            abrirCrear();
            llenarFormulario(anterior);
        }

        // Muestra los errores dentro del modal y marca los campos
        const bloqueErrores = porId('egresado-errores');
        if (bloqueErrores) {
            mostrarErrores(JSON.parse(bloqueErrores.textContent));
        }
    }

    if (inputBusqueda?.value || selectCarrera?.value) {
        aplicarFiltros();
    }
});