
# CC-02: Eliminar productos

## Descripción

Esta funcionalidad permite al administrador eliminar
un producto del catálogo del restaurante.

El controlador valida la solicitud, comprueba el
identificador y llama al modelo para ejecutar
la operación DELETE en PostgreSQL.

## Código analizado

- Controlador: `controladores/MenuController.php`
- Modelo: `modelos/MenuModel.php`
- Método: `MenuModel::eliminarProducto()`

## Complejidad ciclomática

### Bloque de eliminación del controlador

Se identifican dos decisiones:

1. Comprobar la acción y el método HTTP.
2. Verificar que el identificador sea mayor que cero.

Bajo la convención de contar cada sentencia `if`
como una decisión:

V(G) = 2 + 1

**V(G) = 3**

Este cálculo corresponde al bloque aislado de
eliminación, no a todo `MenuController.php`.

### Método del modelo

El método `eliminarProducto()` ejecuta una
consulta preparada DELETE.

No contiene decisiones explícitas.

V(G) = 0 + 1

**V(G) = 1**

## Grafo de flujo

```mermaid
flowchart TD
    A([Inicio]) --> B{¿Acción eliminar y método POST?}
    B -->|No| C[Continuar con las demás acciones]
    B -->|Sí| D[Validar CSRF]
    D --> E[Obtener ID del producto]
    E --> F{¿ID mayor que cero?}
    F -->|No| H[Redirigir al menú]
    F -->|Sí| G[Ejecutar eliminación mediante el modelo]
    G --> H
    H --> I([Fin del bloque])
    C --> I
```

El diagrama supone que la validación CSRF
termina correctamente. Los caminos internos
de esa función auxiliar se analizan por separado.

## Caminos independientes

| Camino | Condición | Resultado |
|---|---|---|
| C1 | La acción o método no corresponde | No ejecuta este bloque |
| C2 | Acción válida e ID no positivo | No llama a eliminarProducto |
| C3 | Acción válida e ID positivo | Ejecuta la eliminación |

## Casos de prueba

| ID | Entrada | Resultado esperado | Estado |
|---|---|---|---|
| CP-01 | ID de producto existente y sin dependencias que impidan eliminarlo | Producto eliminado | No ejecutado |
| CP-02 | ID igual a 0 | No ejecuta DELETE | No ejecutado |
| CP-03 | Token CSRF inválido | Solicitud rechazada | No ejecutado |
| CP-04 | ID inexistente | Ningún registro eliminado | No ejecutado |
| CP-05 | Producto referenciado por registros que impiden eliminarlo | Error controlado por restricción de BD | No ejecutado |




## Casos de prueba sistemáticos

### Objetivo

Verificar que la funcionalidad de eliminación de productos
responda correctamente ante diferentes condiciones de entrada,
incluyendo identificadores válidos, inválidos y errores de
seguridad.

### Tabla de casos de prueba

| ID | Caso de prueba | Procedimiento | Resultado esperado | Estado |
|---|---|---|---|---|
| CP-01 | Eliminar producto existente | Crear un producto de prueba, localizarlo en Gestión del menú, presionar **Eliminar** y confirmar. | El producto se elimina del catálogo y deja de aparecer en el listado. | No ejecutado |
| CP-02 | Eliminar con ID igual a cero | En un entorno de pruebas, modificar el campo `id_producto` del formulario a `0` y enviarlo. | El controlador no ejecuta la eliminación porque el ID no es mayor que cero. | No ejecutado |
| CP-03 | Token CSRF inválido | Modificar el campo `csrf_menu` por un valor inválido y enviar el formulario de eliminación. | El sistema rechaza la solicitud y redirige a `menu_pos.php?error=csrf`. El producto permanece registrado. | No ejecutado |
| CP-04 | Eliminar producto inexistente | Enviar un identificador positivo que no corresponda a ningún producto. | No se elimina ningún registro. El controlador podría mostrar un mensaje de éxito aunque no se hayan afectado filas. | No ejecutado |
| CP-05 | Eliminar producto relacionado con un pedido | En una base de datos de pruebas, intentar eliminar un producto asociado a un pedido. | La operación respeta las restricciones de integridad referencial configuradas en PostgreSQL. | No ejecutado |

---

### Relación con los caminos independientes

| Camino | Condición analizada | Caso de prueba |
|---|---|---|
| C1 | La acción o el método HTTP no corresponde a la eliminación. | Requiere una prueba específica de acción o método diferente. |
| C2 | La acción es válida, pero el ID no es positivo. | CP-02 |
| C3 | La acción es válida y el ID es positivo. | CP-01 y CP-04 |

**Nota:** CP-03 comprueba la función auxiliar de seguridad
CSRF. CP-05 comprueba las restricciones de la base de datos.
No representan caminos adicionales del bloque de eliminación
utilizado en el cálculo V(G) = 3.

---

### Registro de resultados

| ID | Resultado obtenido | Estado final |
|---|---|---|
| CP-01 | Pendiente de comprobar | No ejecutado |
| CP-02 | Pendiente de comprobar | No ejecutado |
| CP-03 | Pendiente de comprobar | No ejecutado |
| CP-04 | Pendiente de comprobar | No ejecutado |
| CP-05 | Pendiente de comprobar | No ejecutado |

### Criterios de evaluación

- **Aprobado:** el resultado real coincide con el esperado.
- **Fallido:** el resultado real no coincide con el esperado.
- **Bloqueado:** no fue posible ejecutar la prueba por alguna dependencia.
- **No ejecutado:** todavía no se ha realizado la prueba.

### Conclusión

Se diseñaron cinco casos de prueba para evaluar la
funcionalidad de eliminación de productos de MipiWeb.

Los casos contemplan una eliminación normal, validación
del identificador, protección CSRF, productos inexistentes
y restricciones de integridad referencial.

Los resultados definitivos se registrarán después de
ejecutar las pruebas en un entorno controlado.

