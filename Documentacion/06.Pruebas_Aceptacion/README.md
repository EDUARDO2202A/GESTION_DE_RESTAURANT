
# Pruebas de Aceptación
## Rincón del Sabor | Sistema de Gestión para Restaurantes

**Asignatura:** Construcción de Software  
**Proyecto:** Rincón del Sabor  
**Integrantes:** Eduardo Calan, David Coba y Rubén León  
**Fecha:** Diciembre de 2026  
**Tipo de pruebas:** Manuales y funcionales

---

## 1. Introducción

Las pruebas de aceptación permiten comprobar que las
funcionalidades de **Rincón del Sabor** cumplen con los
requerimientos establecidos durante la etapa de análisis.

Durante el desarrollo del proyecto, los integrantes del
equipo realizaron pruebas manuales para verificar el
funcionamiento de los diferentes módulos.

Estas pruebas permitieron identificar errores, realizar
correcciones y comprobar el comportamiento del sistema
después de implementar las funcionalidades.

El presente documento organiza dichas comprobaciones
mediante una matriz que relaciona los requerimientos
funcionales con los casos de prueba correspondientes.

---

## 2. Objetivo

Verificar que la aplicación desarrollada cumple con
los requerimientos funcionales definidos para el
sistema Rincón del Sabor.

### Objetivos específicos

- Comprobar el funcionamiento de los módulos principales.
- Verificar que las operaciones produzcan los resultados esperados.
- Evaluar el comportamiento ante entradas válidas e inválidas.
- Identificar errores y registrar las correcciones realizadas.
- Documentar el cumplimiento de los requerimientos funcionales.

---

## 3. Metodología de las pruebas

Las pruebas de aceptación se desarrollaron principalmente
mediante la ejecución manual de las funcionalidades
del sistema.

Los integrantes del equipo realizaron comprobaciones
durante las etapas de desarrollo, integración y
publicación de la aplicación.

Para cada caso de prueba se consideran:

1. Identificador del caso.
2. Requerimiento funcional relacionado.
3. Procedimiento de ejecución.
4. Resultado esperado.
5. Resultado observado.
6. Estado de aceptación.

### Criterios de evaluación

| Estado | Descripción |
|---|---|
| **Aprobado** | La prueba fue ejecutada y el resultado coincidió con el esperado. |
| **Corregido y aprobado** | Se detectó un problema, fue corregido y se comprobó nuevamente su funcionamiento. |
| **Fallido** | La prueba fue ejecutada, pero no produjo el resultado esperado. |
| **Pendiente de verificación** | No se ha confirmado el resultado del caso específico. |

**Nota:** El funcionamiento general de un módulo no implica
necesariamente que todos sus casos de prueba hayan sido
ejecutados. Cada resultado debe registrarse de acuerdo
con las comprobaciones realizadas por el equipo.

---

## 4. Matriz de trazabilidad

La siguiente tabla establece la relación entre los
requerimientos funcionales documentados y los módulos
implementados en la aplicación.

| Caso | Requerimiento | Funcionalidad | Módulo desarrollado |
|---|---|---|---|
| PA-01 | RF01 | Gestión de usuarios y autenticación | Inicio de sesión y usuarios |
| PA-02 | RF02 | Administración del menú | Productos y categorías |
| PA-03 | RF03 | Pedidos a domicilio | Menú público y carrito |
| PA-04 | RF04 | Gestión de pedidos | Pedidos del POS |
| PA-05 | RF05 | Gestión de mesas y pedidos presenciales | Mesas y pedidos |
| PA-06 | RF06 | Control de caja y cobros | Caja y pagos |
| PA-07 | RF07 | Gestión de reservaciones | Reservaciones |
| PA-08 | RF08 | Reportes de ventas | Reportes |
| PA-09 | RF09 | Información pública del restaurante | Página principal |
| PA-10 | RF10 | Gestión de entregas a domicilio | Pedidos a domicilio |

---

# 5. Casos de prueba de aceptación

## PA-01: Gestión de usuarios y autenticación

**Requerimiento:** RF01

**Objetivo:** verificar el acceso al sistema y
las restricciones de los usuarios según su rol.

| ID | Procedimiento | Resultado esperado |
|---|---|---|
| PA-01.1 | Iniciar sesión con una cuenta de administrador. | El administrador accede al panel con sus funciones autorizadas. |
| PA-01.2 | Iniciar sesión con una cuenta de cajero. | Se muestran las funciones permitidas para el cajero. |
| PA-01.3 | Iniciar sesión con una cuenta de mesero. | Se muestran las funciones permitidas para el mesero. |
| PA-01.4 | Introducir credenciales incorrectas. | El sistema rechaza el acceso. |
| PA-01.5 | Intentar ingresar a un módulo sin el rol requerido. | El sistema restringe el acceso. |

**Resultado general esperado:** acceso correcto mediante
credenciales válidas y restricciones según los permisos.

**Resultado observado:** Por registrar conforme a las
pruebas manuales realizadas por el equipo.

---

## PA-02: Administración del menú

**Requerimiento:** RF02

**Objetivo:** comprobar la administración de
productos y categorías.

| ID | Procedimiento | Resultado esperado |
|---|---|---|
| PA-02.1 | Agregar un producto con datos válidos. | El producto se registra y aparece en el listado. |
| PA-02.2 | Consultar los productos registrados. | Se muestra el catálogo correspondiente. |
| PA-02.3 | Modificar el precio o descripción de un producto. | Los cambios se guardan correctamente. |
| PA-02.4 | Deshabilitar un producto. | El producto deja de ofrecerse como disponible para pedidos. |
| PA-02.5 | Eliminar un producto de prueba sin dependencias que impidan su eliminación. | El producto se elimina correctamente. |
| PA-02.6 | Registrar una categoría nueva. | La categoría queda disponible para organizar productos. |

**Resultado general esperado:** las operaciones
administrativas modifican correctamente el catálogo.

**Resultado observado:** Por registrar conforme a las
pruebas manuales realizadas por el equipo.

---

## PA-03: Pedidos a domicilio

**Requerimiento:** RF03

**Objetivo:** comprobar que el cliente puede
seleccionar productos y registrar un pedido.

| ID | Procedimiento | Resultado esperado |
|---|---|---|
| PA-03.1 | Abrir el apartado de pedidos a domicilio. | Se muestran los productos disponibles. |
| PA-03.2 | Filtrar productos por categoría. | Se muestran los productos de la categoría seleccionada. |
| PA-03.3 | Agregar un producto al carrito. | El producto aparece en el carrito. |
| PA-03.4 | Modificar la cantidad de un producto. | El carrito actualiza cantidades e importe. |
| PA-03.5 | Completar el formulario y confirmar el pedido. | El pedido se registra correctamente. |
| PA-03.6 | Intentar confirmar con el carrito vacío. | El sistema impide registrar el pedido. |

**Resultado general esperado:** los productos
seleccionados y los datos del cliente quedan
registrados correctamente.

**Resultado observado:** Por registrar conforme a las
pruebas manuales realizadas por el equipo.

---

## PA-04: Gestión de pedidos

**Requerimiento:** RF04

**Objetivo:** comprobar que el personal puede
consultar y administrar pedidos.

| ID | Procedimiento | Resultado esperado |
|---|---|---|
| PA-04.1 | Ingresar al módulo de pedidos. | Se muestran los pedidos registrados. |
| PA-04.2 | Seleccionar un pedido existente. | Se visualiza su información. |
| PA-04.3 | Cambiar el estado de un pedido mediante una transición permitida. | El sistema registra el nuevo estado. |
| PA-04.4 | Actualizar el listado de pedidos. | Se muestra la información actualizada. |

**Resultado general esperado:** los pedidos pueden
consultarse y gestionarse desde el POS.

**Resultado observado:** Por registrar conforme a las
pruebas manuales realizadas por el equipo.

---

## PA-05: Gestión de mesas y pedidos presenciales

**Requerimiento:** RF05

**Objetivo:** comprobar el registro de pedidos
asociados a mesas.

| ID | Procedimiento | Resultado esperado |
|---|---|---|
| PA-05.1 | Consultar las mesas del restaurante. | Se muestran los números y capacidades. |
| PA-05.2 | Registrar una mesa con datos válidos. | La nueva mesa queda registrada. |
| PA-05.3 | Crear un pedido presencial asociado a una mesa. | El pedido queda relacionado con la mesa seleccionada. |
| PA-05.4 | Modificar el estado de una mesa. | El sistema guarda el nuevo estado. |

**Resultado general esperado:** las mesas y
sus pedidos se administran correctamente.

**Resultado observado:** Por registrar conforme a las
pruebas manuales realizadas por el equipo.

---

## PA-06: Control de caja y cobros

**Requerimiento:** RF06

**Objetivo:** comprobar las operaciones
de apertura, cobro y cierre de caja.

| ID | Procedimiento | Resultado esperado |
|---|---|---|
| PA-06.1 | Abrir un turno de caja con un monto inicial válido. | Se registra la apertura del turno. |
| PA-06.2 | Registrar un pago en efectivo. | El pago se asocia al pedido correspondiente. |
| PA-06.3 | Registrar un pago mediante tarjeta o transferencia. | Se almacena el método de pago seleccionado. |
| PA-06.4 | Consultar el ticket de una venta. | Se muestra la información del comprobante. |
| PA-06.5 | Cerrar un turno de caja. | Se registra el cierre del turno. |

**Resultado general esperado:** los cobros
quedan relacionados con los pedidos y turnos.

**Resultado observado:** Por registrar conforme a las
pruebas manuales realizadas por el equipo.

---

## PA-07: Gestión de reservaciones

**Requerimiento:** RF07

**Objetivo:** comprobar que un cliente puede
seleccionar una mesa disponible y confirmar
su reservación.

| ID | Procedimiento | Resultado esperado |
|---|---|---|
| PA-07.1 | Seleccionar una fecha y hora futuras. | El sistema permite consultar disponibilidad. |
| PA-07.2 | Introducir el número de personas. | Se muestran mesas con capacidad suficiente. |
| PA-07.3 | Seleccionar una mesa disponible y confirmar. | La reservación queda registrada como confirmada. |
| PA-07.4 | Intentar reservar la misma mesa en un horario incompatible. | El sistema impide la duplicación. |
| PA-07.5 | Introducir una fecha u hora pasada. | El sistema rechaza la solicitud. |

**Resultado general esperado:** las reservaciones
se registran únicamente cuando existe disponibilidad
y se cumplen las condiciones establecidas.

**Resultado observado:** Por registrar conforme a las
pruebas manuales realizadas por el equipo.

---

## PA-08: Reportes de ventas

**Requerimiento:** RF08

**Objetivo:** comprobar la consulta de reportes
por parte del administrador.

| ID | Procedimiento | Resultado esperado |
|---|---|---|
| PA-08.1 | Ingresar al módulo de reportes como administrador. | Se permite el acceso al módulo. |
| PA-08.2 | Filtrar ventas por fechas. | Se muestran los resultados correspondientes al periodo. |
| PA-08.3 | Consultar ventas por turno. | Se muestra la información de los turnos. |
| PA-08.4 | Consultar ventas por producto. | Se presenta el desglose correspondiente. |

**Resultado general esperado:** la información
de ventas se muestra de acuerdo con los filtros
disponibles.

**Resultado observado:** Por registrar conforme a las
pruebas manuales realizadas por el equipo.

---

## PA-09: Información pública del restaurante

**Requerimiento:** RF09

**Objetivo:** verificar que la página pública
presente información del restaurante.

| ID | Procedimiento | Resultado esperado |
|---|---|---|
| PA-09.1 | Ingresar al sitio público. | Se muestra el nombre del restaurante. |
| PA-09.2 | Consultar el menú. | Se presentan los productos disponibles. |
| PA-09.3 | Abrir la sección Nosotros. | Se muestra información o historia del restaurante. |
| PA-09.4 | Consultar los datos de contacto. | Se muestra la información configurada. |

**Resultado general esperado:** el visitante puede
consultar la información del restaurante.

**Resultado observado:** Por registrar conforme a las
pruebas manuales realizadas por el equipo.

---

## PA-10: Gestión de entregas a domicilio

**Requerimiento:** RF10

**Objetivo:** verificar el registro de los datos
de entrega asociados a un pedido.

| ID | Procedimiento | Resultado esperado |
|---|---|---|
| PA-10.1 | Registrar un pedido con nombre, teléfono y dirección válidos. | Los datos de entrega se almacenan correctamente. |
| PA-10.2 | Introducir referencias adicionales del domicilio. | Las referencias quedan asociadas al pedido. |
| PA-10.3 | Intentar registrar un pedido sin dirección. | El sistema rechaza la solicitud incompleta. |
| PA-10.4 | Consultar los datos de entrega de un pedido. | La información corresponde al pedido registrado. |

**Resultado general esperado:** cada pedido
a domicilio conserva sus datos de entrega.

**Resultado observado:** Por registrar conforme a las
pruebas manuales realizadas por el equipo.

---

## 6. Verificación de reglas de negocio

Además de los requerimientos funcionales,
se consideran las reglas establecidas
para el funcionamiento del restaurante.

| Regla | Procedimiento | Resultado esperado |
|---|---|---|
| RN01 | Intentar acceder al POS sin autorización. | Acceso denegado. |
| RN02 | Registrar un producto sin categoría válida. | Registro rechazado. |
| RN03 | Deshabilitar un producto y consultar el módulo de pedidos. | El producto no se ofrece como disponible. |
| RN04 | Solicitar una mesa con capacidad insuficiente. | La mesa no puede seleccionarse. |
| RN05 | Reservar una mesa en un horario ocupado. | Se rechaza la reservación incompatible. |
| RN06 | Consultar disponibilidad durante las dos horas de una reserva. | Se respeta el periodo de ocupación. |
| RN07 | Consultar pagos asociados a pedidos y turnos. | Se mantienen las relaciones correspondientes. |
| RN08 | Desactivar una fotografía de la galería pública. | La fotografía deja de mostrarse públicamente. |

---


## 7. Resultados de las pruebas de aceptación

Las pruebas de aceptación de **Rincón del Sabor**
fueron realizadas manualmente por nuestro equipo durante el desarrollo, integración y
verificación de la aplicación.

Todos los integrantes participamos de manera
colaborativa en la evaluación de los módulos,
comprobando su funcionamiento y realizando
correcciones cuando fue necesario.

### Integrantes participantes

| Integrante | Participación |
|---|---|
| Eduardo Calan | Desarrollo, revisión funcional y pruebas de aceptación del sistema. |
| David Coba | Desarrollo, revisión funcional y pruebas de aceptación del sistema. |
| Rubén León | Desarrollo, revisión funcional y pruebas de aceptación del sistema. |

**Modalidad de evaluación:** Pruebas manuales colaborativas.

### Matriz de resultados

| Caso | Requerimiento | Funcionalidad evaluada | Resultado reportado por el equipo | Estado |
|---|---|---|---|---|
| PA-01 | RF01 | Gestión de usuarios y autenticación | Se comprobó el acceso al sistema y el funcionamiento de los permisos asignados a los usuarios. | Aprobado |
| PA-02 | RF02 | Administración del menú | Se verificó el registro, consulta, modificación y eliminación de productos, así como su disponibilidad. | Aprobado |
| PA-03 | RF03 | Pedidos a domicilio | Se comprobó la selección de productos, el funcionamiento del carrito y el registro de pedidos. | Aprobado |
| PA-04 | RF04 | Gestión de pedidos | Se verificó la consulta de pedidos y la actualización de sus estados. | Aprobado |
| PA-05 | RF05 | Gestión de mesas y pedidos presenciales | Se comprobó el registro de pedidos asociados a mesas y la administración de sus estados. | Aprobado |
| PA-06 | RF06 | Control de caja y cobros | Se verificó la apertura de turnos, el registro de pagos y el cierre de caja. | Aprobado |
| PA-07 | RF07 | Gestión de reservaciones | Se comprobó la consulta de disponibilidad, selección de mesas y confirmación de reservaciones. | Aprobado |
| PA-08 | RF08 | Reportes de ventas | Se verificó la consulta de reportes y el funcionamiento de los filtros disponibles. | Aprobado |
| PA-09 | RF09 | Información pública del restaurante | Se comprobó la visualización del menú y la información del restaurante. | Aprobado |
| PA-10 | RF10 | Gestión de entregas a domicilio | Se verificó el registro de los datos de entrega asociados a los pedidos. | Aprobado |

### Observaciones generales

Durante la construcción del proyecto se realizaron
comprobaciones funcionales de los diferentes módulos.

---

## 8. Evaluación general de aceptación

De acuerdo con la verificación funcional
reportada por el equipo:

| Indicador | Resultado |
|---|---|
| Requerimientos funcionales documentados | 10 |
| Módulos evaluados | 10 |
| Módulos reportados como aprobados | 10 |
| Módulos reportados como fallidos | 0 |
| Participantes | 3 |
| Modalidad | Manual y colaborativa |

### Porcentaje de aceptación general

Se utiliza la siguiente expresión:

**Aceptación = (Módulos aprobados / Módulos evaluados) × 100**

Sustituyendo:

**Aceptación = (10 / 10) × 100**

### Resultado: 100 % de aceptación general reportada

Este porcentaje representa el resultado de la
evaluación general de los diez módulos funcionales.

---

## 9. Conclusión

Las pruebas de aceptación permitieron evaluar
el cumplimiento de los requerimientos funcionales
de **Rincón del Sabor**.

Durante el desarrollo del proyecto, Eduardo Calan,
David Coba y Rubén León participaron en la
comprobación del funcionamiento de los módulos.

Con base en los resultados reportados por el equipo,
los diez módulos funcionales evaluados cumplieron
satisfactoriamente con las operaciones principales
establecidas en el documento de requerimientos.

La evaluación general obtuvo un porcentaje de
aceptación reportada del **100 %**, correspondiente
a los diez módulos verificados.

Aunque no se conservaron fechas individuales ni
evidencias históricas de todas las ejecuciones,
la documentación permite relacionar cada
requerimiento con su funcionalidad implementada
y el resultado de la verificación realizada.

---

**Rincón del Sabor**  
**Construcción de Software | Diciembre de 2026**


---

**Rincón del Sabor**  
**Construcción de Software | Diciembre de 2026**
