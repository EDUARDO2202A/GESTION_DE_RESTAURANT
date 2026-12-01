
# Especificación de Requerimientos
## MipiWeb | Sistema de Gestión para Restaurantes

Esta sección describe los **requerimientos funcionales, no funcionales y reglas de negocio** del sistema MipiWeb.

---

## 1. Requerimientos Funcionales (RF)

Los requerimientos funcionales establecen las operaciones y servicios que debe proporcionar MipiWeb para satisfacer las necesidades del restaurante y sus clientes.

| Código | Requerimiento | Descripción |
|---|---|---|
| **RF01** | Gestión de usuarios y autenticación | Permitir al personal iniciar sesión mediante credenciales seguras y restringir el acceso según su rol: administrador, cajero o mesero. |
| **RF02** | Administración del menú | Permitir al administrador agregar, consultar, modificar, deshabilitar y eliminar productos y categorías, incluyendo precios, descripciones e imágenes. |
| **RF03** | Pedidos a domicilio | Permitir al cliente consultar productos, filtrarlos por categorías, seleccionar cantidades, agregarlos al carrito y registrar un pedido con sus datos de entrega. |
| **RF04** | Gestión de pedidos | Permitir al personal visualizar los pedidos registrados, consultar sus detalles y actualizar sus estados de atención. |
| **RF05** | Gestión de mesas y pedidos presenciales | Permitir al personal registrar pedidos asociados a mesas, consultar sus capacidades y administrar sus estados. |
| **RF06** | Control de caja y cobros | Permitir abrir y cerrar turnos de caja, registrar pagos mediante efectivo, tarjeta o transferencia y consultar los comprobantes de venta. |
| **RF07** | Gestión de reservaciones | Permitir al cliente seleccionar fecha, hora y número de personas, consultar mesas disponibles, elegir una mesa y confirmar automáticamente su reservación. |
| **RF08** | Reportes de ventas | Permitir al administrador consultar reportes de ventas por fechas, turnos y productos. |
| **RF09** | Gestión de galería fotográfica | Permitir al administrador agregar, modificar, ordenar, activar, desactivar y eliminar fotografías de la sección "Nuestra historia". |
| **RF10** | Información pública del restaurante | Mostrar el nombre, descripción, historia, menú e información de contacto del restaurante. |
| **RF11** | Gestión de entregas a domicilio | Registrar el nombre, teléfono, dirección y referencias de entrega, relacionándolos con el pedido correspondiente. |

---

## 2. Requerimientos No Funcionales (RNF)

Los requerimientos no funcionales establecen las características de calidad, seguridad y funcionamiento que debe cumplir el sistema.

| Código | Requerimiento | Descripción |
|---|---|---|
| **RNF01** | Seguridad | Almacenar contraseñas mediante algoritmos hash seguros, utilizar consultas preparadas con PDO y proteger el acceso mediante sesiones, roles y validaciones. |
| **RNF02** | Usabilidad | Ofrecer interfaces claras, intuitivas y fáciles de utilizar para clientes y empleados. |
| **RNF03** | Diseño responsivo | Adaptar las páginas a computadoras, tabletas y dispositivos móviles. |
| **RNF04** | Rendimiento | Procesar las operaciones eficientemente y utilizar JavaScript para realizar consultas asíncronas cuando sea necesario. |
| **RNF05** | Integridad de datos | Mantener la consistencia de la información almacenada en PostgreSQL, evitando registros inválidos y reservaciones incompatibles. |
| **RNF06** | Mantenibilidad | Organizar el código mediante una arquitectura basada en Modelo-Vista-Controlador (MVC), separando modelos, vistas y controladores. |
| **RNF07** | Disponibilidad | Permitir el acceso mediante un servidor web compatible con PHP y conectado a PostgreSQL en Supabase. |
| **RNF08** | Compatibilidad | Garantizar el funcionamiento en navegadores modernos y entornos compatibles con las tecnologías utilizadas. |
| **RNF09** | Protección de información | Mantener las credenciales y configuraciones sensibles fuera de los archivos públicos del repositorio. |

---

## 3. Reglas de Negocio (RN)

Las reglas de negocio definen las condiciones que deben cumplirse durante las operaciones del restaurante.

| Código | Regla de negocio |
|---|---|
| **RN01** | Solo los usuarios autorizados pueden acceder al panel POS. |
| **RN02** | Cada producto debe pertenecer a una categoría. |
| **RN03** | Los productos deshabilitados no deben aparecer como disponibles para pedidos. |
| **RN04** | Una mesa debe tener capacidad suficiente para el número de personas de la reservación. |
| **RN05** | Una mesa no puede asignarse a dos reservaciones confirmadas con horarios superpuestos. |
| **RN06** | Cada reservación contempla un periodo de ocupación de dos horas. |
| **RN07** | Las operaciones de caja deben asociarse con los turnos y pedidos correspondientes. |
| **RN08** | Las fotografías desactivadas no deben mostrarse en la galería pública. |

---

## 4. Requerimientos de la Propuesta Original Pendientes de Verificación

La propuesta inicial del proyecto contemplaba algunas funcionalidades adicionales que requieren comprobarse antes de considerarse completamente implementadas.

| Código original | Requerimiento | Estado |
|---|---|---|
| **RF03** | Registro e inicio de sesión de clientes. | Pendiente de verificación |
| **RF04** | Seguimiento de pedidos en tiempo real desde el sitio público, sin recargar la página. | Pendiente de verificación |

> **Nota:** Los requerimientos descritos establecen las funciones y características esperadas del sistema. Su cumplimiento debe documentarse mediante las pruebas de aceptación correspondientes.

---

**Proyecto:** MipiWeb  
**Asignatura:** Construcción de Software  
**Integrantes:** Eduardo Calan, David Coba y Rubén León  
**Última actualización:** Diciembre de 2026
