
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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    regresarReserva('error');
}

$token = $_POST['csrf'] ?? '';

if (
    !is_string($token) ||
    empty($_SESSION['csrf_reserva']) ||
    !hash_equals($_SESSION['csrf_reserva'], $token)
) {
    regresarReserva('error');
}

$nombre = $_POST['nombre_contacto'] ?? '';
$telefono = $_POST['telefono'] ?? '';
$fecha = $_POST['fecha'] ?? '';
$hora = $_POST['hora'] ?? '';

$personas = filter_var(
    $_POST['num_personas'] ?? null,
    FILTER_VALIDATE_INT
);

$idMesa = filter_var(
    $_POST['id_mesa'] ?? null,
    FILTER_VALIDATE_INT
);

if (
    !is_string($nombre) ||
    !is_string($telefono) ||
    !is_string($fecha) ||
    !is_string($hora)
) {
    regresarReserva('error');
}

$nombre = trim($nombre);
$telefono = trim($telefono);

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

$zona = new DateTimeZone('America/Merida');

$fechaHora = DateTimeImmutable::createFromFormat(
    '!Y-m-d H:i',
    $fecha . ' ' . $hora,
    $zona
);

if (
    !$fechaHora ||
    $fechaHora->format('Y-m-d H:i') !== $fecha . ' ' . $hora ||
    $fechaHora <= new DateTimeImmutable('now', $zona)
) {
    regresarReserva('error');
}

try {
    $modelo = new ReservacionModel();

    $idReservacion = $modelo->crearConfirmada(
        $nombre,
        $telefono,
        $fechaHora->format('Y-m-d H:i:s'),
        $personas,
        $idMesa
    );

    if ($idReservacion > 0) {
        $_SESSION['reserva_confirmada'] = $idReservacion;

        unset($_SESSION['csrf_reserva']);

        regresarReserva('ok');
    }

} catch (RuntimeException $e) {
    if ($e->getMessage() === 'ocupada') {
        regresarReserva('ocupada');
    }

    error_log('Reservación: ' . $e->getMessage());

} catch (Throwable $e) {
    error_log('Error al confirmar: ' . $e->getMessage());
}

regresarReserva('error');
