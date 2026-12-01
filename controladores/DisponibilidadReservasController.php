<?php

require_once __DIR__ . '/../modelos/ReservacionModel.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function responder(int $codigo, array $datos): void {
    http_response_code($codigo);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    responder(405, ['error' => 'Método no permitido.']);
}

$fecha = $_GET['fecha'] ?? '';
$hora = $_GET['hora'] ?? '';

$personas = filter_var(
    $_GET['personas'] ?? null,
    FILTER_VALIDATE_INT
);

if (
    !is_string($fecha) ||
    !is_string($hora) ||
    $personas === false ||
    $personas < 1 ||
    $personas > 12
) {
    responder(400, ['error' => 'Datos inválidos.']);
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
    responder(400, ['error' => 'Selecciona una fecha futura.']);
}

try {
    $modelo = new ReservacionModel();

    $mesas = $modelo->mesasDisponibles(
        $fechaHora->format('Y-m-d H:i:s'),
        $personas
    );

    responder(200, ['mesas' => $mesas]);

} catch (Throwable $e) {
    error_log('Disponibilidad de mesas: ' . $e->getMessage());

    responder(500, [
        'error' => 'No fue posible consultar las mesas.'
    ]);
}
