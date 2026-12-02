
# Pruebas de Aceptación
##| Rincón del Sabor

**Asignatura:** Construcción de Software  
**Proyecto:** Sistema de Gestión para Restaurantes  
**Integrantes:** Eduardo Calan, David Coba y Rubén León  
**Fecha:** Diciembre de 2026

---

## 1. Introducción

Las pruebas de aceptación tienen como finalidad
comprobar que el sistema Rincón del sabor cumple con los
requerimientos funcionales establecidos durante
la etapa de análisis.

Para ello, se comparan las funcionalidades
solicitadas con el comportamiento esperado de
la aplicación desarrollada.

Las pruebas se organizan utilizando los códigos
RF01 al RF10, correspondientes al documento
de especificación de requerimientos.

---

## 2. Objetivo

Verificar el cumplimiento de los requerimientos
funcionales mediante casos de prueba que
permitan evaluar el comportamiento del sistema
ante diferentes acciones de los usuarios.

### Objetivos específicos

- Comprobar las funciones principales del sistema.
- Identificar posibles errores de funcionamiento.
- Verificar el cumplimiento de reglas de negocio.
- Documentar resultados esperados y obtenidos.
- Determinar el estado de aceptación de cada requisito.

---

## 3. Metodología

Las pruebas se realizarán mediante la interacción
directa con los módulos disponibles.

Para cada caso se documentará:

1. Identificador de la prueba.
2. Requerimiento funcional relacionado.
3. Procedimiento de ejecución.
4. Resultado esperado.
5. Resultado obtenido.
6. Estado de aceptación.

### Criterios de evaluación

| Estado | Descripción |
|---|---|
| Aprobado | El resultado obtenido coincide con el esperado. |
| Fallido | El comportamiento observado no cumple el requisito. |
| Bloqueado | No fue posible realizar la prueba. |
| No ejecutado | La prueba todavía no se ha realizado. |

---

## 4. Matriz de trazabilidad

La siguiente matriz relaciona los requerimientos
funcionales con las pruebas diseñadas.

| Caso | Requerimiento | Funcionalidad | Estado |
|---|---|---|---|
| PA-01 | RF01 | Gestión de usuarios y autenticación | No ejecutado |
| PA-02 | RF02 | Administración del menú | No ejecutado |
| PA-03 | RF03 | Pedidos a domicilio | No ejecutado |
| PA-04 | RF04 | Gestión de pedidos | No ejecutado |
| PA-05 | RF05 | Gestión de mesas y pedidos presenciales | No ejecutado |
| PA-06 | RF06 | Control de caja y cobros | No ejecutado |
| PA-07 | RF07 | Gestión de reservaciones | No ejecutado |
| PA-08 | RF08 | Reportes de ventas | No ejecutado |
| PA-09 | RF09 | Información pública del restaurante | No ejecutado |
| PA-10 | RF10 | Gestión de entregas a domicilio | No ejecutado |

---

# 5. Casos de pruebas de aceptación

## PA-01: Gestión de usuarios y autenticación

**Requerimiento:** RF01

**Objetivo:** comprobar que los usuarios pueden
iniciar sesión y acceder únicamente a las
funciones autorizadas para su rol.

| ID | Procedimiento | Resultado esperado |
|---|---|---|
| PA-01.1 | Iniciar sesión como administrador con credenciales válidas. | El sistema permite acceder al panel administrativo. |
| PA-01.2 | Iniciar sesión como cajero. | El sistema muestra únicamente las funciones autorizadas para el cajero. |
| PA-01.3 | Iniciar sesión como mesero. | El sistema permite acceder a los módulos autorizados para meseros. |
| PA-01.4 | Introducir una contraseña incorrecta. | El sistema rechaza el inicio de sesión. |
| PA-01.5 | Intentar acceder a un módulo administrativo sin autorización. | El sistema impide el acceso. |

**Resultado obtenido:** Pendiente de registrar.

**Estado:** No ejecutado.

---

## PA-02: Administración del menú

**Requerimiento:** RF02

**Objetivo:** verificar que el administrador pueda
gestionar productos y categorías.

| ID | Procedimiento | Resultado esperado |
|---|---|---|
| PA-02.1 | Registrar un producto con nombre, categoría y precio válidos. | El producto se almacena correctamente. |
| PA-02.2 | Consultar el listado de productos. | Se muestran los productos registrados. |
| PA-02.3 | Modificar el nombre o precio de un producto. | Los cambios se guardan correctamente. |
| PA-02.4 | Deshabilitar un producto. | El producto deja de ofrecerse como disponible para pedidos. |
| PA-02.5 | Eliminar un producto de prueba que pueda borrarse sin afectar registros relacionados. | El producto se elimina correctamente. |
| PA-02.6 | Registrar una categoría válida. | La nueva categoría aparece en el sistema. |

**Resultado obtenido:** Pendiente de registrar.

**Estado:** No ejecutado.

---

## PA-03: Pedidos a domicilio

**Requerimiento:** RF03

**Objetivo:** comprobar que los clientes puedan
seleccionar productos y registrar pedidos.

| ID | Procedimiento | Resultado esperado |
|---|---|---|
| PA-03.1 | Ingresar al módulo de pedidos a domicilio. | El sistema muestra los productos disponibles. |
| PA-03.2 | Filtrar productos por categoría. | Se muestran los productos de la categoría seleccionada. |
| PA-03.3 | Agregar un producto al carrito. | El producto aparece en el carrito. |
| PA-03.4 | Modificar la cantidad de un producto. | La cantidad y el total se actualizan correctamente. |
| PA-03.5 | Completar los datos requeridos y confirmar el pedido. | El pedido se registra en el sistema. |
| PA-03.6 | Intentar registrar un pedido con el carrito vacío. | El sistema impide completar el registro. |

**Resultado obtenido:** Pendiente de registrar.

**Estado:** No ejecutado.

---

## PA-04: Gestión de pedidos

**Requerimiento:** RF04

**Objetivo:** comprobar que el personal pueda
consultar y administrar los pedidos.

| ID | Procedimiento | Resultado esperado |
|---|---|---|
| PA-04.1 | Abrir el módulo de pedidos desde el POS. | Se muestran los pedidos registrados. |
| PA-04.2 | Consultar un pedido existente. | Se muestra la información del pedido. |
| PA-04.3 | Modificar el estado de un pedido mediante una transición permitida. | El nuevo estado se guarda correctamente. |
| PA-04.4 | Actualizar el listado de pedidos. | El sistema muestra la información actualizada. |

**Resultado obtenido:** Pendiente de registrar.

**Estado:** No ejecutado.

---

## PA-05: Gestión de mesas y pedidos presenciales

**Requerimiento:** RF05

**Objetivo:** verificar que el personal pueda
administrar mesas y registrar pedidos presenciales.

| ID | Procedimiento | Resultado esperado |
|---|---|---|
| PA-05.1 | Consultar las mesas registradas. | Se muestran sus números y capacidades. |
| PA-05.2 | Registrar una mesa nueva con datos válidos. | La mesa aparece en el sistema. |
| PA-05.3 | Crear un pedido asociado a una mesa. | El pedido queda registrado con su mesa correspondiente. |
| PA-05.4 | Modificar el estado de una mesa. | El nuevo estado se refleja en el módulo. |

**Resultado obtenido:** Pendiente de registrar.

**Estado:** No ejecutado.

---

## PA-06: Control de caja y cobros

**Requerimiento:** RF06

**Objetivo:** comprobar que el cajero pueda
gestionar turnos y pagos.

| ID | Procedimiento | Resultado esperado |
|---|---|---|
| PA-06.1 | Abrir un turno de caja con un monto inicial válido. | El sistema registra el turno abierto. |
| PA-06.2 | Registrar un pago en efectivo para un pedido pendiente. | El pago se almacena correctamente. |
| PA-06.3 | Registrar un pago utilizando tarjeta o transferencia en una operación de prueba. | Se registra el método de pago correspondiente. |
| PA-06.4 | Consultar el ticket de un pedido cobrado. | Se muestra el comprobante correspondiente. |
| PA-06.5 | Cerrar el turno de caja. | El sistema registra el cierre del turno. |

**Resultado obtenido:** Pendiente de registrar.

**Estado:** No ejecutado.

---

## PA-07: Gestión de reservaciones

**Requerimiento:** RF07

**Objetivo:** verificar que los clientes puedan
consultar disponibilidad y reservar mesas.

| ID | Procedimiento | Resultado esperado |
|---|---|---|
| PA-07.1 | Seleccionar una fecha y hora futuras. | El sistema permite consultar disponibilidad. |
| PA-07.2 | Indicar el número de personas. | Se muestran mesas con capacidad suficiente. |
| PA-07.3 | Seleccionar una mesa disponible y confirmar. | La reservación queda registrada como confirmada. |
| PA-07.4 | Intentar reservar una mesa ocupada en el mismo horario. | El sistema impide registrar la reservación incompatible. |
| PA-07.5 | Seleccionar una fecha u hora pasada. | El sistema rechaza la solicitud inválida. |

**Resultado obtenido:** Pendiente de registrar.

**Estado:** No ejecutado.

---

## PA-08: Reportes de ventas

**Requerimiento:** RF08

**Objetivo:** comprobar que el administrador pueda
consultar información de ventas.

| ID | Procedimiento | Resultado esperado |
|---|---|---|
| PA-08.1 | Ingresar al módulo de reportes como administrador. | El sistema permite acceder al módulo. |
| PA-08.2 | Consultar ventas dentro de un intervalo de fechas. | Se muestran los registros correspondientes al periodo. |
| PA-08.3 | Consultar reportes por turno. | Se presenta la información de los turnos registrados. |
| PA-08.4 | Consultar ventas por producto. | Se muestra el desglose correspondiente a los productos. |

**Resultado obtenido:** Pendiente de registrar.

**Estado:** No ejecutado.

---

## PA-09: Información pública del restaurante

**Requerimiento:** RF09

**Objetivo:** verificar que el sitio público muestre
información del establecimiento.

| ID | Procedimiento | Resultado esperado |
|---|---|---|
| PA-09.1 | Ingresar a la página principal. | Se muestra el nombre del restaurante. |
| PA-09.2 | Consultar la sección del menú. | Se muestran los productos disponibles. |
| PA-09.3 | Abrir la sección Nosotros. | Se presenta información o historia del restaurante. |
| PA-09.4 | Consultar la información de contacto. | Se muestran los datos de contacto configurados. |

**Resultado obtenido:** Pendiente de registrar.

**Estado:** No ejecutado.

---

## PA-10: Gestión de entregas a domicilio

**Requerimiento:** RF10

**Objetivo:** verificar que los datos de entrega
queden relacionados con el pedido correspondiente.

| ID | Procedimiento | Resultado esperado |
|---|---|---|
| PA-10.1 | Registrar un pedido con nombre, teléfono y dirección válidos. | Los datos de entrega se almacenan correctamente. |
| PA-10.2 | Agregar referencias del domicilio. | Las referencias quedan asociadas con el pedido. |
| PA-10.3 | Intentar registrar un pedido sin dirección. | El sistema rechaza el registro incompleto. |
| PA-10.4 | Consultar el pedido registrado y su entrega. | La información de entrega corresponde al pedido realizado. |

**Resultado obtenido:** Pendiente de registrar.

**Estado:** No ejecutado.

---

## 6. Verificación de reglas de negocio

Adicionalmente, se consideran las siguientes
reglas del documento de requerimientos.

| Regla | Verificación | Resultado esperado |
|---|---|---|
| RN01 | Acceso al POS sin autorización. | Acceso denegado. |
| RN02 | Registrar un producto sin categoría válida. | Registro rechazado. |
| RN03 | Consultar productos deshabilitados en el módulo de pedidos. | No deben ofrecerse como disponibles. |
| RN04 | Reservar una mesa con capacidad insuficiente. | La mesa no debe poder seleccionarse. |
| RN05 | Reservar una mesa con horario superpuesto. | La segunda reservación incompatible se rechaza. |
| RN06 | Consultar disponibilidad dentro de las dos horas de una reserva. | El periodo ocupado se respeta. |
| RN07 | Consultar pagos y turnos relacionados. | Las relaciones de los registros son correctas. |
| RN08 | Desactivar una fotografía de la galería. | La fotografía deja de mostrarse públicamente. |

Estas verificaciones complementan las pruebas
de los requerimientos funcionales.

---

## 7. Registro final de resultados

Una vez realizadas las pruebas, se registrarán
sus resultados reales.

| Caso | Resultado obtenido | Estado |
|---|---|---|
| PA-01 | Pendiente | No ejecutado |
| PA-02 | Pendiente | No ejecutado |
| PA-03 | Pendiente | No ejecutado |
| PA-04 | Pendiente | No ejecutado |
| PA-05 | Pendiente | No ejecutado |
| PA-06 | Pendiente | No ejecutado |
| PA-07 | Pendiente | No ejecutado |
| PA-08 | Pendiente | No ejecutado |
| PA-09 | Pendiente | No ejecutado |
| PA-10 | Pendiente | No ejecutado |

### Cálculo del cumplimiento

El porcentaje de aceptación se calculará
cuando existan resultados para todos los casos.

**Porcentaje de aceptación:**

(Casos aprobados / Casos ejecutados) × 100

Los casos bloqueados o no ejecutados deberán
identificarse por separado.

---

## 8. Conclusión

Se diseñó una matriz de trazabilidad que relaciona
los diez requerimientos funcionales de Rincón del sabor
con sus correspondientes pruebas de aceptación.

Los procedimientos permiten evaluar las funciones
de autenticación, menú, pedidos, mesas, caja,
reservaciones, reportes e información pública.

Los resultados de aceptación se determinarán
mediante la ejecución y verificación de las
pruebas correspondientes.

---

**Rincón del sabor | Construcción de Software | 2026**
