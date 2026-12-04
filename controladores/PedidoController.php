<?php

// Importación de archivos
require_once __DIR__ . '/../config/verificar_sesion.php';
require_once __DIR__ . '/../modelos/PedidoModel.php';

// Verificación de sesión y roles
verificarSesion(['administrador', 'cajero', 'mesero']);

// Inicialización del modelo
$modelo = new PedidoModel();
$accion = $_POST['accion'] ?? '';

// Validación CSRF
function validarCsrfPedidos(): void {
    $token = $_POST['csrf_pedidos'] ?? '';
    if (
        !is_string($token) ||
        empty($_SESSION['csrf_pedidos']) ||
        !hash_equals($_SESSION['csrf_pedidos'], $token)
    ) {
        header('Location: ../vistas/pedidos.php?error=csrf');
        exit;
    }
}

// Gestión de mesas y pedidos
try {

    // Crear mesa
    if ($accion === 'crear_mesa' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        validarCsrfPedidos();

        $numero    = (int)($_POST['numero'] ?? 0);
        $capacidad = (int)($_POST['capacidad'] ?? 0);

        // Validación de datos de la mesa
        if ($numero <= 0 || $capacidad <= 0) {
            header('Location: ../vistas/pedidos.php?error=mesa_campos');
            exit;
        }

        $modelo->crearMesa($numero, $capacidad);
        header('Location: ../vistas/pedidos.php?ok=mesa_creada');
        exit;
    }

    // Cambiar estado de la mesa
    if ($accion === 'estado_mesa' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        validarCsrfPedidos();

        $idMesa = (int)($_POST['id_mesa'] ?? 0);
        $estado = $_POST['estado'] ?? '';

        if ($idMesa > 0 && in_array($estado, ['libre', 'ocupada', 'reservada'], true)) {
            $modelo->cambiarEstadoMesa($idMesa, $estado);
        }

        header('Location: ../vistas/pedidos.php?ok=mesa_estado');
        exit;
    }

    // Crear pedido
    if ($accion === 'crear_pedido' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        validarCsrfPedidos();

        // Datos del pedido
        $tipo   = $_POST['tipo'] ?? 'mesa';
        $idMesa = !empty($_POST['id_mesa']) ? (int)$_POST['id_mesa'] : null;
        $notas  = trim($_POST['notas'] ?? '');

        // Validación del tipo de pedido
        if (!in_array($tipo, ['mesa', 'para_llevar'], true)) {
            header('Location: ../vistas/pedidos.php?error=pedido_campos');
            exit;
        }

        // Validación de mesa seleccionada
        if ($tipo === 'mesa' && !$idMesa) {
            header('Location: ../vistas/pedidos.php?error=falta_mesa');
            exit;
        }

        // Cantidades y observaciones de productos
        $cantidades    = $_POST['cantidad'] ?? [];
        $observaciones = $_POST['observaciones'] ?? [];
        $items = [];

        // Recorrido de productos seleccionados
        foreach ($cantidades as $idProd => $cant) {
            $cantInt = (int)$cant;
            if ($cantInt > 0) {
                $items[] = [
                    'id_producto'   => (int)$idProd,
                    'cantidad'      => $cantInt,
                    'observaciones' => $observaciones[$idProd] ?? '',
                ];
            }
        }

        // Validación de pedido vacío
        if (empty($items)) {
            header('Location: ../vistas/pedidos.php?error=sin_productos');
            exit;
        }

        // Guardar pedido
        $modelo->crearPedido($tipo, $idMesa, (int)$_SESSION['id_usuario'], $notas, $items);
        header('Location: ../vistas/pedidos.php?ok=pedido_creado');
        exit;
    }

    // Cambiar estado del pedido
    if ($accion === 'estado_pedido' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        validarCsrfPedidos();

        $idPedido = (int)($_POST['id_pedido'] ?? 0);
        $estado   = $_POST['estado'] ?? '';

        // Estados permitidos del pedido
        $validos  = ['recibido', 'en_preparacion', 'listo', 'entregado', 'cancelado'];

        // Validación del estado
        if ($idPedido <= 0 || !in_array($estado, $validos, true)) {
            header('Location: ../vistas/pedidos.php?error=transicion_invalida');
            exit;
        }

        // Actualizar estado del pedido
        $modelo->cambiarEstadoPedido($idPedido, $estado);
        header('Location: ../vistas/pedidos.php?ok=pedido_estado');
        exit;
    }

// Manejo de errores de pedidos
} catch (RuntimeException $e) {
    $codigo = $e->getMessage();

    if (in_array($codigo, ['pedido_pagado', 'transicion_invalida', 'pedido_no_encontrado'], true)) {
        header('Location: ../vistas/pedidos.php?error=' . $codigo);
        exit;
    }

    header('Location: ../vistas/pedidos.php?error=sin_productos');
    exit;

// Manejo de errores generales
} catch (Throwable $e) {
    header('Location: ../vistas/pedidos.php?error=bd');
    exit;
}

// Redirección final
header('Location: ../vistas/pedidos.php');
exit;