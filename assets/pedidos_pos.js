// ===== PEDIDOS POS =====

document.addEventListener("DOMContentLoaded", () => {

    // -----------------------------
    // PANELES SUPERIORES
    // -----------------------------

    const botonesPanel = document.querySelectorAll("[data-panel]");
    const paneles = document.querySelectorAll(".panel-extra");
    const clavePanel = "pos_panel_abierto";

    function cerrarPaneles() {
        paneles.forEach(panel => {
            panel.hidden = true;
        });

        botonesPanel.forEach(boton => {
            boton.setAttribute("aria-expanded", "false");
        });
    }

    function abrirPanel(idPanel) {
        const panel = document.getElementById(idPanel);
        const boton = document.querySelector(`[data-panel="${idPanel}"]`);
        if (!panel || !boton) return;

        cerrarPaneles();
        panel.hidden = false;
        boton.setAttribute("aria-expanded", "true");
    }

    // Restaurar panel si se acaba de enviar un formulario desde adentro
    const panelGuardado = sessionStorage.getItem(clavePanel);
    if (panelGuardado) {
        sessionStorage.removeItem(clavePanel);
        try {
            const datos = JSON.parse(panelGuardado);
            if (Date.now() - datos.t < 30000 && datos.id) {
                abrirPanel(datos.id);
            }
        } catch (_) {}
    }

    botonesPanel.forEach(boton => {
        if (!boton.hasAttribute("aria-expanded")) {
            boton.setAttribute("aria-expanded", "false");
        }

        boton.addEventListener("click", () => {
            const panel = document.getElementById(boton.dataset.panel);
            if (!panel) return;

            const estabaCerrado = panel.hidden;
            cerrarPaneles();

            if (estabaCerrado) {
                abrirPanel(boton.dataset.panel);
            }
        });
    });

    document.querySelectorAll(".cerrar-panel").forEach(boton => {
        boton.addEventListener("click", cerrarPaneles);
    });

    // Guardar qué panel estaba abierto al enviar un formulario dentro de él
    document.addEventListener("submit", evento => {
        const panelPadre = evento.target.closest(".panel-extra");
        if (panelPadre && panelPadre.id) {
            sessionStorage.setItem(
                clavePanel,
                JSON.stringify({ id: panelPadre.id, t: Date.now() })
            );
        } else {
            sessionStorage.removeItem(clavePanel);
        }
    });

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

    const productos = document.querySelectorAll(".producto-fila");
    const buscador = document.getElementById("buscar-producto");
    const resumen = document.getElementById("resumen-productos");
    const totalElemento = document.getElementById("total-pedido");
    const registrar = document.getElementById("registrar-pedido");
    const formulario = document.getElementById("form-nuevo-pedido");

    const formatoDinero = new Intl.NumberFormat("es-MX", {
        style: "currency",
        currency: "MXN"
    });

    function actualizarResumen() {
        let total = 0;
        let cantidadProductos = 0;

        resumen.replaceChildren();

        productos.forEach(producto => {
            const input = producto.querySelector(".cantidad");
            const cantidad = Number(input.value) || 0;
            const precio = Number(producto.dataset.precio);
            const nombre = producto.dataset.nombre;

            producto.classList.toggle("seleccionado", cantidad > 0);

            if (cantidad <= 0) return;

            cantidadProductos += cantidad;
            const subtotal = cantidad * precio;
            total += subtotal;

            const fila = document.createElement("div");
            fila.className = "resumen-item";

            const descripcion = document.createElement("span");
            descripcion.textContent = `${cantidad} × ${nombre}`;

            const importe = document.createElement("strong");
            importe.textContent = formatoDinero.format(subtotal);

            fila.append(descripcion, importe);
            resumen.appendChild(fila);
        });

        if (cantidadProductos === 0) {
            const mensaje = document.createElement("p");
            mensaje.className = "resumen-vacio";
            mensaje.textContent = "No has agregado productos.";
            resumen.appendChild(mensaje);
        }

        totalElemento.textContent = formatoDinero.format(total);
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
    // BUSCAR Y FILTRAR PRODUCTOS
    // -----------------------------

    const filtroTipoPos = document.getElementById("filtro-tipo-pos");
    const filtroCatPos = document.getElementById("filtro-categoria-pos");
    const opcionesCatPos = filtroCatPos ? Array.from(filtroCatPos.options) : [];

    function actualizarCategoriasPos() {
        if (!filtroTipoPos || !filtroCatPos) return;

        const tipoSel = filtroTipoPos.value;

        filtroCatPos.hidden = (tipoSel === "postres");
        if (tipoSel === "postres") {
            filtroCatPos.value = "todas";
            return;
        }

        opcionesCatPos.forEach(op => {
            if (op.value === "todas") {
                op.hidden = false;
                op.disabled = false;
                return;
            }
            const coincide = tipoSel === "todos" || op.dataset.tipo === tipoSel;
            op.hidden = !coincide;
            op.disabled = !coincide;
        });

        const actual = filtroCatPos.options[filtroCatPos.selectedIndex];
        if (actual && actual.disabled) {
            filtroCatPos.value = "todas";
        }
    }

    function filtrarCatalogo() {
        const texto = buscador.value.toLocaleLowerCase("es").trim();
        const tipoSel = filtroTipoPos ? filtroTipoPos.value : "todos";
        const catSel = filtroCatPos ? filtroCatPos.value : "todas";

        productos.forEach(producto => {
            const nombre = (producto.dataset.nombre || "").toLocaleLowerCase("es");
            const categoria = (producto.dataset.categoria || "").toLocaleLowerCase("es");
            const tipoProd = producto.dataset.tipo || "";
            const idCatProd = producto.dataset.idCategoria || "";

            const coincideTexto = texto === "" || nombre.includes(texto) || categoria.includes(texto);
            const coincideTipo = tipoSel === "todos" || tipoProd === tipoSel;
            const coincideCat = catSel === "todas" || idCatProd === catSel;

            producto.hidden = !(coincideTexto && coincideTipo && coincideCat);
        });
    }

    buscador.addEventListener("input", filtrarCatalogo);

    if (filtroTipoPos) {
        filtroTipoPos.addEventListener("change", () => {
            actualizarCategoriasPos();
            filtrarCatalogo();
        });
    }

    if (filtroCatPos) {
        filtroCatPos.addEventListener("change", filtrarCatalogo);
    }

    // -----------------------------
    // VALIDAR ANTES DE REGISTRAR
    // -----------------------------

    formulario.addEventListener("submit", evento => {
        const hayProductos = Array.from(productos).some(producto => {
            const cantidad = producto.querySelector(".cantidad");
            return Number(cantidad.value) > 0;
        });

        if (!hayProductos) {
            evento.preventDefault();
            return;
        }

        if (tipoPedido.value === "mesa" && !mesaPedido.value) {
            evento.preventDefault();
            mesaPedido.reportValidity();
        }
    });

    actualizarResumen();
});