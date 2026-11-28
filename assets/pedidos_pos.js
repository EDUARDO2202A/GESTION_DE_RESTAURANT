
// ===== PEDIDOS POS =====

document.addEventListener("DOMContentLoaded", () => {

    // -----------------------------
    // PANELES SUPERIORES
    // -----------------------------

    const botonesPanel = document.querySelectorAll(
        "[data-panel]"
    );

    const paneles = document.querySelectorAll(
        ".panel-extra"
    );

    function cerrarPaneles() {
        paneles.forEach(panel => {
            panel.hidden = true;
        });

        botonesPanel.forEach(boton => {
            boton.setAttribute("aria-expanded", "false");
        });
    }

    botonesPanel.forEach(boton => {
        boton.setAttribute("aria-expanded", "false");

        boton.addEventListener("click", () => {
            const panel = document.getElementById(
                boton.dataset.panel
            );

            if (!panel) return;

            const estabaCerrado = panel.hidden;

            cerrarPaneles();

            if (estabaCerrado) {
                panel.hidden = false;

                boton.setAttribute(
                    "aria-expanded",
                    "true"
                );
            }
        });
    });

    document.querySelectorAll(".cerrar-panel").forEach(
        boton => {
            boton.addEventListener("click", cerrarPaneles);
        }
    );

    // -----------------------------
    // TIPO DE PEDIDO
    // -----------------------------

    const tipoPedido = document.getElementById("tipo-pedido");
    const campoMesa = document.getElementById("campo-mesa");
    const mesaPedido = document.getElementById("mesa-pedido");

    function actualizarTipo() {
        const esMesa = tipoPedido.value === "mesa";

        campoMesa.hidden = !esMesa;
        mesaPedido.required = esMesa;
        mesaPedido.disabled = !esMesa;
    }

    tipoPedido.addEventListener("change", actualizarTipo);

    actualizarTipo();

    // -----------------------------
    // CATÁLOGO DE PRODUCTOS
    // -----------------------------

    const productos = document.querySelectorAll(
        ".producto-fila"
    );

    const buscador = document.getElementById(
        "buscar-producto"
    );

    const resumen = document.getElementById(
        "resumen-productos"
    );

    const totalElemento = document.getElementById(
        "total-pedido"
    );

    const registrar = document.getElementById(
        "registrar-pedido"
    );

    const formulario = document.getElementById(
        "form-nuevo-pedido"
    );

    const formatoDinero = new Intl.NumberFormat(
        "es-MX",
        {
            style: "currency",
            currency: "MXN"
        }
    );

    function actualizarResumen() {
        let total = 0;
        let cantidadProductos = 0;

        resumen.replaceChildren();

        productos.forEach(producto => {
            const input = producto.querySelector(".cantidad");
            const cantidad = Number(input.value) || 0;
            const precio = Number(producto.dataset.precio);
            const nombre = producto.dataset.nombre;

            producto.classList.toggle(
                "seleccionado",
                cantidad > 0
            );

            if (cantidad <= 0) return;

            cantidadProductos += cantidad;

            const subtotal = cantidad * precio;
            total += subtotal;

            const fila = document.createElement("div");
            fila.className = "resumen-item";

            const descripcion = document.createElement("span");
            descripcion.textContent =
                `${cantidad} × ${nombre}`;

            const importe = document.createElement("strong");
            importe.textContent = formatoDinero.format(
                subtotal
            );

            fila.append(descripcion, importe);
            resumen.appendChild(fila);
        });

        if (cantidadProductos === 0) {
            const mensaje = document.createElement("p");
            mensaje.className = "resumen-vacio";
            mensaje.textContent =
                "No has agregado productos.";

            resumen.appendChild(mensaje);
        }

        totalElemento.textContent = formatoDinero.format(
            total
        );

        registrar.disabled = cantidadProductos === 0;
    }

    productos.forEach(producto => {
        const cantidad = producto.querySelector(".cantidad");

        const sumar = producto.querySelector(".btn-sumar");
        const restar = producto.querySelector(".btn-restar");

        sumar.addEventListener("click", () => {
            cantidad.value = Number(cantidad.value) + 1;

            actualizarResumen();
        });

        restar.addEventListener("click", () => {
            const actual = Number(cantidad.value);

            cantidad.value = Math.max(0, actual - 1);

            actualizarResumen();
        });
    });

    // -----------------------------
    // BUSCAR PRODUCTOS
    // -----------------------------

    buscador.addEventListener("input", () => {
        const texto = buscador.value
            .toLocaleLowerCase("es")
            .trim();

        productos.forEach(producto => {
            const nombre = (
                producto.dataset.nombre || ""
            ).toLocaleLowerCase("es");

            const categoria = (
                producto.dataset.categoria || ""
            ).toLocaleLowerCase("es");

            producto.hidden = !(
                nombre.includes(texto) ||
                categoria.includes(texto)
            );
        });
    });

    // -----------------------------
    // VALIDAR ANTES DE REGISTRAR
    // -----------------------------

    formulario.addEventListener("submit", evento => {
        const hayProductos = Array.from(productos).some(
            producto => {
                const cantidad = producto.querySelector(
                    ".cantidad"
                );

                return Number(cantidad.value) > 0;
            }
        );

        if (!hayProductos) {
            evento.preventDefault();
            return;
        }

        if (
            tipoPedido.value === "mesa" &&
            !mesaPedido.value
        ) {
            evento.preventDefault();
            mesaPedido.reportValidity();
        }
    });

    actualizarResumen();
});
