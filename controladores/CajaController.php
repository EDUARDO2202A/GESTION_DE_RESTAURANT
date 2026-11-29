<?php
require_once __DIR__ . '/../config/verificar_sesion.php';
require_once __DIR__ . '/../modelos/CajaModel.php';

verificarSesion(['administrador', 'cajero']);

$modelo = new CajaModel();
$accion = $_POST['accion'] ?? '';

$esAjax = (
    $_SERVER['HTTP_X_REQUESTED_WITH'] ?? ''
) === 'XMLHttpRequest';

function validarCsrfCaja(): void {
    $token = $_POST['csrf_caja'] ?? '';
    if (
        !is_string($token) ||
        empty($_SESSION['csrf_caja']) ||
        !hash_equals($_SESSION['csrf_caja'], $token)
    ) {
        throw new RuntimeException(
            'Sesión de caja inválida. Actualiza la página.'
        );
    }
}

function responderCaja(
    bool $exito,
    string $mensaje,
    int $codigo = 200,
    array $datos = []
): void {
    http_response_code($codigo);

    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');

    echo json_encode(
        array_merge([
            'exito' => $exito,
            'mensaje' => $mensaje
        ], $datos),
        JSON_UNESCAPED_UNICODE
    );

    exit;
}

try {

    // ABRIR TURNO
    if (
        $accion === 'abrir_turno' &&
        $_SERVER['REQUEST_METHOD'] === 'POST'
    ) {
        validarCsrfCaja();

        $montoInicial = (float)(
            $_POST['monto_inicial'] ?? -1
        );

        if ($montoInicial < 0) {
            header('Location: ../vistas/caja_pos.php?error=monto');
            exit;
        }

        $abierto = $modelo->abrirTurno(
            (int)$_SESSION['id_usuario'],
            $montoInicial
        );

        if (!$abierto) {
            header('Location: ../vistas/caja_pos.php?error=turno_ya_abierto');
            exit;
        }

        header('Location: ../vistas/caja_pos.php?ok=turno_abierto');
        exit;
    }

    // CERRAR TURNO
    if (
        $accion === 'cerrar_turno' &&
        $_SERVER['REQUEST_METHOD'] === 'POST'
    ) {
        validarCsrfCaja();

        $idTurno = (int)(
            $_POST['id_turno'] ?? 0
        );

        $montoCierre = (float)(
            $_POST['monto_cierre'] ?? -1
        );

        if ($idTurno <= 0 || $montoCierre < 0) {
            header('Location: ../vistas/caja_pos.php?error=monto');
            exit;
        }

        $cerrado = $modelo->cerrarTurno(
            $idTurno,
            $montoCierre
        );

        if (!$cerrado) {
            header('Location: ../vistas/caja_pos.php?error=turno_no_cerrado');
            exit;
        }

        header('Location: ../vistas/caja_pos.php?ok=turno_cerrado');
        exit;
    }

    // REGISTRAR PAGO
    if (
        $accion === 'registrar_pago' &&
        $_SERVER['REQUEST_METHOD'] === 'POST'
    ) {
        validarCsrfCaja();

        $turno = $modelo->obtenerTurnoAbierto();

        if (!$turno) {
            throw new RuntimeException(
                'Debes abrir un turno antes de cobrar.'
            );
        }

        $idPedido = filter_var(
            $_POST['id_pedido'] ?? null,
            FILTER_VALIDATE_INT
        );

        $metodo = $_POST['metodo'] ?? '';

        $montoTexto = $_POST['monto'] ?? '';

        if (
            !is_string($montoTexto) ||
            !preg_match(
                '/^\d+(\.\d{1,2})?$/',
                $montoTexto
            )
        ) {
            throw new RuntimeException(
                'Ingresa un importe válido con hasta dos decimales.'
            );
        }

        $monto = (float)$montoTexto;

        if (
            !$idPedido ||
            $idPedido <= 0 ||
            $monto <= 0 ||
            !is_finite($monto) ||
            !is_string($metodo) ||
            !in_array(
                $metodo,
                ['efectivo', 'tarjeta', 'transferencia'],
                true
            )
        ) {
            throw new RuntimeException(
                'Revisa los datos del pago.'
            );
        }

        $modelo->registrarPago(
            $idPedido,
            (int)$turno['id_turno'],
            $metodo,
            $monto
        );

        // Respuesta sin redirección.
        if ($esAjax) {
            responderCaja(
                true,
                'Pago registrado correctamente.',
                200,
                [
                    'id_pedido' => $idPedido,
                    'ticket' => 'ticket.php?id_pedido=' . $idPedido
                ]
            );
        }

        // Respuesta tradicional.
        header(
            'Location: ../vistas/caja_pos.php?ok=pagado&ticket='
            . $idPedido
        );
        exit;
    }

} catch (RuntimeException $e) {

    if ($esAjax) {
        responderCaja(
            false,
            $e->getMessage(),
            422
        );
    }

    header(
        'Location: ../vistas/caja_pos.php?error=pago_invalido'
    );
    exit;

} catch (Throwable $e) {

    error_log(
        'Error de Caja: ' . $e->getMessage()
    );

    if ($esAjax) {
        responderCaja(
            false,
            'No se pudo procesar el pago. Verifica los cobros antes de reintentarlo.',
            500
        );
    }

    header(
        'Location: ../vistas/caja_pos.php?error=bd'
    );
    exit;
}

header('Location: ../vistas/caja_pos.php');
exit;