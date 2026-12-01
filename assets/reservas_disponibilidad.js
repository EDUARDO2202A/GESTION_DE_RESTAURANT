
document.addEventListener('DOMContentLoaded', () => {
    const formulario = document.getElementById('form-reservacion');
    const fecha = document.getElementById('fecha');
    const hora = document.getElementById('hora');
    const personas = document.getElementById('num_personas');
    const contenedor = document.getElementById('mesas-disponibles');
    const mensaje = document.getElementById('mensaje-mesas');
    const idMesa = document.getElementById('id_mesa');
    const confirmar = document.getElementById('confirmar-reserva');

    if (!formulario || !fecha || !hora || !personas ||
        !contenedor || !mensaje || !idMesa || !confirmar) {
        return;
    }

    let solicitudActual = 0;
    let controlador = null;

    function reiniciarSeleccion() {
        idMesa.value = '';
        confirmar.disabled = true;
        contenedor.replaceChildren();
    }

    async function consultarMesas() {
        const numeroSolicitud = ++solicitudActual;

        if (controlador) {
            controlador.abort();
        }

        reiniciarSeleccion();

        if (!fecha.value || !hora.value || !personas.value) {
            mensaje.textContent =
                'Selecciona fecha, hora y número de personas.';
            return;
        }

        const fechaHora = new Date(
            `${fecha.value}T${hora.value}`
        );

        if (
            Number.isNaN(fechaHora.getTime()) ||
            fechaHora <= new Date()
        ) {
            mensaje.textContent =
                'Selecciona una fecha y hora futuras.';
            return;
        }

        mensaje.textContent = 'Consultando mesas disponibles...';

        controlador = new AbortController();

        const parametros = new URLSearchParams({
            fecha: fecha.value,
            hora: hora.value,
            personas: personas.value
        });

        try {
            const respuesta = await fetch(
                '../controladores/DisponibilidadReservasController.php?' +
                parametros.toString(),
                {
                    signal: controlador.signal,
                    cache: 'no-store'
                }
            );

            const datos = await respuesta.json();

            // Ignorar respuestas de consultas anteriores.
            if (numeroSolicitud !== solicitudActual) return;

            if (!respuesta.ok) {
                throw new Error(
                    datos.error || 'No se pudo consultar.'
                );
            }

            const mesas = Array.isArray(datos.mesas)
                ? datos.mesas
                : [];

            if (mesas.length === 0) {
                mensaje.textContent =
                    'No hay mesas disponibles para esa fecha, hora y cantidad de personas.';
                return;
            }

            mensaje.textContent =
                `Encontramos ${mesas.length} mesa(s) disponible(s).`;

            mesas.forEach(mesa => {
                const boton = document.createElement('button');
                boton.type = 'button';
                boton.className = 'mesa-opcion';
                boton.setAttribute('aria-pressed', 'false');

                const titulo = document.createElement('strong');
                titulo.textContent = `Mesa ${mesa.numero}`;

                const capacidad = document.createElement('span');
                capacidad.textContent =
                    `Capacidad: ${mesa.capacidad} personas`;

                boton.append(titulo, capacidad);

                boton.addEventListener('click', () => {
                    contenedor
                        .querySelectorAll('.mesa-opcion')
                        .forEach(opcion => {
                            opcion.classList.remove('seleccionada');
                            opcion.setAttribute('aria-pressed', 'false');
                        });

                    boton.classList.add('seleccionada');
                    boton.setAttribute('aria-pressed', 'true');

                    idMesa.value = mesa.id_mesa;
                    confirmar.disabled = false;

                    mensaje.textContent =
                        `Seleccionaste la mesa ${mesa.numero}.`;
                });

                contenedor.appendChild(boton);
            });

        } catch (error) {
            if (error.name === 'AbortError') return;
            if (numeroSolicitud !== solicitudActual) return;

            mensaje.textContent =
                'No se pudo consultar la disponibilidad. Inténtalo nuevamente.';
        }
    }

    fecha.addEventListener('change', consultarMesas);
    hora.addEventListener('change', consultarMesas);
    personas.addEventListener('change', consultarMesas);

    formulario.addEventListener('submit', evento => {
        if (!idMesa.value || confirmar.disabled) {
            evento.preventDefault();
            mensaje.textContent =
                'Selecciona una mesa disponible antes de confirmar.';
        }
    });

    consultarMesas();
});
