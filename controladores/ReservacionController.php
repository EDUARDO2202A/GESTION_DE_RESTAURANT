<?php

session_start();


require_once __DIR__ . '/../modelos/ReservacionModel.php';

function regresarReserva(string $estado): void {
    header(
        'Location: ../vistas/inicio.php?reserva=' .
        urlencode($estado) . '#reservar'
    );
    exit;
}

// Validación del metodo post
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    regresarReserva('error');
}

// Validación CSRF
$token = $_POST['csrf'] ?? '';

if (
    !is_string($token) ||
    empty($_SESSION['csrf_reserva']) ||
    !hash_equals($_SESSION['csrf_reserva'], $token)
) {
    regresarReserva('error');
}

// Datos de la reservación
$nombre = $_POST['nombre_contacto'] ?? '';
$telefono = $_POST['telefono'] ?? '';
$fecha = $_POST['fecha'] ?? '';
$hora = $_POST['hora'] ?? '';

// Número de personas
$personas = filter_var(
    $_POST['num_personas'] ?? null,
    FILTER_VALIDATE_INT
);

// Identificador de la mesa
$idMesa = filter_var(
    $_POST['id_mesa'] ?? null,
    FILTER_VALIDATE_INT
);

// Validación del tipo de datos
if (
    !is_string($nombre) ||
    !is_string($telefono) ||
    !is_string($fecha) ||
    !is_string($hora)
) {
    regresarReserva('error');
}

// Limpieza de espacios
$nombre = trim($nombre);
$telefono = trim($telefono);

// Validación de datos de la reservación
if (
    $nombre === '' ||
    mb_strlen($nombre) > 120 ||
    !preg_match('/^[0-9]{10}$/', $telefono) ||
    $personas === false ||
    $personas < 1 ||
    $personas > 12 ||
    $idMesa === false ||
    $idMesa <= 0
) {
    regresarReserva('error');
}

// Configuración de zona horaria
$zona = new DateTimeZone('America/Merida');

// Conversión de fecha y hora
$fechaHora = DateTimeImmutable::createFromFormat(
    '!Y-m-d H:i',
    $fecha . ' ' . $hora,
    $zona
);

// Validación de fecha y hora de reservación
if (
    !$fechaHora ||
    $fechaHora->format('Y-m-d H:i') !== $fecha . ' ' . $hora ||
    $fechaHora <= new DateTimeImmutable('now', $zona)
) {
    regresarReserva('error');
}

// Procesamiento de la reservación
try {

    // Inicialización del modelo
    $modelo = new ReservacionModel();

    // Crear reservación confirmada
    $idReservacion = $modelo->crearConfirmada(
        $nombre,
        $telefono,
        $fechaHora->format('Y-m-d H:i:s'),
        $personas,
        $idMesa
    );

    // Confirmación de reservación
    if ($idReservacion > 0) {
        $_SESSION['reserva_confirmada'] = $idReservacion;

        // Eliminación del token CSRF
        unset($_SESSION['csrf_reserva']);

        regresarReserva('ok');
    }

// Manejo de errores de reservación
} catch (RuntimeException $e) {

    // Mesa ocupada
    if ($e->getMessage() === 'ocupada') {
        regresarReserva('ocupada');
    }

    error_log('Reservación: ' . $e->getMessage());

// Manejo de errores generales
} catch (Throwable $e) {
    error_log('Error al confirmar: ' . $e->getMessage());
}

// Redirección por error
regresarReserva('error');