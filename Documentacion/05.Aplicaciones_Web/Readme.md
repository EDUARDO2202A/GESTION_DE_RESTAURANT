# Desarrollo de Aplicaciones Web — MipiWeb (Rincón del Sabor)


---

## 1. Arquitectura FrontEnd (HTML5, CSS3 y JavaScript)

### 1.1 Estructura HTML5 semántica
Todas las interfaces públicas y del punto de venta (`vistas/*.php`) están construidas con etiquetas semánticas de HTML5 (`<header>`, `<nav>`, `<main>`, `<section>`, `<article>`, `<aside>`, `<footer>`, `<details>`), correcto anidamiento, atributos de validación nativa (`required`, `min`, `max`, `pattern`, `maxlength`) y accesibilidad (`aria-label`, `aria-expanded`, `role="status"`, `role="alert"`).

### 1.2 Hojas de estilo CSS3 externas y uniformes
La apariencia visual se mantiene uniforme mediante archivos CSS3 externos vinculados en el `<head>` de cada vista, organizados en `vistas/assets/css/`:

- **Variables globales compartidas:** `variables-publicas.css` y `variables-pos.css` (paleta de colores, tipografías `Outfit` y `DM Sans`).
- **Sitio público:** `inicio.css`, `navidad.css`, `pedido_domicilio.css`.
- **Punto de venta (POS):** `estilos.css`, `panel.css`, `pedidos.css`, `menu_pos.css`, `usuarios_pos.css`, `caja.css`, `reservaciones_pos.css`, `reporte_ventas.css`, `galeria_pos.css`.
- **Diseño responsivo:** Adaptación a computadora, tablet y celular mediante `@media` queries y carrusel horizontal deslizable en el catálogo.

### 1.3 Interactividad del lado del cliente (JavaScript)
En la carpeta assets/ separamos el JavaScript por vista para hacer la página rápida y sin recargas innecesarias:

#### Del lado del cliente (página pública)
- **`inicio.js`**: Controla la navegación móvil, las animaciones al hacer scroll, la validación de fechas futuras en reservaciones y el filtro doble enlazado (*Tipo → Categoría*).
- **`reservas_disponibilidad.js`**: Consulta al servidor en segundo plano (`fetch`) para mostrar en vivo qué mesas están libres según fecha, hora y personas.
- **`pedido_domicilio.js`**: Maneja el carrito temporal en la memoria del navegador (suma, resta y calcula el total al instante) y, al confirmar, lo envía en JSON a PHP.

#### Del lado del personal (Punto de Venta)
- **`pedidos_pos.js`**: Incluye el buscador instantáneo, los filtros y el cálculo en vivo del pedido que está armando el mesero.
- **`caja_pos.js`**: Registra los cobros en segundo plano mediante AJAX sin recargar la pantalla y muestra el enlace directo al ticket.
- **`pos_scroll.js`**: Script reutilizable que recuerda la posición vertical de la pantalla al enviar un formulario para evitar que regrese hasta arriba.

---

## 2. BackEnd y Despliegue en la Nube

- **Lenguaje de servidor:** PHP 8 bajo patrón **Modelo – Vista – Controlador (MVC)** (`modelos/`, `vistas/`, `controladores/`).
- **Base de datos:** Base de datos relacional **PostgreSQL** alojada en **Supabase**, accedida mediante **PDO** con sentencias preparadas y transacciones (`modelos/conexion.php`).
- **Publicación en servidor gratuito:** Desplegado en **Render** mediante `Dockerfile` (`php:8.2-apache` + `pdo_pgsql`) conectado a la rama `main` de GitHub:
  - URL pública: `https://mipiweb-sitio-web-para-restaurant.onrender.com`

---

## 3. Cumplimiento Funcional del Sistema

### 3.1 Roles de usuario y control de acceso
El control de acceso se gestiona con sesiones PHP (`config/verificar_sesion.php` y `controladores/LoginController.php`):

| Rol | Alcance dentro del sistema |
| :--- | :--- |
| **Cliente (público)** | Consulta información del restaurante y menú filtrado (`inicio.php`), realiza pedidos a domicilio (`pedido_domicilio.php`) y solicita/confirma reservaciones de mesas libres. |
| **Mesero** | Registra pedidos en mesa o para llevar y administra el estado de mesas y pedidos (`pedidos.php`). |
| **Cajero** | Abre y cierra turnos de caja, registra cobros, genera tickets (`caja_pos.php`, `ticket.php`), gestiona reservaciones (`reservaciones_pos.php`) y atiende pedidos. |
| **Administrador** | Acceso total a todos los módulos, incluyendo gestión de usuarios (`usuarios_pos.php`), menú (`menu_pos.php`), galería (`galeria_pos.php`) y reportes (`reportes_pos.php`). |

### 3.2 Controles de formulario implementados (más de 5 tipos)
- **Texto (`text`), teléfono (`tel`) y áreas de texto (`textarea`):** Para capturar datos del cliente, dirección y referencias en reservaciones y pedidos a domicilio.
- **Fecha (`date`), hora (`time`) y listas desplegables (`<select>`):** Para elegir horario, número de personas, mesas y filtrar categorías.
- **Búsqueda (`search`) y numéricos (`number`):** Para buscar platillos, capturar precios y contar cantidades en el punto de venta.
- **Contraseña (`password`), subida de archivos (`file`), campos ocultos (`hidden`) y botones (`<button>`):** Para el inicio de sesión del personal, carga de fotografías del menú, tokens CSRF de seguridad y acciones del sistema.

### 3.3 Categorías y estructura de productos
El catálogo contempla **3 tipos principales** (*Comidas*, *Bebidas* y *Postres*) divididos en múltiples subcategorías (*Entradas, Pastas, Hamburguesas, Cortes, Naturales, Embotellados, Cervezas, Cocteles con alcohol, Cocteles sin alcohol, Vinos y Postres*). Cada producto cuenta con `id_producto`, `nombre`, `descripcion`, `precio`, `imagen`, `disponible` e `id_categoria`.

### 3.4 Operaciones CRUD implementadas
- **Usuarios y roles:** `vistas/usuarios_pos.php` → `UsuarioController.php` → `UsuarioModel.php`.
- **Categorías y productos:** `vistas/menu_pos.php` → `MenuController.php` → `MenuModel.php`.
- **Mesas y pedidos:** `vistas/pedidos.php` → `PedidoController.php` → `PedidoModel.php`.
- **Turnos de caja y pagos:** `vistas/caja_pos.php` → `CajaController.php` → `CajaModel.php`.
- **Reservaciones:** `vistas/inicio.php` / `reservaciones_pos.php` → `ReservacionController.php` / `ReservacionAdminController.php` → `ReservacionModel.php`.
- **Galería fotográfica:** `vistas/galeria_pos.php` → `GaleriaController.php` → `GaleriaModel.php`.

### 3.5 Módulo de reportes (`vistas/reportes_pos.php`)
Filtrado por rango de fechas (`Desde` – `Hasta`) mediante `modelos/ReporteModel.php`:
- Resumen general (total cobrado en pagos vs. total en pedidos no cancelados).
- Ventas por día desglosadas por método de pago (efectivo, tarjeta, transferencia).
- Historial y total cobrado por turno de caja y cajero.
- Ranking de productos más vendidos (unidades vendidas e ingreso generado).
