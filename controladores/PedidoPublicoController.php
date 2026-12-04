<?php

// Inicio de sesión
session_start();

// Importación del modelo
require_once __DIR__ . '/../modelos/PedidoPublicoModel.php';

// Página de redirección
$pagina = '../vistas/pedido_domicilio.php';

// Validación del método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: $pagina");
    exit;
}

// Validación CSRF
$token = $_POST['csrf_pedido'] ?? '';

if (
    !is_string($token) ||
    empty($_SESSION['csrf_pedido']) ||
    !hash_equals($_SESSION['csrf_pedido'], $token)
) {
    header("Location: $pagina?error=seguridad");
    exit;
}

// Datos del cliente
$nombre = $_POST['nombre'] ?? '';
$telefono = $_POST['telefono'] ?? '';
$direccion = $_POST['direccion'] ?? '';
$referencias = $_POST['referencias'] ?? '';

// Validación del tipo de datos
if (
    !is_string($nombre) ||
    !is_string($telefono) ||
    !is_string($direccion) ||
    !is_string($referencias)
) {
    header("Location: $pagina?error=datos");
    exit;
}

// Limpieza de espacios
$nombre = trim($nombre);
$telefono = trim($telefono);
$direccion = trim($direccion);
$referencias = trim($referencias);

// Validación de datos del cliente
if (
    $nombre === '' ||
    mb_strlen($nombre) > 120 ||
    !preg_match('/^[0-9]{10}$/', $telefono) ||
    $direccion === '' ||
    mb_strlen($direccion) > 500 ||
    mb_strlen($referencias) > 500
) {
    header("Location: $pagina?error=datos");
    exit;
}

// Recepción del carrito
$carritoJSON = $_POST['carrito'] ?? '';

// Validación del tamaño y formato del JSON
if (
    !is_string($carritoJSON) ||
    strlen($carritoJSON) > 10000
) {
    header("Location: $pagina?error=carrito");
    exit;
}

// Conversión del JSON a arreglo
$carrito = json_decode($carritoJSON, true);

// Validación de estructura y límite del carrito
if (
    !is_array($carrito) ||
    array_keys($carrito) !== range(0, count($carrito) - 1) ||
    count($carrito) < 1 ||
    count($carrito) > 20
) {
    header("Location: $pagina?error=carrito");
    exit;
}

// Inicialización de arreglos de productos
$productos = [];
$idsUsados = [];

// Recorrido de productos del carrito
foreach ($carrito as $item) {

    // Validación del producto
    if (!is_array($item)) {
        header("Location: $pagina?error=carrito");
        exit;
    }

    // Obtención del ID del producto
    $idProducto = filter_var(
        $item['id_producto'] ?? null,
        FILTER_VALIDATE_INT
    );

    // Obtención de la cantidad
    $cantidad = filter_var(
        $item['cantidad'] ?? null,
        FILTER_VALIDATE_INT
    );

    // Validación de ID, cantidad y productos duplicados
    if (
        !$idProducto ||
        $idProducto <= 0 ||
        !$cantidad ||
        $cantidad < 1 ||
        $cantidad > 50 ||
        isset($idsUsados[$idProducto])
    ) {
        header("Location: $pagina?error=carrito");
        exit;
    }

    // Registro de identificadores utilizados
    $idsUsados[$idProducto] = true;

    // Agregar producto al arreglo
    $productos[] = [
        'id_producto' => $idProducto,
        'cantidad' => $cantidad
    ];
}

// Procesamiento del pedido
try {

    // Inicialización del modelo
    $modelo = new PedidoPublicoModel();

    // Crear pedido a domicilio
    $idPedido = $modelo->crearPedidoDomicilio(
        $nombre,
        $telefono,
        $direccion,
        $referencias,
        $productos
    );

    // Eliminación del token CSRF
    unset($_SESSION['csrf_pedido']);

    // Confirmación del pedido
    $_SESSION['pedido_confirmado'] = $idPedido;

    // Redirección de pedido exitoso
    header("Location: $pagina?ok=pedido");
    exit;

// Manejo de errores
} catch (Throwable $e) {

    // Registro del error
    error_log(
        'Error en pedido a domicilio: ' . $e->getMessage()
    );

    // Redirección por error
    header("Location: $pagina?error=operacion");
    exit;
}