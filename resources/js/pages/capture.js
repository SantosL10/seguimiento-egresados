document.addEventListener('DOMContentLoaded', () => {
    const formulario = document.getElementById('form-encuesta-etapa1');
    if (!formulario) {
        return;
    }

    const totalPasos = 4;
    let pasoActual = 1;

    const pildoras = Array.from(document.querySelectorAll('.paso-pildora'));
    const secciones = Array.from(document.querySelectorAll('.captura-seccion'));
    const barraProgreso = document.getElementById('barra-progreso');

    const sectorInputs = Array.from(document.querySelectorAll('.js-conteo-ubicados'));
    const sinUbicarInput = document.getElementById('sin_ubicar');
    const estudiantesInput = document.getElementById('estudiantes');
    const sinEmpleoInput = document.getElementById('sin_empleo');

    const totalUbicadosOutput = document.getElementById('total_ubicados');
    const totalesSinUbicarOutput = document.getElementById('totales_sin_ubicar');
    const totalEgresadosOutput = document.getElementById('total_egresados');

    const enteroSeguro = (elemento) => {
        const valor = parseInt(elemento?.value ?? '0', 10);
        return Number.isNaN(valor) || valor < 0 ? 0 : valor;
    };

    const recalcularTotales = () => {
        const totalEnSector = sectorInputs.reduce((acc, input) => acc + enteroSeguro(input), 0);
        const totalUbicados =
            totalEnSector + enteroSeguro(estudiantesInput) + enteroSeguro(sinEmpleoInput);
        const totalesSinUbicar = enteroSeguro(sinUbicarInput);

        if (totalUbicadosOutput) totalUbicadosOutput.value = totalUbicados;
        if (totalesSinUbicarOutput) totalesSinUbicarOutput.value = totalesSinUbicar;
        if (totalEgresadosOutput) totalEgresadosOutput.value = totalUbicados + totalesSinUbicar;
    };

    const validarPasoActual = () => {
        const seccionActiva = secciones.find(
            (seccion) => Number(seccion.dataset.pasoContenido) === pasoActual
        );
        if (!seccionActiva) {
            return true;
        }

        const campos = Array.from(
            seccionActiva.querySelectorAll('input, select, textarea')
        ).filter((campo) => !campo.disabled && !campo.readOnly && campo.type !== 'hidden');

        for (const campo of campos) {
            if (!campo.reportValidity()) {
                campo.focus();
                return false;
            }
        }

        return true;
    };

    const actualizarVistaPaso = (nuevoPaso) => {
        pasoActual = Math.min(Math.max(nuevoPaso, 1), totalPasos);

        secciones.forEach((seccion) => {
            const pasoSeccion = Number(seccion.dataset.pasoContenido);
            const activa = pasoSeccion === pasoActual;
            seccion.classList.toggle('captura-seccion--activa', activa);
            seccion.hidden = !activa;
        });

        pildoras.forEach((pildora) => {
            const pasoPildora = Number(pildora.dataset.paso);
            pildora.classList.remove('paso-pildora--activo', 'paso-pildora--completado');

            if (pasoPildora === pasoActual) {
                pildora.classList.add('paso-pildora--activo');
            } else if (pasoPildora < pasoActual) {
                pildora.classList.add('paso-pildora--completado');
            }
        });

        if (barraProgreso) {
            barraProgreso.style.width = `${(pasoActual / totalPasos) * 100}%`;
        }

        document.querySelectorAll('[data-ir-paso="anterior"]').forEach((btn) => {
            btn.disabled = pasoActual === 1;
        });
    };

    pildoras.forEach((pildora) => {
        pildora.addEventListener('click', () => {
            const destino = Number(pildora.dataset.paso);
            if (destino > pasoActual && !validarPasoActual()) {
                return;
            }
            actualizarVistaPaso(destino);
        });
    });

    document.querySelectorAll('[data-ir-paso="siguiente"]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!validarPasoActual()) {
                return;
            }
            actualizarVistaPaso(pasoActual + 1);
        });
    });

    document.querySelectorAll('[data-ir-paso="anterior"]').forEach((btn) => {
        btn.addEventListener('click', () => {
            actualizarVistaPaso(pasoActual - 1);
        });
    });

    // Si un campo inválido está en otro paso, se muestra ese paso para que el navegador lo señale
    formulario.addEventListener('invalid', (evento) => {
        const seccion = evento.target.closest('.captura-seccion');
        if (seccion) actualizarVistaPaso(Number(seccion.dataset.pasoContenido));
    }, true);

    [...sectorInputs, sinUbicarInput, estudiantesInput, sinEmpleoInput].forEach((input) => {
        input?.addEventListener('input', recalcularTotales);
    });

    recalcularTotales();
    actualizarVistaPaso(1);
});