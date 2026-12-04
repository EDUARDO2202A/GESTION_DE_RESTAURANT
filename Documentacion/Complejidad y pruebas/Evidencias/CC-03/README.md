# CC-03: Buscar productos

## Descripción

Esta funcionalidad permite al sistema buscar un producto por su identificador en la base de datos al momento de procesar un pedido, verificando que exista, esté disponible y cuente con un precio válido antes de continuar con el registro.

El modelo ejecuta una consulta preparada con PDO sobre PostgreSQL y valida el resultado obtenido.

## Código analizado

* **Modelo:** `modelos/PedidoModel.php`
* **Método principal:** `PedidoModel::crearPedido()` (bloque de búsqueda y validación de producto)

```php
// Buscar el producto en la base de datos
$stmtProducto->execute([
    ':id' => $idProducto
]);

$datos = $stmtProducto->fetch();

if (!$datos) {
    throw new RuntimeException(
        'Uno de los productos no está disponible.'
    );
}

$precio = (float)$datos['precio'];

if ($precio < 0) {
    throw new RuntimeException(
        'Precio de producto inválido.'
    );
}
```

## Complejidad ciclomática

### Bloque de búsqueda del modelo

Se identifican dos decisiones dentro del bloque analizado:

1. Comprobar si la consulta devolvió un producto disponible (`if (!$datos)`).
2. Verificar que el precio del producto no sea negativo (`if ($precio < 0)`).

Bajo la convención de contar cada sentencia `if` como una decisión:

```text
V(G) = D + 1
V(G) = 2 + 1
V(G) = 3
```

Este cálculo corresponde únicamente al bloque aislado de búsqueda y validación del producto, no a todo `PedidoModel.php`.

## Grafo de flujo de control

El siguiente grafo representa el bloque de búsqueda dentro de `PedidoModel::crearPedido()`.

```mermaid
flowchart TD
    A(["Inicio del bloque"]) --> B["Ejecutar consulta SELECT y fetch()"]
    B --> C{"¿Producto encontrado?"}
    C -->|No| D["Lanzar RuntimeException: no disponible"]
    C -->|Sí| E["Convertir precio a float"]
    D --> I(["Fin del bloque"])
    E --> F{"¿Precio menor a 0?"}
    F -->|Sí| G["Lanzar RuntimeException: precio inválido"]
    F -->|No| H["Continuar con el cálculo del pedido"]
    G --> I
    H --> I
```

## Comprobación matemática

Se identificaron:

* **Nodos (N):** 9
* **Aristas (E):** 10
* **Componentes conectados (P):** 1

Aplicando la fórmula:

```text
V(G) = E - N + 2P
V(G) = 10 - 9 + 2(1)
V(G) = 3
```

El resultado coincide con el cálculo basado en dos decisiones más uno.

## Caminos independientes

| Camino | Condición | Resultado |
| --- | --- | --- |
| C1 | Producto no encontrado o no disponible | Lanza `RuntimeException` y detiene el proceso |
| C2 | Producto encontrado con precio menor a 0 | Lanza `RuntimeException` por precio inválido |
| C3 | Producto encontrado con precio válido (>= 0) | Continúa con el cálculo del pedido |

**Camino 1: Producto no encontrado**
Inicio del bloque → Ejecutar consulta SELECT y fetch() → ¿Producto encontrado? (No) → Lanzar RuntimeException: no disponible → Fin del bloque.

**Camino 2: Producto con precio negativo**
Inicio del bloque → Ejecutar consulta SELECT y fetch() → ¿Producto encontrado? (Sí) → Convertir precio a float → ¿Precio menor a 0? (Sí) → Lanzar RuntimeException: precio inválido → Fin del bloque.

**Camino 3: Producto encontrado y válido**
Inicio del bloque → Ejecutar consulta SELECT y fetch() → ¿Producto encontrado? (Sí) → Convertir precio a float → ¿Precio menor a 0? (No) → Continuar con el cálculo del pedido → Fin del bloque.

## Casos de prueba

| ID | Entrada | Resultado esperado | Estado |
| --- | --- | --- | --- |
| CP-01 | ID de producto inexistente o no disponible | Excepción `RuntimeException` ("Uno de los productos no está disponible.") | No ejecutado |
| CP-02 | ID de producto existente con precio negativo (ej. `-10.00`) | Excepción `RuntimeException` ("Precio de producto inválido.") | No ejecutado |
| CP-03 | ID de producto existente, disponible y con precio válido (ej. `85.00`) | Retorna datos válidos y continúa el pedido | No ejecutado |
| CP-04 | ID no numérico o igual a 0 | No encuentra coincidencia y lanza `RuntimeException` | No ejecutado |

## Casos de prueba sistemáticos

### Objetivo

Verificar que el bloque de búsqueda de productos responda correctamente ante productos inexistentes, precios inválidos y registros válidos dentro de la base de datos.

### Tabla de casos de prueba

| ID | Caso de prueba | Procedimiento | Resultado esperado | Estado |
| --- | --- | --- | --- | --- |
| CP-01 | Producto no disponible o inexistente | Enviar un `id_producto` que no exista en la base de datos o esté marcado como no disponible al generar un pedido. | `$stmtProducto->fetch()` devuelve `false` y el sistema lanza `RuntimeException` impidiendo registrar el pedido. \vert{} No ejecutado \vert{} \vert{} CP-02 \vert{} Producto con precio negativo \vert{} En entorno de pruebas, registrar o simular un producto con precio menor a `0` y seleccionarlo en un pedido. \vert{} El bloque convierte el valor a `float`, detecta `$precio < 0` y lanza `RuntimeException`. | No ejecutado |
| CP-03 | Producto existente con precio válido | Seleccionar un producto activo en el catálogo con precio mayor o igual a `0` y enviarlo en el pedido. | La consulta devuelve el registro, valida el precio y continúa normalmente con el cálculo del total. | No ejecutado |
| CP-04 | Identificador inválido (0 o negativo) | Enviar `id_producto = 0` desde una petición de prueba controlada. | La consulta no encuentra filas y el sistema rechaza la operación mediante `RuntimeException`. | No ejecutado |

### Relación con los caminos independientes

| Camino | Condición analizada | Caso de prueba |
| --- | --- | --- |
| C1 | El producto no se encuentra en la consulta | CP-01 y CP-04 |
| C2 | El producto existe pero su precio es menor a 0 | CP-02 |
| C3 | El producto existe y su precio es válido | CP-03 |

## Registro de resultados

| ID | Resultado obtenido | Estado final |
| --- | --- | --- |
| CP-01 | Pendiente de comprobar | No ejecutado |
| CP-02 | Pendiente de comprobar | No ejecutado |
| CP-03 | Pendiente de comprobar | No ejecutado |
| CP-04 | Pendiente de comprobar | No ejecutado |

## Evidencias

### Evidencia CP-01 (Producto no disponible)

1. El cliente agrega la **Hamburguesa Doble Queso** al carrito y llena sus datos de entrega mientras el producto aún está disponible.
![Producto con descripción](CP-03.3.png)

2. Antes de confirmar el pedido, se pausa el producto desde Gestión del Menú y cambia a estado **Agotado**.
![Producto con descripción](CP-03.4.png)

3. Al confirmar el pedido, la consulta en la base de datos no devuelve el producto disponible (if (!$datos)), se detiene el proceso y el sistema rechaza la solicitud.
   
![Producto con descripción](CP-03.5.png)

### Evidencia CP-03 (Producto encontrado y pedido registrado)

1. Al seleccionar un producto activo con precio válido, la búsqueda en la base de datos tiene éxito y el sistema registra el **Pedido #18**.
![Producto con descripción](CP-03.png)

2. Detalle del pedido confirmado en la interfaz del sistema.
   
![Producto con descripción](CP-03.2.png)

### Muestra en base de datos

Registro del **Pedido #18** guardado correctamente en Supabase tras superar la búsqueda y validación del precio.
![Producto con descripción](BDCP.png)

## Conclusión

Se diseñaron cuatro casos de prueba para evaluar el bloque de búsqueda y validación de productos en `PedidoModel::crearPedido()`.

Los casos cubren los tres caminos independientes obtenidos del cálculo de complejidad ciclomática (`V(G) = 3`), validando la existencia del producto, la integridad del precio y el flujo normal de ejecución.
