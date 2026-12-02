
#  Manual Técnico de Instalación y Puesta en Producción

##  Sistema de Gestión para Restaurantes

 
**Asignatura:** Construcción de Software  
**Integrantes:** Eduardo Calan, David Coba y Rubén León  
**Versión:** 1.0  
**Fecha:** Diciembre de 2026

---

## 1. Introducción

El presente manual técnico describe los procedimientos necesarios para instalar, configurar, ejecutar y desplegar el sistema web **MipiWeb**.

Está dirigido a desarrolladores, administradores de sistemas y personal técnico responsable de su instalación y mantenimiento.

MipiWeb integra un sitio público para clientes y un sistema de punto de venta (POS) para el personal del restaurante. Ambos módulos utilizan una base de datos PostgreSQL alojada en Supabase.

Este manual contempla dos entornos:

- **Entorno local:** ejecución mediante XAMPP en Windows.
- **Entorno de producción:** despliegue mediante Docker y Render.

---

## 2. Tecnologías utilizadas

| Tecnología | Función |
|---|---|
| PHP 8.2 | Procesamiento del lado del servidor |
| Apache | Servidor web |
| HTML5 | Estructura de las páginas |
| CSS3 | Diseño e interfaces responsivas |
| JavaScript | Interactividad y peticiones asíncronas |
| PostgreSQL | Sistema gestor de base de datos |
| Supabase | Alojamiento de PostgreSQL |
| PDO | Conexión de PHP con PostgreSQL |
| XAMPP | Entorno de desarrollo local |
| Docker | Contenerización de la aplicación |
| Render | Plataforma de alojamiento web |
| Git | Control de versiones |
| GitHub | Repositorio del proyecto |

---

## 3. Arquitectura de despliegue

MipiWeb sigue una organización basada en Modelo-Vista-Controlador (MVC).

La arquitectura de producción separa el servidor de aplicación de la base de datos.

```mermaid
flowchart TD
    A["Cliente / Empleado"] --> B["Navegador web"]
    B --> C["Render"]
    C --> D["Contenedor Docker"]
    D --> E["Apache + PHP"]
    E --> F["Modelos y controladores"]
    F --> G[("PostgreSQL en Supabase")]
```

### Componentes principales

**Cliente:** utiliza un navegador para acceder a la aplicación.

**Render:** aloja el servicio web y publica la aplicación mediante una dirección HTTPS.

**Docker:** proporciona el entorno necesario para ejecutar Apache y PHP.

**Supabase:** almacena los registros del restaurante, usuarios, productos, pedidos, pagos y reservaciones.

---

# PARTE I. INSTALACIÓN LOCAL

## 4. Requisitos previos

Para instalar MipiWeb en Windows se recomienda contar con:

- Windows 10 u 11.
- XAMPP con Apache y PHP.
- Git.
- Visual Studio Code u otro editor.
- Acceso al proyecto de Supabase.
- Conexión a internet para consultar la base de datos remota.
- Un navegador web actualizado.

### Extensiones de PHP

La aplicación utiliza principalmente:

- `pdo_pgsql`
- `pgsql`
- `mbstring`
- `fileinfo`

La extensión `pdo_pgsql` es indispensable para realizar consultas a PostgreSQL mediante PDO.

---

## 5. Instalación de XAMPP

1. Descargar XAMPP desde su sitio oficial.
2. Ejecutar el instalador.
3. Instalarlo preferentemente en `C:\xampp`.
4. Abrir **XAMPP Control Panel**.
5. Iniciar el servicio **Apache**.

### Comprobar la instalación

Abrir el navegador e ingresar:

```text
http://localhost/
```

Si Apache está funcionando correctamente, debe aparecer la página de inicio de XAMPP.

> MipiWeb no requiere iniciar MySQL desde XAMPP porque utiliza PostgreSQL en Supabase.

---

## 6. Descargar el proyecto desde GitHub

El código fuente se encuentra en:

https://github.com/EDUARDO2202A/MipiWeb_Sitio_Web_Para_Restaurant

### Procedimiento

Abrir PowerShell y ejecutar:

```powershell
cd C:\xampp\htdocs
```

Clonar el repositorio:

```powershell
git clone https://github.com/EDUARDO2202A/MipiWeb_Sitio_Web_Para_Restaurant.git
```

Ingresar al directorio:

```powershell
cd MipiWeb_Sitio_Web_Para_Restaurant
```

Comprobar la rama de trabajo:

```powershell
git branch --show-current
```

Para utilizar la rama principal:

```powershell
git switch main
```

Para obtener los cambios más recientes:

```powershell
git pull origin main
```

---

## 7. Configuración de PHP

Abrir el archivo:

```text
C:\xampp\php\php.ini
```

Comprobar que estén habilitadas las extensiones necesarias.

En caso de estar deshabilitadas, revisar las siguientes declaraciones:

```ini
extension=pdo_pgsql
extension=pgsql
extension=mbstring
extension=fileinfo
```

Las extensiones deben existir en la instalación de PHP.

Después de realizar cambios, reiniciar Apache desde XAMPP.

### Verificación

Desde PowerShell ejecutar:

```powershell
C:\xampp\php\php.exe -m
```

Comprobar que aparezcan las extensiones requeridas.

---

## 8. Configuración de Supabase

MipiWeb utiliza una base de datos relacional PostgreSQL administrada mediante Supabase.

### 8.1 Obtener los datos de conexión

1. Ingresar a Supabase.
2. Abrir el proyecto correspondiente.
3. Consultar el apartado de conexión a la base de datos.
4. Identificar los datos de conexión PostgreSQL.

Los parámetros necesarios son:

| Variable | Descripción |
|---|---|
| `DB_HOST` | Dirección del servidor PostgreSQL |
| `DB_PORT` | Puerto de conexión |
| `DB_NAME` | Nombre de la base de datos |
| `DB_USER` | Usuario de conexión |
| `DB_PASSWORD` | Contraseña de conexión |

Los valores deben corresponder al método de conexión elegido en Supabase.

### 8.2 Crear el archivo local

Dentro de la carpeta `config`, crear `local.php` a partir de la plantilla existente.

En PowerShell:

```powershell
Copy-Item config\local.example.php config\local.php
```

Editar el archivo `config/local.php` con los datos reales:

```php
<?php

return [
    'DB_HOST' => 'HOST_DE_SUPABASE',
    'DB_PORT' => 'PUERTO_DE_CONEXION',
    'DB_NAME' => 'postgres',
    'DB_USER' => 'USUARIO_DE_CONEXION',
    'DB_PASSWORD' => 'CONTRASENA'
];
```

**Importante:** el archivo contiene información confidencial y no debe subirse a GitHub.

El repositorio incluye una regla en `.gitignore` para excluir `config/local.php`.

### 8.3 Funcionamiento de la conexión

El archivo `modelos/conexion.php` se encarga de establecer la conexión utilizando PDO.

La aplicación obtiene las credenciales desde variables de entorno o, cuando corresponde, desde `config/local.php`.

La comunicación con PostgreSQL utiliza SSL.

---

## 9. Estructura de la base de datos

La base de datos de MipiWeb está compuesta por 14 tablas.

| Tabla | Función |
|---|---|
| `roles` | Roles del personal |
| `usuarios` | Cuentas de empleados |
| `clientes` | Información de clientes |
| `restaurante` | Información del establecimiento |
| `mesas` | Mesas y capacidades |
| `categorias` | Clasificación del menú |
| `productos` | Catálogo de productos |
| `turnos_caja` | Aperturas y cierres de caja |
| `pedidos` | Pedidos registrados |
| `detalle_pedido` | Productos de cada pedido |
| `pagos` | Operaciones de cobro |
| `reservaciones` | Reservaciones del restaurante |
| `entregas_domicilio` | Datos de entrega |
| `galeria_historia` | Fotografías del restaurante |

### Comprobación

Desde el SQL Editor de Supabase se puede ejecutar:

```sql
SELECT table_name
FROM information_schema.tables
WHERE table_schema = 'public'
  AND table_type = 'BASE TABLE'
ORDER BY table_name;
```

Esta consulta permite comprobar que las tablas se encuentran disponibles.

> Para una instalación nueva se requiere disponer del esquema y de los datos iniciales necesarios. El código PHP no crea automáticamente todas las tablas.

---

## 10. Ejecutar localmente

1. Iniciar Apache desde XAMPP.
2. Verificar que `config/local.php` tenga las credenciales correctas.
3. Abrir el navegador.
4. Ingresar a la siguiente dirección:

```text
http://localhost/MipiWeb_Sitio_Web_Para_Restaurant/
```

El archivo `index.php` redirige automáticamente a la página pública.

### Acceso al POS

```text
http://localhost/MipiWeb_Sitio_Web_Para_Restaurant/vistas/login_pos.php
```

El acceso al panel requiere una cuenta del personal registrada en la base de datos.

---

# PARTE II. CONTENERIZACIÓN CON DOCKER

## 11. Uso de Docker

Docker permite ejecutar MipiWeb dentro de un contenedor con un entorno de servidor definido.

Esto facilita trasladar la aplicación entre diferentes equipos y plataformas.

### 11.1 Dockerfile del proyecto

La rama principal utiliza una imagen basada en PHP 8.2 con Apache.

Su configuración incluye:

- Instalación de las dependencias necesarias para `pdo_pgsql`.
- Configuración de límites de carga de archivos.
- Copia del código fuente al directorio web de Apache.
- Asignación de permisos para el directorio de imágenes.

El archivo principal se encuentra en:

```text
Dockerfile
```

### 11.2 Construir la imagen

Desde el directorio principal:

```powershell
docker build -t mipiweb .
```

Este comando genera una imagen Docker denominada `mipiweb`.

### 11.3 Ejecutar el contenedor

Para una prueba local, se pueden suministrar las credenciales mediante variables de entorno.

Crear un archivo `.env` privado en la raíz:

```dotenv
DB_HOST=HOST_DE_SUPABASE
DB_PORT=PUERTO_DE_CONEXION
DB_NAME=postgres
DB_USER=USUARIO_DE_CONEXION
DB_PASSWORD=CONTRASENA
```

Después ejecutar:

```powershell
docker run --rm --name mipiweb -p 8080:80 --env-file .env mipiweb
```

Abrir en el navegador:

```text
http://localhost:8080/
```

El puerto interno 80 corresponde al servidor Apache configurado en la imagen actual.

### 11.4 Consideraciones

- No introducir contraseñas en el Dockerfile.
- No publicar archivos `.env`.
- Verificar las extensiones PHP necesarias.
- Comprobar que la conexión a Supabase funcione.
- Evitar incluir archivos locales confidenciales en la imagen.

---

# PARTE III. PUESTA EN PRODUCCIÓN EN RENDER

## 12. Preparación del repositorio

Antes del despliegue:

1. Comprobar que los archivos estén guardados.
2. Revisar que no existan credenciales dentro del repositorio.
3. Confirmar que el Dockerfile esté en la raíz del proyecto.
4. Comprobar que los cambios estén integrados en `main`.

### Comandos de Git

```powershell
git status
git branch --show-current
git pull --rebase origin main
```

Cuando existan cambios locales que se deban publicar:

```powershell
git add .
git commit -m "Actualizacion del proyecto"
git push origin main
```

Si aparece un conflicto durante la sincronización, debe resolverse antes de continuar.

No se recomienda utilizar `git push --force` sobre una rama compartida.

---

## 13. Crear el servicio en Render

### Procedimiento

1. Iniciar sesión en Render.
2. Crear un nuevo servicio de tipo **Web Service**.
3. Conectar la cuenta de GitHub.
4. Seleccionar el repositorio de MipiWeb.
5. Elegir la rama `main`.
6. Seleccionar **Docker** como entorno de ejecución.
7. Utilizar el `Dockerfile` del repositorio.
8. Configurar las variables de entorno.
9. Iniciar el despliegue.

Render construirá una imagen a partir del Dockerfile y ejecutará la aplicación.

### Configuración de puertos

La aplicación debe escuchar en un puerto HTTP accesible para Render.

El Dockerfile actual utiliza la configuración predeterminada de Apache, normalmente en el puerto `80`.

Render proporciona una variable `PORT`, cuyo valor predeterminado suele ser `10000`.

La configuración del servicio debe permitir que Render detecte correctamente el puerto de Apache. Para una configuración más explícita y portable, se recomienda adaptar Apache para escuchar en el puerto indicado por `PORT`.

---

## 14. Variables de entorno en Render

Abrir el servicio en Render y localizar el apartado **Environment**.

Registrar las siguientes variables:

| Variable | Valor |
|---|---|
| `DB_HOST` | Host PostgreSQL de Supabase |
| `DB_PORT` | Puerto del método de conexión elegido |
| `DB_NAME` | Base de datos |
| `DB_USER` | Usuario PostgreSQL |
| `DB_PASSWORD` | Contraseña PostgreSQL |

Guardar los cambios de configuración.

**No publicar los valores reales dentro de GitHub, capturas o documentos.**

Las variables deben mantenerse privadas dentro del servicio de alojamiento.

---

## 15. Verificación del despliegue

Durante el proceso, Render realiza las operaciones necesarias para construir y ejecutar el contenedor.

### Comprobación

1. Abrir el servicio en Render.
2. Consultar la sección **Events**.
3. Revisar los registros de compilación y ejecución.
4. Confirmar que el servicio alcance el estado **Live**.
5. Abrir la URL pública asignada.

### Pruebas recomendadas

| Prueba | Resultado esperado |
|---|---|
| Página principal | Se muestra correctamente. |
| Menú público | Carga productos y categorías. |
| Imágenes | Se visualizan los archivos disponibles. |
| Pedidos a domicilio | El formulario permite registrar pedidos válidos. |
| Reservaciones | Se pueden consultar y seleccionar mesas disponibles. |
| POS | Permite iniciar sesión con credenciales válidas. |
| Base de datos | Se realizan consultas sin errores. |

El estado **Live** confirma el estado del servicio, pero no sustituye las pruebas funcionales de la aplicación.

---

## 16. Actualizaciones en producción

Cuando se realizan modificaciones en el código, estas deben integrarse en la rama utilizada por Render.

### Procedimiento

1. Realizar los cambios en el equipo de desarrollo.
2. Comprobar su funcionamiento local.
3. Registrar las modificaciones mediante Git.
4. Integrar los cambios en `main`.
5. Publicar el commit en GitHub.
6. Verificar el nuevo despliegue en Render.

Si el despliegue automático está habilitado, Render puede iniciar una nueva publicación al detectar cambios en la rama conectada.

En caso contrario, puede utilizarse la opción de despliegue manual del último commit.

---

## 17. Administración de imágenes y archivos estáticos

MipiWeb utiliza recursos estáticos como:

- Hojas de estilo CSS.
- Archivos JavaScript.
- Imágenes de productos.
- Fotografías de la galería.
- Elementos decorativos.

### 17.1 Rutas de archivos

Las rutas deben respetar exactamente los nombres de los archivos y directorios.

Por ejemplo:

```text
vistas/assets/css/navidad.css
vistas/assets/img/Navidad/
```

En servidores Linux, `Navidad` y `navidad` pueden representar directorios distintos.

Por ello, una página que funciona correctamente en Windows puede presentar imágenes faltantes al publicarse en Render si existen diferencias de mayúsculas y minúsculas.

### 17.2 Almacenamiento de imágenes cargadas

Los módulos de productos y galería pueden guardar archivos directamente en el servidor.

Es importante considerar que el sistema de archivos habitual de Render es temporal.

Por esta razón, los archivos cargados después de iniciar un contenedor pueden perderse durante determinados despliegues o reinicios.

Para una solución de producción persistente, se recomienda utilizar almacenamiento externo, como Supabase Storage, y mantener las referencias correspondientes en PostgreSQL.

---

## 18. Mantenimiento del sistema

Las actividades de mantenimiento recomendadas incluyen:

- Verificar periódicamente el estado del servicio.
- Revisar los errores registrados en Apache y Render.
- Comprobar la conexión con Supabase.
- Mantener actualizado el código fuente.
- Revisar los permisos de acceso del personal.
- Conservar respaldos de la base de datos.
- Comprobar la integridad de las imágenes.
- Verificar el funcionamiento después de cada despliegue.

### Respaldos

Se recomienda realizar respaldos antes de modificaciones importantes en la estructura de la base de datos.

Los respaldos deben almacenarse de forma segura y no deben publicarse en un repositorio abierto cuando contengan información personal o confidencial.

---

## 19. Solución de problemas frecuentes

| Problema | Posible causa | Solución |
|---|---|---|
| Apache no inicia | Puerto ocupado o configuración incorrecta | Revisar los puertos y registros de XAMPP |
| Error de conexión a PostgreSQL | Credenciales incorrectas | Verificar variables y datos de Supabase |
| `could not find driver` | Falta `pdo_pgsql` | Habilitar o instalar la extensión correspondiente |
| Error HTTP 500 | Problema de PHP o base de datos | Revisar registros del servidor |
| Error HTTP 404 | Ruta o archivo inexistente | Comprobar nombres y directorios |
| Imágenes no visibles | Archivos faltantes o rutas incorrectas | Verificar rutas y almacenamiento |
| Render no refleja cambios | Versión anterior desplegada | Revisar la rama y el commit publicado |
| Git rechaza el push | Cambios remotos pendientes | Sincronizar y resolver conflictos |
| Error al guardar archivos | Permisos o almacenamiento temporal | Revisar permisos y estrategia de persistencia |

---

## 20. Verificación final

Antes de considerar terminada una instalación, comprobar:

- [ ] El servidor Apache funciona.
- [ ] PHP tiene habilitadas las extensiones necesarias.
- [ ] La conexión a PostgreSQL se establece correctamente.
- [ ] Las 14 tablas requeridas están disponibles.
- [ ] La página principal carga.
- [ ] El menú muestra productos.
- [ ] El registro de pedidos funciona.
- [ ] Las reservaciones pueden confirmarse.
- [ ] El POS permite iniciar sesión.
- [ ] Los módulos administrativos responden correctamente.
- [ ] Las imágenes y hojas de estilo cargan.
- [ ] No existen credenciales publicadas en GitHub.
- [ ] Render ejecuta la versión esperada del proyecto.

---

## 21. Conclusión

La instalación y puesta en producción de Rincon del sabor requiere configurar correctamente el entorno PHP, el servidor Apache y la conexión con PostgreSQL en Supabase.

Durante el desarrollo se utiliza XAMPP como servidor local, mientras que Docker facilita la ejecución en un entorno preparado para su despliegue en Render.

El uso de GitHub permite mantener un registro de los cambios y colaborar en la evolución del proyecto.

Este manual proporciona una referencia técnica para instalar, ejecutar, desplegar y mantener MipiWeb, así como para identificar errores comunes durante su funcionamiento.

---

## Referencias técnicas

- [Repositorio oficial de MipiWeb](https://github.com/EDUARDO2202A/MipiWeb_Sitio_Web_Para_Restaurant)
- [Documentación de PHP](https://www.php.net/docs.php)
- [Documentación de PostgreSQL](https://www.postgresql.org/docs/)
- [Documentación de Supabase](https://supabase.com/docs)
- [Documentación de Docker](https://docs.docker.com/)
- [Documentación de Render](https://render.com/docs)
- [Documentación de Git](https://git-scm.com/doc)

---

**Rincon del sabor — Manual Técnico de Instalación y Puesta en Producción**  
**Construcción de Software | Diciembre de 2026**
