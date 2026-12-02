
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


### Grafo de flujo de control

El siguiente grafo representa el método
`MenuModel::crearProducto()`.

```mermaid
flowchart TD
    A([Inicio]) --> B[Preparar sentencia INSERT]
    B --> C{¿Descripción no vacía?}
    C -->|Sí| D[Utilizar descripción]
    C -->|No| E[Utilizar NULL]
    D --> F[Ejecutar INSERT con PDO]
    E --> F
    F --> G([Fin: devolver resultado])

    style A fill:#d1fae5,stroke:#059669,color:#064e3b
    style G fill:#d1fae5,stroke:#059669,color:#064e3b
    style C fill:#fef3c7,stroke:#d97706,color:#78350f
```

### Comprobación matemática

Se identificaron:

- Nodos (N): 7
- Aristas (E): 7
- Componentes conectados (P): 1

Aplicando la fórmula:

V(G) = E - N + 2P

V(G) = 7 - 7 + 2(1)

**V(G) = 2**

El resultado coincide con el cálculo basado
en una decisión más uno.

### Caminos independientes

**Camino 1: Descripción no vacía**

Inicio → Preparar INSERT → Descripción no vacía
→ Utilizar descripción → Ejecutar INSERT → Fin.

**Camino 2: Descripción vacía**

Inicio → Preparar INSERT → Descripción vacía
→ Utilizar NULL → Ejecutar INSERT → Fin.

La complejidad ciclomática es 2 según el
modelo de flujo seleccionado, que representa
la expresión ternaria como una bifurcación.
### Evidencia CP-01

![Producto con descripción](CP-01.png)

### Evidencia CP-02

![Producto sin descripción](CP-02.png)

### Muestra en base de datos

![Consola de supabase](BDCP.png)
