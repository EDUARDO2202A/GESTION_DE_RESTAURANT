document.addEventListener("DOMContentLoaded", () => {
    const clave = "pos_scroll_" + window.location.pathname;
    const guardado = sessionStorage.getItem(clave);

    if (guardado) {
        sessionStorage.removeItem(clave);
        try {
            const datos = JSON.parse(guardado);
            // Solo restaurar si acaba de recargar (menos de 5 segundos)
            if (Date.now() - datos.t < 30000) {
                window.scrollTo(0, datos.y);
            }
        } catch (_) {}
    }

    document.addEventListener("submit", () => {
        sessionStorage.setItem(
            clave,
            JSON.stringify({ y: window.scrollY, t: Date.now() })
        );
    });
});