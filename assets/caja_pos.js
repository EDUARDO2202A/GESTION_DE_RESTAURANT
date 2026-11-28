
// ===== CAJA POS: COBROS SIN RECARGAR =====

document.addEventListener("DOMContentLoaded", () => {

    const mensaje = document.getElementById(
        "mensaje-caja-ajax"
    );

    // Mostrar confirmaciones o errores.
    function mostrarMensaje(texto, tipo, ticket = null) {
        mensaje.hidden = false;
        mensaje.className =
            tipo === "ok" ? "msg-ok" : "msg-error";

        mensaje.replaceChildren();

        const contenido = document.createElement("span");
        contenido.textContent = texto;

        mensaje.appendChild(contenido);

        if (ticket) {
            const espacio = document.createTextNode("  ");

            const enlace = document.createElement("a");
            enlace.href = ticket;
            enlace.textContent = "Ver / Imprimir ticket";

            mensaje.append(espacio, enlace);
        }
    }

    // Consultar el HTML actualizado desde PHP.
    // Se reemplazan solo las secciones necesarias.
    async function actualizarCaja() {

        const respuesta = await fetch(
            window.location.pathname,
            {
                method: "GET",
                credentials: "same-origin",
                cache: "no-store",
                headers: {
                    "Accept": "text/html"
                }
            }
        );

        if (!respuesta.ok) {
            throw new Error(
                "No se pudo actualizar la información."
            );
        }

        const html = await respuesta.text();

        const documento = new DOMParser().parseFromString(
            html,
            "text/html"
        );

        // Si el servidor redirigió al login,
        // no utilizar ese HTML como contenido del POS.
        if (
            !documento.getElementById("seccion-turno") ||
            !documento.getElementById("seccion-pendientes")
        ) {
            throw new Error(
                "No se pudo obtener el estado actualizado de caja."
            );
        }

        const secciones = [
            "seccion-turno",
            "seccion-pendientes",
            "seccion-pagos"
        ];

        secciones.forEach(id => {
            const actual = document.getElementById(id);
            const nueva = documento.getElementById(id);

            if (actual && nueva) {
                actual.replaceWith(nueva);
            }
        });
    }

    // Escuchar los formularios de cobro.
    // Se usa delegación para que sigan funcionando
    // después de actualizar las secciones.
    document.addEventListener("submit", async evento => {

        const formulario = evento.target.closest(
            ".form-cobro-ajax"
        );

        if (!formulario) return;

        evento.preventDefault();

        // Impedir varios envíos del mismo formulario.
        if (formulario.dataset.procesando === "1") {
            return;
        }

        formulario.dataset.procesando = "1";

        const boton = formulario.querySelector(
            'button[type="submit"]'
        );

        const textoOriginal = boton.textContent;

        boton.disabled = true;
        boton.textContent = "Procesando...";

        // Evitar que otro formulario envíe un
        // segundo pago mientras se procesa el primero.
        const botonesCobro = Array.from(
            document.querySelectorAll(
                ".form-cobro-ajax button[type='submit']"
            )
        );

        botonesCobro.forEach(b => {
            b.disabled = true;
        });

        let pagoConfirmado = false;

        try {

            const respuesta = await fetch(
                formulario.action,
                {
                    method: "POST",
                    body: new FormData(formulario),
                    credentials: "same-origin",
                    headers: {
                        "X-Requested-With": "XMLHttpRequest",
                        "Accept": "application/json"
                    }
                }
            );

            const tipo = respuesta.headers.get(
                "content-type"
            ) || "";

            if (!tipo.includes("application/json")) {
                throw new Error(
                    "No se recibió una respuesta válida. " +
                    "Verifica el estado del pago."
                );
            }

            const datos = await respuesta.json();

            if (!respuesta.ok || !datos.exito) {
                throw new Error(
                    datos.mensaje ||
                    "No fue posible registrar el pago."
                );
            }

            pagoConfirmado = true;

            mostrarMensaje(
                datos.mensaje,
                "ok",
                datos.ticket
            );

            // Refrescar saldos, pedidos y cobros.
            try {
                await actualizarCaja();
            } catch (errorActualizacion) {
                mostrarMensaje(
                    "El pago se registró, pero no se pudo " +
                    "actualizar la información. " +
                    "Actualiza la página antes de realizar otro cobro.",
                    "ok",
                    datos.ticket
                );
            }

        } catch (error) {

            mostrarMensaje(
                error.message ||
                "Ocurrió un error. Verifica el pago antes de reintentarlo.",
                "error"
            );

        } finally {

            // Si la respuesta fue confirmada pero falló
            // la actualización, no reactivar el cobro.
            if (pagoConfirmado) {
                boton.textContent = "Registrado";
            } else {
                boton.textContent = textoOriginal;
                formulario.dataset.procesando = "0";
            }

            // Tras un error de comunicación, evitamos
            // reactivar automáticamente todos los
            // botones: el usuario debe verificar primero.
            if (!pagoConfirmado) {
                botonesCobro.forEach(b => {
                    b.disabled = true;
                });
            }

            if (pagoConfirmado &&
                document.contains(formulario)) {
                boton.disabled = true;
            }
        }
    });
});
