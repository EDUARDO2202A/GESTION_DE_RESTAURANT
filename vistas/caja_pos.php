<?php
require_once __DIR__ . '/../config/verificar_sesion.php';
require_once __DIR__ . '/../modelos/CajaModel.php';

verificarSesion(['administrador', 'cajero']);

// Token de seguridad para registrar cobros y turnos.
if (empty($_SESSION['csrf_caja'])) {
    $_SESSION['csrf_caja'] = bin2hex(random_bytes(32));
}

$modelo = new CajaModel();

// Obtener información de caja.
$turno = $modelo->obtenerTurnoAbierto();

$resumen = $turno
    ? $modelo->resumenTurno((int)$turno['id_turno'])
    : null;

$pagosTurno = $turno
    ? $modelo->listarPagosTurno((int)$turno['id_turno'])
    : [];

$porCobrar = $modelo->listarPedidosPorCobrar();

// Mensajes del sistema.
$oks = [
    'turno_abierto' => 'Turno de caja abierto correctamente.',
    'turno_cerrado' => 'Turno de caja cerrado correctamente.',
    'pagado'        => 'Pago registrado correctamente.'
];

$errores = [
    'monto'            => 'Ingresa un monto válido.',
    'sin_turno'        => 'Debes abrir un turno antes de cobrar.',
    'pago_invalido'    => 'Revisa los datos del pago.',
    'turno_ya_abierto' => 'Ya existe un turno de caja abierto.',
    'turno_no_cerrado' => 'No se encontró un turno abierto para cerrar.',
    'bd'               => 'Ocurrió un error en la base de datos.'
];

$msgOk    = $oks[$_GET['ok'] ?? ''] ?? '';
$msgError = $errores[$_GET['error'] ?? ''] ?? '';

$ticketId = isset($_GET['ticket'])
    ? (int)$_GET['ticket']
    : 0;

// Función para escapar texto.
function escaparCaja($valor): string {
    return htmlspecialchars(
        (string)$valor,
        ENT_QUOTES,
        'UTF-8'
    );
}

function dineroCaja($valor): string {
    return '$' . number_format((float)$valor, 2);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <script src="../assets/pos_scroll.js" defer></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MipiWeb POS - Caja y Cobros</title>
    <link rel="stylesheet" href="assets/css/caja.css">
    <script src="../assets/caja_pos.js" defer></script>
</head>
<body>

<header class="top-bar">
    <h1>Turnos de Caja y Cobros</h1>
    <a href="panel_pos.php">← Volver al panel</a>
</header>

<?php if ($msgOk): ?>
    <p class="msg-ok">
        <?= escaparCaja($msgOk) ?>
        <?php if ($ticketId > 0): ?>
            <a href="ticket.php?id_pedido=<?= $ticketId ?>">
                Ver / Imprimir Ticket #<?= $ticketId ?>
            </a>
        <?php endif; ?>
    </p>
<?php endif; ?>

<?php if ($msgError): ?>
    <p class="msg-error">
        <?= escaparCaja($msgError) ?>
    </p>
<?php endif; ?>

<div id="mensaje-caja-ajax" role="status" aria-live="polite" hidden></div>

<!-- SECCIÓN: TURNO DE CAJA -->
<section class="card" id="seccion-turno">
    <h2>Turno de Caja</h2>

    <?php if (!$turno): ?>
        <p>No hay ningún turno abierto actualmente.</p>

        <form action="../controladores/CajaController.php" method="POST" class="form-inline">
            <input type="hidden" name="accion" value="abrir_turno">
            <input type="hidden" name="csrf_caja" value="<?= escaparCaja($_SESSION['csrf_caja']) ?>">
            <label>
                Monto inicial ($)
                <input type="number" name="monto_inicial" step="0.01" min="0" value="0.00" required>
            </label>
            <button type="submit">Abrir turno</button>
        </form>
    <?php else: ?>
        <?php
        $esperadoEfectivo = (float)$turno['monto_inicial'] + (float)$resumen['efectivo'];
        ?>
        <p>
            <strong>Turno #<?= (int)$turno['id_turno'] ?></strong>
            | Cajero: <?= escaparCaja($turno['cajero']) ?>
            | Apertura: <?= escaparCaja($turno['fecha_apertura']) ?>
        </p>

        <ul>
            <li>Monto inicial: <strong><?= dineroCaja($turno['monto_inicial']) ?></strong></li>
            <li>Cobrado en efectivo: <strong><?= dineroCaja($resumen['efectivo']) ?></strong></li>
            <li>Cobrado con tarjeta: <strong><?= dineroCaja($resumen['tarjeta']) ?></strong></li>
            <li>Cobrado por transferencia: <strong><?= dineroCaja($resumen['transferencia']) ?></strong></li>
            <li>Total cobrado en el turno: <strong><?= dineroCaja($resumen['total']) ?></strong></li>
            <li>Efectivo esperado en caja: <strong><?= dineroCaja($esperadoEfectivo) ?></strong></li>
        </ul>

        <form action="../controladores/CajaController.php" method="POST" class="form-inline">
            <input type="hidden" name="accion" value="cerrar_turno">
            <input type="hidden" name="csrf_caja" value="<?= escaparCaja($_SESSION['csrf_caja']) ?>">
            <input type="hidden" name="id_turno" value="<?= (int)$turno['id_turno'] ?>">
            <label>
                Monto de cierre contado ($)
                <input type="number" name="monto_cierre" step="0.01" min="0"
                       value="<?= number_format($esperadoEfectivo, 2, '.', '') ?>" required>
            </label>
            <button type="submit">Cerrar turno</button>
        </form>
    <?php endif; ?>
</section>

<!-- SECCIÓN: PEDIDOS POR COBRAR -->
<section class="card" id="seccion-pendientes">
    <h2>Pedidos pendientes de cobro</h2>

    <?php if (empty($porCobrar)): ?>
        <p>No hay pedidos pendientes por cobrar.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Pedido</th>
                    <th>Tipo / Mesa</th>
                    <th>Estado</th>
                    <th>Total</th>
                    <th>Pagado</th>
                    <th>Restante</th>
                    <th>Registrar pago</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($porCobrar as $p): ?>
                    <?php $restante = max(0, (float)$p['total'] - (float)$p['total_pagado']); ?>
                    <tr>
                        <td>#<?= (int)$p['id_pedido'] ?></td>
                        <td>
                            <?php
                            if ($p['tipo'] === 'mesa') {
                                echo 'En mesa';
                            } elseif ($p['tipo'] === 'en_linea') {
                                echo 'A domicilio';
                            } else {
                                echo 'Para llevar';
                            }
                            ?>
                            <?php if (!empty($p['numero_mesa'])): ?>
                                - Mesa #<?= (int)$p['numero_mesa'] ?>
                            <?php endif; ?>
                        </td>
                        <td><?= escaparCaja(str_replace('_', ' ', ucfirst($p['estado']))) ?></td>
                        <td><?= dineroCaja($p['total']) ?></td>
                        <td><?= dineroCaja($p['total_pagado']) ?></td>
                        <td><strong><?= dineroCaja($restante) ?></strong></td>
                        <td>
                            <?php if ($turno): ?>
                                <form action="../controladores/CajaController.php" method="POST" class="form-inline form-cobro-ajax">
                                    <input type="hidden" name="accion" value="registrar_pago">
                                    <input type="hidden" name="csrf_caja" value="<?= escaparCaja($_SESSION['csrf_caja']) ?>">
                                    <input type="hidden" name="id_pedido" value="<?= (int)$p['id_pedido'] ?>">

                                    <select name="metodo" aria-label="Método de pago del pedido <?= (int)$p['id_pedido'] ?>" required>
                                        <option value="efectivo">Efectivo</option>
                                        <option value="tarjeta">Tarjeta</option>
                                        <option value="transferencia">Transferencia</option>
                                    </select>

                                    <input type="number" name="monto" step="0.01" min="0.01"
                                           max="<?= number_format($restante, 2, '.', '') ?>"
                                           value="<?= number_format($restante, 2, '.', '') ?>"
                                           aria-label="Monto a cobrar del pedido <?= (int)$p['id_pedido'] ?>" required>

                                    <button type="submit">Cobrar</button>
                                </form>
                            <?php else: ?>
                                <span>Abre un turno para cobrar.</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>

<!-- SECCIÓN: COBROS DEL TURNO -->
<?php if ($turno): ?>
    <section class="card" id="seccion-pagos">
        <h2>Cobros del turno actual</h2>

        <?php if (empty($pagosTurno)): ?>
            <p>Aún no se han registrado cobros en este turno.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Pago</th>
                        <th>Pedido</th>
                        <th>Método</th>
                        <th>Monto</th>
                        <th>Fecha</th>
                        <th>Ticket</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pagosTurno as $pg): ?>
                        <tr>
                            <td>#<?= (int)$pg['id_pago'] ?></td>
                            <td>#<?= (int)$pg['id_pedido'] ?></td>
                            <td><?= escaparCaja(ucfirst($pg['metodo'])) ?></td>
                            <td><?= dineroCaja($pg['monto']) ?></td>
                            <td><?= escaparCaja($pg['fecha_pago']) ?></td>
                            <td>
                                <a href="ticket.php?id_pedido=<?= (int)$pg['id_pedido'] ?>">Ver ticket</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>
<?php endif; ?>

</body>
</html>