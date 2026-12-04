<?php

// Importación de archivos
require_once __DIR__ . '/../config/verificar_sesion.php';
require_once __DIR__ . '/../modelos/ReservacionModel.php';

// Verificación de sesión y roles
verificarSesion(['administrador', 'cajero']);

// Validación del método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../vistas/reservaciones_pos.php');
    exit;
}

// Validación CSRF
$token = $_POST['csrf'] ?? '';

if (
    !is_string($token) ||
    empty($_SESSION['csrf_reserva_admin']) ||
    !hash_equals($_SESSION['csrf_reserva_admin'], $token)
) {
    header('Location: ../vistas/reservaciones_pos.php?error=seguridad');
    exit;
}

// Obtener acción
$accion = $_POST['accion'] ?? '';

// Identificador de la reservación
$idReservacion = filter_var(
    $_POST['id_reservacion'] ?? null,
    FILTER_VALIDATE_INT
);

// Identificador de la mesa
$idMesa = filter_var(
    $_POST['id_mesa'] ?? null,
    FILTER_VALIDATE_INT
);

// Validación de datos y acciones permitidas
if (
    $idReservacion === false ||
    $idReservacion === null ||
    $idReservacion <= 0 ||
    !in_array($accion, ['confirmar', 'rechazar'], true)
) {
    header('Location: ../vistas/reservaciones_pos.php?error=datos');
    exit;
}

// Gestión de reservaciones
try {

    // Inicialización del modelo
    $modelo = new ReservacionModel();

    // Confirmar o rechazar reservación y asignar mesa
    $modelo->gestionar(
        $idReservacion,
        $accion,
        $accion === 'confirmar' && $idMesa !== false
            ? $idMesa
            : null
    );

    // Redirección de operación exitosa
    header(
        'Location: ../vistas/reservaciones_pos.php?ok=' .
        $accion
    );
    exit;

// Manejo de errores
} catch (Throwable $e) {

    // Registro de errores en el servidor
    error_log('Error de reservaciones: ' . $e->getMessage());

    // Redirección por error
    header(
        'Location: ../vistas/reservaciones_pos.php?error=operacion'
    );
    exit;
}