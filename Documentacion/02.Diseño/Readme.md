
#  Diseño del Sistema
## MipiWeb | Sistema de Gestión para Restaurantes

Este documento describe la arquitectura, los componentes, los diagramas y el diseño de la base de datos utilizados en el desarrollo de **Rincon del Sabor**.

---

## 1. Arquitectura del Sistema

MipiWeb utiliza una arquitectura web basada en el patrón **Modelo-Vista-Controlador (MVC)**.

Este patrón permite separar la presentación, la lógica de procesamiento y el acceso a los datos, facilitando el mantenimiento y la organización del proyecto.

### 1.1 Modelo (Model)

Es responsable de interactuar con la base de datos PostgreSQL mediante PHP Data Objects (PDO).

Entre sus responsabilidades se encuentran:

- Consultar registros.
- Insertar y actualizar información.
- Administrar productos y categorías.
- Gestionar pedidos y reservaciones.
- Consultar usuarios, pagos y reportes.

**Ubicación:** `modelos/`

### 1.2 Vista (View)

Presenta la información al usuario mediante interfaces desarrolladas con HTML, CSS, JavaScript y PHP.

Las vistas se dividen en:

**Vistas públicas:**
- Página principal.
- Menú digital.
- Pedidos a domicilio.
- Reservaciones.
- Galería fotográfica.

**Vistas administrativas:**
- Inicio de sesión.
- Panel POS.
- Gestión de productos y categorías.
- Administración de pedidos y mesas.
- Gestión de usuarios.
- Turnos de caja y cobros.
- Reservaciones.
- Reportes de ventas.
- Administración de fotografías.

**Ubicación:** `vistas/`

### 1.3 Controlador (Controller)

Recibe las solicitudes del usuario, valida la información y coordina las operaciones entre las vistas y los modelos.

**Ubicación:** `controladores/`

---

## 2. Diagrama de Arquitectura

```mermaid
flowchart TD
    A["Cliente o empleado"] --> B["Navegador web"]
    B --> C["Servidor Apache + PHP"]

    C --> D["Vistas"]
    C --> E["Controladores"]
    E --> F["Modelos"]

    F --> G[("PostgreSQL - Supabase")]

    D --> H["HTML, CSS y JavaScript"]
    E --> I["Validación, sesiones y permisos"]
```

### Funcionamiento general

1. El usuario accede al sistema desde un navegador.
2. El servidor PHP procesa la solicitud.
3. El controlador valida la operación requerida.
4. El modelo realiza las consultas necesarias en PostgreSQL.
5. La vista presenta la información o el resultado al usuario.

Algunas operaciones, como la consulta de mesas disponibles, utilizan JavaScript y `fetch()` para comunicarse con el servidor sin recargar completamente la página.

---

## 3. Estructura del Proyecto

```text
MipiWeb_Sitio_Web_Para_Restaurant/
│
├── assets/
│   └── Archivos JavaScript
│
├── config/
│   ├── Configuración local
│   └── Verificación de sesiones
│
├── controladores/
│   ├── LoginController.php
│   ├── MenuController.php
│   ├── PedidoController.php
│   ├── PedidoPublicoController.php
│   ├── ReservacionController.php
│   ├── DisponibilidadReservasController.php
│   ├── ReservacionAdminController.php
│   ├── UsuarioController.php
│   ├── CajaController.php
│   └── GaleriaController.php
│
├── modelos/
│   ├── conexion.php
│   ├── MenuModel.php
│   ├── PedidoModel.php
│   ├── PedidoPublicoModel.php
│   ├── ReservacionModel.php
│   ├── UsuarioModel.php
│   ├── CajaModel.php
│   ├── ReporteModel.php
│   └── GaleriaModel.php
│
├── vistas/
│   ├── inicio.php
│   ├── login_pos.php
│   ├── panel_pos.php
│   ├── pedido_domicilio.php
│   ├── pedidos.php
│   ├── menu_pos.php
│   ├── usuarios_pos.php
│   ├── caja_pos.php
│   ├── reservaciones_pos.php
│   ├── reportes_pos.php
│   ├── galeria_pos.php
│   └── assets/
│       ├── css/
│       └── img/
│
├── Dockerfile
├── index.php
└── README.md
```

---

## 4. Diseño de Casos de Uso

Se identificaron cuatro actores principales:

- **Cliente:** consulta el menú, realiza pedidos y reserva mesas.
- **Mesero:** administra pedidos y mesas según sus permisos.
- **Cajero:** registra cobros y administra turnos de caja.
- **Administrador:** gestiona productos, usuarios, fotografías, reportes, acceso total a pedidos, cobros, turnos y reservaciones.

### 4.1 Casos de uso del cliente

```mermaid
flowchart LR
    C["👤 Cliente"]

    C --> UC1["Consultar información del restaurante"]
    C --> UC2["Explorar menú"]
    C --> UC3["Filtrar productos"]
    C --> UC4["Realizar pedido a domicilio"]
    C --> UC5["Consultar mesas disponibles"]
    C --> UC6["Confirmar reservación"]
    C --> UC7["Consultar galería fotográfica"]
```

### 4.2 Casos de uso del personal

```mermaid
flowchart LR
    M["Mesero"] --> SG1
    CJ["Cajero"] --> SG1
    CJ --> SG2
    A["Administrador"] --> SG1
    A --> SG2
    A --> SG3

    subgraph SG1["Pedidos y Mesas"]
        P["Gestionar<br/>pedidos y mesas"]
    end

    subgraph SG2["Caja y Reservaciones"]
        C["Registrar cobros"]
        T["Administrar<br/>turnos de caja"]
        R["Consultar<br/>reservaciones"]
    end

    subgraph SG3["Administración del Sistema"]
        U["Gestionar<br/>usuarios"]
        ME["Administrar<br/>menú"]
        GA["Gestionar<br/>galería"]
        RE["Consultar<br/>reportes"]
    end
```

Los permisos efectivos se validan mediante las sesiones y los roles definidos en el sistema.

---

## 5. Diseño de la Base de Datos

### 5.1 Sistema gestor

MipiWeb utiliza **PostgreSQL**, alojado en **Supabase**.

Se eligió un modelo de base de datos relacional porque permite organizar la información en tablas y establecer relaciones entre los registros.

La estructura contempla **14 tablas**, destinadas a las operaciones administrativas y públicas del restaurante.

### 5.2 Tablas principales

| Tabla | Descripción |
|---|---|
| `roles` | Define los roles del personal. |
| `usuarios` | Almacena las cuentas de los empleados. |
| `clientes` | Registra la información de los clientes. |
| `restaurante` | Almacena los datos generales del establecimiento. |
| `mesas` | Registra las mesas y sus capacidades. |
| `categorias` | Clasifica los productos. |
| `productos` | Almacena el catálogo de alimentos y bebidas. |
| `turnos_caja` | Registra las aperturas y cierres de caja. |
| `pedidos` | Almacena los datos generales de los pedidos. |
| `detalle_pedido` | Registra los productos incluidos en cada pedido. |
| `pagos` | Almacena los cobros realizados. |
| `reservaciones` | Registra las reservaciones del restaurante. |
| `entregas_domicilio` | Almacena los datos de entrega asociados a pedidos. |
| `galeria_historia` | Administra las fotografías públicas del restaurante. |

---

## 6. Diagrama Entidad-Relación (DER)

El siguiente diagrama representa el modelo lógico de la base de datos y sus relaciones principales.

```mermaid
erDiagram
    roles ||--o{ usuarios : asigna
    usuarios ||--o{ turnos_caja : abre
    usuarios |o--o{ pedidos : atiende

    clientes |o--o{ pedidos : realiza
    clientes |o--o{ reservaciones : solicita

    categorias ||--o{ productos : contiene

    mesas |o--o{ pedidos : recibe
    mesas |o--o{ reservaciones : tiene

    turnos_caja |o--o{ pedidos : agrupa
    turnos_caja ||--o{ pagos : registra

    pedidos ||--o{ detalle_pedido : contiene
    productos ||--o{ detalle_pedido : incluye

    pedidos ||--o{ pagos : genera
    pedidos ||--o| entregas_domicilio : requiere
```

**Nota:** este diagrama representa relaciones lógicas identificadas mediante los campos de las tablas. Las restricciones `FOREIGN KEY` implementadas físicamente deben verificarse en PostgreSQL.

Las tablas `restaurante` y `galeria_historia` forman parte del contenido público y no poseen una relación directa explícita entre sus identificadores dentro del esquema documentado.

---

## 7. Llaves Primarias y Foráneas

### 7.1 Llaves primarias (Primary Keys)

Las llaves primarias permiten identificar de forma única cada registro.

Ejemplos:

| Tabla | Llave primaria |
|---|---|
| `usuarios` | `id_usuario` |
| `roles` | `id_rol` |
| `productos` | `id_producto` |
| `categorias` | `id_categoria` |
| `pedidos` | `id_pedido` |
| `mesas` | `id_mesa` |
| `reservaciones` | `id_reservacion` |
| `pagos` | `id_pago` |

### 7.2 Llaves foráneas (Foreign Keys)

Las llaves foráneas permiten establecer relaciones entre tablas.

Ejemplos del diseño lógico:

- `usuarios.id_rol` → `roles.id_rol`
- `productos.id_categoria` → `categorias.id_categoria`
- `detalle_pedido.id_pedido` → `pedidos.id_pedido`
- `detalle_pedido.id_producto` → `productos.id_producto`
- `reservaciones.id_mesa` → `mesas.id_mesa`
- `pagos.id_pedido` → `pedidos.id_pedido`
- `entregas_domicilio.id_pedido` → `pedidos.id_pedido`

Estas relaciones permiten consultar información relacionada sin duplicar innecesariamente los datos.

---

## 8. Tipos de Datos Utilizados

| Tipo | Uso |
|---|---|
| `int4` | Identificadores numéricos. |
| `int2` | Cantidades pequeñas, como capacidad de mesas. |
| `varchar` | Nombres, teléfonos y otros textos cortos. |
| `text` | Descripciones e información extensa. |
| `numeric` | Precios, pagos e importes. |
| `timestamp` | Fechas y horas de operaciones. |
| `boolean` | Estados de disponibilidad, actividad o visibilidad. |

El uso de tipos adecuados contribuye a mantener la integridad y organización de la información.

---

## 9. Principios de Normalización

El diseño de MipiWeb utiliza principios de normalización relacional para reducir la duplicación de información.

### Primera Forma Normal (1FN)

Los registros se organizan mediante filas y columnas, evitando almacenar listas repetidas de productos dentro de una sola columna.

### Segunda Forma Normal (2FN)

La información correspondiente a productos, categorías, pedidos y usuarios se administra en tablas independientes.

### Tercera Forma Normal (3FN)

El diseño busca reducir dependencias innecesarias entre atributos no clave.

Por ejemplo, los datos de una categoría se almacenan en `categorias` y los productos guardan su identificador correspondiente.

**Observación:** estas decisiones siguen principios de normalización. La demostración formal de cumplimiento de 3FN requeriría revisar las dependencias funcionales completas.

---

## 10. Diseño del Flujo de Pedidos

El sistema permite registrar pedidos desde la aplicación pública y desde el módulo de atención presencial.

```mermaid
flowchart TD
    A["Inicio"] --> B{"Tipo de pedido"}

    B -->|A domicilio| C["Seleccionar<br/>productos"]
    B -->|Presencial| D["Seleccionar mesa<br/>y productos"]

    C --> E["Capturar datos<br/>de entrega"]
    D --> F["Registrar pedido"]

    E --> F

    F --> G["Guardar pedido<br/>y detalles"]
    G --> H["Consultar<br/>desde el POS"]
    H --> I["Actualizar<br/>estado"]
    I --> J["Registrar cobro"]
```

Los pedidos contienen información general en la tabla `pedidos` y los productos asociados en `detalle_pedido`.

Esta separación permite registrar múltiples productos dentro de una misma operación.

---

## 11. Diseño del Flujo de Reservaciones

El sistema incorpora una función de reservaciones con consulta de disponibilidad.

```mermaid
flowchart TD
    A["Cliente abre reservaciones"] --> B["Seleccionar fecha y hora"]
    B --> C["Indicar número de personas"]
    C --> D["Consultar disponibilidad"]

    D --> E{"¿Hay mesas disponibles?"}

    E -->|No| F["Solicitar otro horario"]
    F --> B

    E -->|Sí| G["Mostrar mesas disponibles"]
    G --> H["Cliente selecciona mesa"]
    H --> I["Capturar datos de contacto"]
    I --> J["Verificar disponibilidad nuevamente"]

    J --> K{"¿La mesa sigue disponible?"}

    K -->|No| F
    K -->|Sí| L["Guardar reservación confirmada"]
    L --> M["Mostrar confirmación"]
```

### Reglas de funcionamiento

- La mesa debe tener capacidad suficiente.
- Se consideran periodos de reservación de dos horas.
- No deben existir reservaciones confirmadas incompatibles para la misma mesa.
- La disponibilidad se verifica nuevamente antes de guardar.
- El cliente obtiene una confirmación cuando la operación se registra correctamente.

---

## 12. Diseño de Seguridad

El sistema contempla mecanismos de seguridad para proteger los accesos y la información.

### Autenticación

El acceso al POS se realiza mediante credenciales de usuario.

Las contraseñas se verifican mediante funciones seguras de PHP.

### Control de acceso

El sistema utiliza roles para restringir operaciones administrativas.

### Validación de formularios

Las solicitudes deben validarse antes de procesarse y almacenarse.

### Prevención de inyección SQL

Las consultas utilizan PDO y sentencias preparadas.

### Protección de información

Las credenciales de PostgreSQL deben mantenerse fuera del repositorio público y configurarse de forma segura en el entorno de ejecución.

---

## 13. Diseño de Despliegue

El sistema está preparado para ejecutarse en un servidor PHP y conectarse con PostgreSQL alojado en Supabase.

```mermaid
flowchart TD
    A["Usuario"] --> B["Internet"]
    B --> C["Render"]
    C --> D["Contenedor Docker"]
    D --> E["Apache + PHP"]
    E --> F[("PostgreSQL - Supabase")]
```

### Componentes de despliegue

| Componente | Responsabilidad |
|---|---|
| GitHub | Almacenamiento del código fuente. |
| Docker | Preparación del entorno de ejecución. |
| Render | Alojamiento de la aplicación. |
| Apache | Servidor web. |
| PHP | Procesamiento de operaciones. |
| Supabase | Alojamiento de la base de datos PostgreSQL. |

Los detalles de instalación y configuración se documentan en el apartado **04. Manual Técnico**.

---

## 14. Conclusión

El diseño de MipiWeb está organizado mediante una arquitectura basada en MVC y una base de datos relacional centralizada.

La separación entre módulos públicos, administrativos y de persistencia permite mantener el sistema organizado y facilitar futuras modificaciones.

Los diagramas presentados describen los principales actores, componentes, relaciones y procesos de la aplicación.

Este diseño constituye la base técnica para la implementación y el mantenimiento del proyecto.

---

 
**Asignatura:** Base de Datos  
**Integrantes:** Eduardo Calan, David Coba y Rubén León  
**Última actualización:** Diciembre de 2026
