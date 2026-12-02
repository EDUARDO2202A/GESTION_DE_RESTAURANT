
# RINCON DEL SABOR | Sistema web de gestión para restaurantes

**RINCÓN DEL SABOR** es una aplicación web desarrollada para apoyar la operación de un restaurante desde una misma plataforma. Combina un **sitio público para clientes** con un **panel administrativo (POS)** para gestionar el menú, los pedidos, las reservaciones, los usuarios, la caja y los reportes de ventas.

El proyecto busca reducir el registro manual de información, organizar los procesos del restaurante y ofrecer a los clientes una experiencia más sencilla al consultar el menú o solicitar un pedido a domicilio.

> **Estado del proyecto:** desarrollo académico y evolución continua. Las funciones disponibles pueden variar entre la rama publicada y la copia local del equipo.

## Objetivo

Diseñar e implementar un sistema web que centralice la información y las principales operaciones de un restaurante, facilite el trabajo de sus empleados y proporcione una interfaz accesible para los clientes.

## Funcionalidades principales

### Sitio público

- **Página principal:** información general, descripción e historia del restaurante.
- **Menú digital:** productos, categorías, descripciones, precios e imágenes cuando estén disponibles.
- **Filtro por categorías:** facilita la navegación por los platillos.
- **Pedidos a domicilio:** selección de productos, carrito, cantidades y captura de datos de entrega.
- **Reservaciones:** formulario para enviar solicitudes de reserva.
- **Galería de nuestra historia:** fotografías administrables desde el sistema, en las versiones que incluyen este módulo.

### Panel interno (POS)

- **Autenticación y roles:** acceso según los permisos del personal.
- **Gestión del menú:** registro y edición de categorías, productos, precios, fotografías y disponibilidad.
- **Gestión de pedidos y mesas:** consulta y seguimiento de operaciones del restaurante.
- **Reservaciones:** revisión y administración de solicitudes de clientes.
- **Caja y cobros:** control de turnos de caja y registro de pagos.
- **Reportes:** consulta de información de ventas.
- **Usuarios:** administración del personal y sus roles.
- **Galería:** administración de las fotografías de la historia del restaurante, cuando el módulo esté integrado en la rama utilizada.

## Tecnologías utilizadas

| Tecnología | Uso |
| --- | --- |
| **PHP** | Lógica del servidor, modelos, controladores y vistas dinámicas. |
| **PDO** | Acceso a la base de datos mediante consultas SQL preparadas. |
| **PostgreSQL** | Sistema gestor de base de datos relacional. |
| **Supabase** | Alojamiento de PostgreSQL. |
| **HTML5 y CSS3** | Estructura y estilos de las páginas. |
| **JavaScript** | Interacciones del cliente, filtros y carrito de pedidos. |
| **Apache / XAMPP** | Entorno local de ejecución. |
| **Git y GitHub** | Control de versiones y trabajo colaborativo. |

## Arquitectura del sistema

La aplicación sigue una **organización inspirada en Modelo–Vista–Controlador (MVC)**, sin depender de un framework PHP:

- **Modelos (`modelos/`):** concentran las consultas y operaciones con PostgreSQL.
- **Vistas (`vistas/`):** generan las páginas e interfaces públicas y administrativas.
- **Controladores (`controladores/`):** procesan solicitudes, validan datos y coordinan acciones.
- **Configuración (`config/`):** conexión local y comprobación de sesiones/permisos.

```mermaid
flowchart LR
    A[Cliente o empleado] --> B[Navegador web]
    B --> C[Apache + PHP]
    C --> D[Vistas y controladores]
    D --> E[Modelos + PDO]
    E --> F[(PostgreSQL en Supabase)]
    D --> G[Imágenes en servidor web]
```

### Organización del proyecto

```text
MipiWeb_Sitio_Web_Para_Restaurant/
├── assets/                 # JavaScript del sitio y del POS
├── config/
│   ├── local.example.php   # Plantilla para la conexión
│   └── verificar_sesion.php
├── controladores/          # Procesamiento de solicitudes
├── modelos/                # Acceso a datos y consultas SQL
├── vistas/
│   ├── assets/
│   │   ├── css/            # Hojas de estilo
│   │   └── img/            # Imágenes subidas al servidor
│   ├── inicio.php          # Página principal
│   ├── pedido_domicilio.php
│   ├── login_pos.php
│   ├── panel_pos.php
│   ├── menu_pos.php
│   ├── pedidos.php
│   ├── reservaciones_pos.php
│   ├── caja_pos.php
│   ├── reportes_pos.php
│   └── usuarios_pos.php
├── index.php               # Redirige a vistas/inicio.php
└── README.md
```

> Se muestran los directorios y las vistas principales. Según la versión del proyecto, también pueden encontrarse archivos específicos de galería, tickets y otros módulos.

## Base de datos

Se utiliza **PostgreSQL mediante Supabase**. El esquema facilitado por el equipo comprende **14 tablas**, organizadas por responsabilidad:

| Área | Tablas |
| --- | --- |
| Personal y control de acceso | `roles`, `usuarios` |
| Clientes y mesas | `clientes`, `mesas`, `reservaciones` |
| Menú y catálogo | `categorias`, `productos` |
| Pedidos y entregas | `pedidos`, `detalle_pedido`, `entregas_domicilio` |
| Caja y ventas | `turnos_caja`, `pagos` |
| Información del restaurante | `restaurante`, `galeria_historia` |

Cada tabla tiene un identificador primario (`id_*`). El diseño contempla referencias entre entidades, por ejemplo:

- `usuarios.id_rol` → `roles.id_rol`.
- `productos.id_categoria` → `categorias.id_categoria`.
- `detalle_pedido.id_pedido` → `pedidos.id_pedido`.
- `detalle_pedido.id_producto` → `productos.id_producto`.
- `entregas_domicilio.id_pedido` → `pedidos.id_pedido` (identificador único de pedido en esa tabla).

**Nota técnica:** esas referencias describen el modelo lógico. Para confirmar cuáles están declaradas físicamente como restricciones `FOREIGN KEY`, se deben consultar las restricciones de la base de datos en Supabase. No se debe confundir una columna `id_*` con una clave foránea implementada automáticamente.

El sistema almacena los precios actuales en `productos` y el precio utilizado en cada transacción en `detalle_pedido.precio_unitario`, lo que permite conservar el importe histórico de una venta aunque el catálogo cambie.

## Instalación y ejecución local

### Requisitos

- PHP compatible con el código del proyecto y Apache (por ejemplo, mediante **XAMPP** en Windows).
- Extensiones PHP habilitadas: **`pdo_pgsql`**, **`pgsql`**, **`mbstring`** y **`fileinfo`**.
- Acceso a una base de datos **PostgreSQL de Supabase** que contenga las tablas requeridas.
- Git, para clonar y actualizar el repositorio.

### 1. Clonar el repositorio

Desde una terminal situada en la carpeta `htdocs` de XAMPP:

```powershell
git clone https://github.com/EDUARDO2202A/MipiWeb_Sitio_Web_Para_Restaurant.git
cd MipiWeb_Sitio_Web_Para_Restaurant
```

Si el trabajo está en una rama distinta de la rama predeterminada, cambia explícitamente a la rama acordada por el equipo antes de probar el proyecto.

### 2. Configurar la conexión a Supabase

Crea el archivo local de configuración a partir de la plantilla:

```powershell
Copy-Item config\local.example.php config\local.php
```

Edita `config/local.php` con **los datos de conexión a PostgreSQL de tu propio proyecto Supabase**:

```php
<?php
return [
    'DB_HOST' => 'HOST_DE_POSTGRESQL',
    'DB_PORT' => 'PUERTO',
    'DB_NAME' => 'postgres',
    'DB_USER' => 'USUARIO_DE_POSTGRESQL',
    'DB_PASSWORD' => 'CONTRASENA_DE_POSTGRESQL'
];
```

El archivo `modelos/conexion.php` emplea PDO con el controlador `pgsql` y conexión SSL. **No subas `config/local.php` ni las credenciales a GitHub:** ya está excluido en `.gitignore`.

### 3. Preparar la base de datos

Este repositorio **no incluye actualmente un script SQL completo de creación y carga inicial** en la rama revisada. Para ejecutar el sistema, la instancia de Supabase debe tener el esquema y los datos mínimos necesarios, incluidos los usuarios autorizados para acceder al POS.

No se proporciona una cuenta de administrador ni una contraseña pública predeterminada.

### 4. Iniciar el servidor

1. Abre **XAMPP Control Panel**.
2. Inicia **Apache**.
3. En el navegador, abre:

```text
http://localhost/MipiWeb_Sitio_Web_Para_Restaurant/
```

Para ingresar al panel de personal:

```text
http://localhost/MipiWeb_Sitio_Web_Para_Restaurant/vistas/login_pos.php
```

> Los enlaces anteriores presuponen que la carpeta del proyecto tiene ese nombre dentro de `C:\xampp\htdocs`. Si cambias el nombre de la carpeta, ajusta las URL.

## Manejo de imágenes

El módulo de menú permite subir imágenes JPG, PNG o WebP (máximo **10 MB por archivo** según el controlador revisado). Los archivos se almacenan en el servidor web, por ejemplo en `vistas/assets/img/productos/`, y PostgreSQL guarda la **ruta** en `productos.imagen`.

El módulo de galería sigue una idea equivalente: almacena en `galeria_historia` la ubicación, descripción, orden y visibilidad de cada fotografía.

**Importante:** guardar una ruta en Supabase no equivale a subir la imagen a Supabase Storage ni a GitHub. Al instalar el proyecto en otra computadora o servidor, se deben conservar los archivos de imágenes o migrarlos a un almacenamiento compartido.

## Seguridad y control de acceso

El proyecto incorpora mecanismos como:

- Contraseñas verificadas mediante `password_verify()`.
- Sesiones PHP y validación de permisos por roles.
- Tokens CSRF en formularios relevantes.
- Consultas preparadas con PDO.
- Escapado HTML al presentar información dinámica.

Estas medidas forman parte de la implementación actual, pero **no sustituyen una revisión de seguridad antes de publicar el sistema en producción**.

## Flujo general de uso

**Cliente:** consulta la página pública → explora el menú → selecciona productos o solicita una reservación → envía su información → el restaurante consulta la solicitud.

**Personal:** inicia sesión → accede a las funciones permitidas por su rol → gestiona pedidos, mesas, reservaciones o caja → consulta la información registrada en PostgreSQL.

## Limitaciones y trabajo pendiente

- Verificar el esquema completo y las restricciones de claves foráneas directamente en Supabase.
- Incorporar un procedimiento reproducible para inicializar la base de datos en una instalación nueva.
- Centralizar el almacenamiento de fotografías para facilitar el trabajo entre diferentes equipos y el despliegue.
- Completar las pruebas funcionales, de permisos y de validación de formularios.
- Revisar que los módulos desarrollados localmente estén integrados y publicados en la rama correspondiente.

## Equipo y colaboración

Proyecto académico desarrollado de forma colaborativa. Las contribuciones se gestionan mediante Git y GitHub, utilizando ramas de trabajo y revisando los cambios antes de integrarlos.

**Repositorio:** [MipiWeb_Sitio_Web_Para_Restaurant](https://github.com/EDUARDO2202A/MipiWeb_Sitio_Web_Para_Restaurant)


##  Enlaces del proyecto

| Página | Enlace |
|--------|--------|
| Login | [Iniciar sesión](https://mipiweb-sitio-web-para-restaurant.onrender.com/vistas/login_pos.php) |
| Página principal | [Ir al inicio](https://mipiweb-sitio-web-para-restaurant.onrender.com/vistas/inicio.php) |


**Licencia:** Pendiente por definir
  
**Equipo:**Eduardo Calan Canche, David Coba, Rubén León.
