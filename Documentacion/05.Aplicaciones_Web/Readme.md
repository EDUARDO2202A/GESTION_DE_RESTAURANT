# Desarrollo de Aplicaciones Web — MipiWeb (Rincón del Sabor)

Resumen de cómo el sistema cumple los lineamientos de la materia **Desarrollo de Aplicaciones Web**.

---

## 1. FrontEnd (HTML5, CSS3 y JavaScript)

### 1.1 HTML5 semántico
Todas las pantallas (`vistas/*.php`) están armadas con etiquetas semánticas de HTML5 (`<header>`, `<nav>`, `<main>`, `<section>`, `<article>`, `<aside>`, `<footer>`), validaciones nativas en formularios (`required`, `min`, `max`, `pattern`) y atributos de accesibilidad (`aria-label`, `role="status"`).

### 1.2 CSS3 externo y uniforme
El diseño de toda la página vive en hojas de estilo externas dentro de `vistas/assets/css/`, usando variables compartidas para mantener los mismos colores y tipografías (`Outfit` y `DM Sans`):

- **Base compartida:** `variables-publicas.css` y `variables-pos.css`.
- **Sitio público:** `inicio.css`, `navidad.css`, `pedido_domicilio.css`.
- **Punto de venta:** `estilos.css`, `panel.css`, `pedidos.css`, `menu_pos.css`, `usuarios_pos.css`, `caja.css`, `ticket.css`, `reservaciones_pos.css`, `reporte_ventas.css`, `galeria_pos.css`.
- **Responsivo:** Adaptado a celular, tablet y computadora con `@media` queries y carrusel horizontal deslizable en el menú.

### 1.3 JavaScript (interactividad sin recargar)
En `assets/` separamos el JavaScript por módulo para que la página responda al instante:

**Sitio público:**
- **`inicio.js`**: Menú móvil, animaciones al bajar, validación de fechas futuras en reservaciones y filtro doble (*Tipo → Categoría*).
- **`reservas_disponibilidad.js`**: Consulta al servidor en segundo plano (`fetch`) para mostrar en vivo las mesas libres según fecha, hora y personas.
- **`pedido_domicilio.js`**: Carrito temporal en la memoria del navegador (suma, resta y calcula el total al instante) que al confirmar se envía en JSON a PHP.

**Punto de venta (POS):**
- **`pedidos_pos.js`**: Buscador instantáneo, filtros por categoría y cálculo en vivo del pedido actual.
- **`caja_pos.js`**: Registra cobros por AJAX sin recargar la pantalla y muestra el enlace directo al ticket.
- **`pos_scroll.js`**: Guarda la altura del scroll al enviar formularios para no regresar hasta arriba de la página.

---

## 2. BackEnd y Despliegue en la Nube

- **BackEnd:** PHP 8 organizado en **Modelo – Vista – Controlador (MVC)** (`modelos/`, `vistas/`, `controladores/`).
- **Base de datos:** **PostgreSQL** alojado en **Supabase**, conectado mediante **PDO** con sentencias preparadas y transacciones (`modelos/conexion.php`).
- **Servidor en línea:** Publicado en **Render** con `Dockerfile` conectado a la rama `main`:
  - URL: `https://mipiweb-sitio-web-para-restaurant.onrender.com`

---

## 3. Funcionalidades del Sistema

### 3.1 Roles de usuario (`config/verificar_sesion.php`)
- **Cliente (público):** Explora el menú filtrado, pide a domicilio (`pedido_domicilio.php`) y reserva mesas disponibles (`inicio.php`).
- **Mesero:** Toma pedidos en mesa o para llevar y cambia el estado de mesas y pedidos (`pedidos.php`).
- **Cajero:** Abre y cierra turnos de caja, cobra pedidos, imprime tickets (`caja_pos.php`, `ticket.php`) y gestiona reservaciones.
- **Administrador:** Acceso total a todos los módulos, incluyendo usuarios, menú, galería y reportes.

### 3.2 Controles de formulario (más de 5 tipos)
Se utilizan **11 controles distintos** en el sistema:
- **Texto (`text`), teléfono (`tel`) y áreas de texto (`textarea`):** Para capturar datos del cliente, dirección y referencias en reservaciones y pedidos a domicilio.
- **Fecha (`date`), hora (`time`) y listas desplegables (`<select>`):** Para elegir horario, personas, mesas y filtrar categorías.
- **Búsqueda (`search`) y numéricos (`number`):** Para buscar platillos, poner precios y contar cantidades en el POS.
- **Contraseña (`password`), archivos (`file`), campos ocultos (`hidden`) y botones (`<button>`):** Para login, subida de fotos del menú, tokens de seguridad CSRF y acciones del sistema.

### 3.3 Categorías y catálogo
El menú se divide en **3 tipos** (*Comidas*, *Bebidas* y *Postres*) con múltiples categorías (*Entradas, Pastas, Hamburguesas, Cortes, Naturales, Embotellados, Cervezas, Cocteles con/sin alcohol, Vinos y Postres*). Cada producto tiene ID, nombre, descripción, precio, imagen, disponibilidad y categoría.

### 3.4 Operaciones CRUD
En todo el sistema se aplican las 4 operaciones básicas (**Crear, Leer, Actualizar y Eliminar**) siguiendo el flujo `Vista → Controlador → Modelo`:

- **CRUD completo:** en **Menú/Categorías** (`menu_pos.php`) y **Galería** (`galeria_pos.php`), donde se puede crear, listar, editar, pausar o eliminar si no hay ventas ligadas.
- **Borrado lógico (desactivar/cancelar):** en **Usuarios** (`usuarios_pos.php`), **Pedidos** (`pedidos.php`), **Caja** (`caja_pos.php`) y **Reservaciones** (`reservaciones_pos.php`), donde en lugar de borrar filas con `DELETE`, se cambia su estado con `UPDATE` para no perder el historial de ventas ni los tickets.

### 3.5 Reportes (`vistas/reportes_pos.php`)
Permite filtrar por rango de fechas para consultar:
- Total cobrado en pagos vs. total en pedidos no cancelados.
- Ventas por día desglosadas por método de pago (efectivo, tarjeta y transferencia).
- Historial y total cobrado por turno de caja y cajero.
- Ranking de productos más vendidos (unidades e ingresos).
