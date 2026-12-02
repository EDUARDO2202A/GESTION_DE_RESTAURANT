
## CC-01: Añadir productos

### Descripción

Esta funcionalidad permite al administrador registrar
nuevos productos en el catálogo del restaurante.

El controlador valida la solicitud y los datos del
formulario. El modelo registra el producto en
PostgreSQL mediante PDO.

### Código analizado

- Controlador: `controladores/MenuController.php`
- Modelo: `modelos/MenuModel.php`
- Método principal: `MenuModel::crearProducto()`

### Complejidad ciclomática del método

El método contiene un operador ternario:

`$desc !== '' ? $desc : null`

Este operador introduce dos caminos de ejecución:

1. La descripción está vacía y se almacena NULL.
2. La descripción contiene texto y se almacena
   su valor.

Se utiliza la convención de contar las expresiones
ternarias como decisiones.

**Cálculo:**

V(G) = D + 1

V(G) = 1 + 1

**V(G) = 2**

### Caminos independientes

| Camino | Condición | Acción |
|---|---|---|
| C1 | Descripción vacía | INSERT con descripción NULL |
| C2 | Descripción no vacía | INSERT con descripción de texto |

### Casos de prueba

| ID | Entrada | Resultado esperado | Estado |
|---|---|---|---|
| CP-01 | Producto válido con descripción | Registro exitoso | No ejecutado |
| CP-02 | Producto válido sin descripción | Registro con descripción NULL | No ejecutado |
| CP-03 | Nombre vacío | Rechazo del formulario | No ejecutado |
| CP-04 | Precio negativo | Rechazo del formulario | No ejecutado |
| CP-05 | Token CSRF inválido | Rechazo por seguridad | No ejecutado |

### Alcance del cálculo

La complejidad V(G) = 2 corresponde únicamente
al método `crearProducto()` del modelo.

Las validaciones del controlador y las funciones
auxiliares tienen su propia complejidad y no
forman parte de este cálculo.

### Evidencias

Las evidencias de ejecución se almacenarán
en `Evidencias/CC-01/`.

### Resultado

Pendiente de ejecutar los casos de prueba y
registrar sus resultados.
