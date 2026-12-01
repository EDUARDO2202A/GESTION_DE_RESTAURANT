<?php
require_once __DIR__ . '/../config/verificar_sesion.php';
require_once __DIR__ . '/../modelos/PedidoModel.php';

verificarSesion(['administrador', 'cajero', 'mesero']);

if (empty($_SESSION['csrf_pedidos'])) {
    $_SESSION['csrf_pedidos'] = bin2hex(random_bytes(32));
}

$modelo    = new PedidoModel();
$mesas     = $modelo->listarMesas();
$productos = $modelo->listarProductosDisponibles();
$pedidos   = $modelo->listarPedidosActivos();

$idsPedidos        = array_column($pedidos, 'id_pedido');
$detallesPorPedido = $modelo->obtenerDetallesPorPedidos($idsPedidos);

$categoriasFiltro = [];
foreach ($productos as $prod) {
    $categoriasFiltro[(int)$prod['id_categoria']] = [
        'nombre' => $prod['categoria'],
        'tipo'   => $prod['tipo_categoria'],
    ];
}
uasort($categoriasFiltro, fn($a, $b) => strcmp($a['nombre'], $b['nombre']));

$oks = [
    'mesa_creada'   => 'Mesa agregada correctamente.',
    'mesa_estado'   => 'Estado de la mesa actualizado.',
    'pedido_creado' => 'Pedido registrado correctamente.',
    'pedido_estado' => 'Estado del pedido actualizado.'
];

$errores = [
    'csrf'                 => 'Sesión inválida. Actualiza la página e intenta de nuevo.',
    'mesa_campos'          => 'Ingresa un número y capacidad válidos.',
    'pedido_campos'        => 'Tipo de pedido inválido.',
    'falta_mesa'           => 'Selecciona una mesa.',
    'sin_productos'        => 'Selecciona al menos un producto.',
    'pedido_pagado'        => 'No se puede cancelar un pedido que ya tiene pagos registrados.',
    'transicion_invalida'  => 'No se permite cambiar al estado seleccionado.',
    'pedido_no_encontrado' => 'El pedido ya no existe.',
    'bd'                   => 'Ocurrió un error al guardar en la base de datos.'
];

$msgOk    = $oks[$_GET['ok'] ?? ''] ?? '';
$msgError = $errores[$_GET['error'] ?? ''] ?? '';

function escaparPedido($valor): string {
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MipiWeb POS - Pedidos y Mesas</title>
    <link rel="stylesheet" href="assets/css/pedidos.css">
    <script src="../assets/pos_scroll.js" defer></script>
    <script src="../assets/pedidos_pos.js" defer></script>
</head>
<body>

<header class="top-bar">
    <h1>Pedidos y Mesas</h1>
    <a href="panel_pos.php">← Volver al panel</a>
</header>

<?php if ($msgOk): ?>
    <p class="msg-ok"><?= escaparPedido($msgOk) ?></p>
<?php endif; ?>

<?php if ($msgError): ?>
    <p class="msg-error"><?= escaparPedido($msgError) ?></p>
<?php endif; ?>

<nav class="acciones-pos">
    <button type="button" data-panel="panel-pedidos" aria-controls="panel-pedidos" aria-expanded="false">
        Pedidos activos (<?= count($pedidos) ?>)
    </button>
    <button type="button" data-panel="panel-mesas" aria-controls="panel-mesas" aria-expanded="false">
        Administrar mesas
    </button>
</nav>

<!-- PANEL: PEDIDOS ACTIVOS -->
<section id="panel-pedidos" class="panel-extra" hidden>
    <div class="panel-titulo">
        <h2>Pedidos activos</h2>
        <button type="button" class="cerrar-panel">Cerrar</button>
    </div>

    <?php if (empty($pedidos)): ?>
        <p>No hay pedidos activos actualmente.</p>
    <?php else: ?>
        <?php foreach ($pedidos as $ped): ?>
            <?php $detalles = $detallesPorPedido[(int)$ped['id_pedido']] ?? []; ?>

            <article class="pedido-activo">
                <div class="pedido-encabezado">
                    <strong>Pedido #<?= (int)$ped['id_pedido'] ?></strong>
                    <span><?= escaparPedido(str_replace('_', ' ', ucfirst($ped['estado']))) ?></span>
                </div>

                <p>
                    <?php if ($ped['tipo'] === 'mesa'): ?>
                        En mesa
                        <?php if (!empty($ped['numero_mesa'])): ?>
                            #<?= (int)$ped['numero_mesa'] ?>
                        <?php endif; ?>
                    <?php elseif ($ped['tipo'] === 'en_linea'): ?>
                        A domicilio
                    <?php else: ?>
                        Para llevar
                    <?php endif; ?>
                </p>

                <ul>
                    <?php foreach ($detalles as $detalle): ?>
                        <li>
                            <?= (int)$detalle['cantidad'] ?> × <?= escaparPedido($detalle['producto']) ?>
                            <?php if (!empty($detalle['observaciones'])): ?>
                                <small><?= escaparPedido($detalle['observaciones']) ?></small>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <?php if (!empty($ped['notas'])): ?>
                    <p><strong>Notas:</strong> <?= escaparPedido($ped['notas']) ?></p>
                <?php endif; ?>

                <?php if ($ped['tipo'] === 'en_linea'): ?>
                    <details>
                        <summary>Ver datos de entrega</summary>
                        <p><strong>Cliente:</strong> <?= escaparPedido($ped['nombre_contacto'] ?? 'No registrado') ?></p>
                        <p><strong>Teléfono:</strong> <?= escaparPedido($ped['telefono'] ?? 'No registrado') ?></p>
                        <p><strong>Dirección:</strong> <?= nl2br(escaparPedido($ped['direccion'] ?? 'No registrada')) ?></p>
                        <?php if (!empty($ped['referencias'])): ?>
                            <p><strong>Referencias:</strong> <?= nl2br(escaparPedido($ped['referencias'])) ?></p>
                        <?php endif; ?>
                    </details>
                <?php endif; ?>

                <div class="pedido-pie">
                    <strong>$<?= number_format((float)$ped['total'], 2) ?></strong>

                    <form action="../controladores/PedidoController.php" method="POST" class="form-estado">
                        <input type="hidden" name="accion" value="estado_pedido">
                        <input type="hidden" name="csrf_pedidos" value="<?= escaparPedido($_SESSION['csrf_pedidos']) ?>">
                        <input type="hidden" name="id_pedido" value="<?= (int)$ped['id_pedido'] ?>">

                        <select name="estado">
                            <?php
                            $estados = [
                                'recibido'       => 'Recibido',
                                'en_preparacion' => 'En preparación',
                                'listo'          => 'Listo',
                                'entregado'      => 'Entregado',
                                'cancelado'      => 'Cancelado'
                            ];
                            ?>
                            <?php foreach ($estados as $valor => $texto): ?>
                                <option value="<?= escaparPedido($valor) ?>" <?= $ped['estado'] === $valor ? 'selected' : '' ?>>
                                    <?= escaparPedido($texto) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <button type="submit">Actualizar</button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</section>

<!-- PANEL: ADMINISTRAR MESAS -->
<section id="panel-mesas" class="panel-extra" hidden>
    <div class="panel-titulo">
        <h2>Administrar mesas</h2>
        <button type="button" class="cerrar-panel">Cerrar</button>
    </div>

    <form action="../controladores/PedidoController.php" method="POST" class="form-mesa">
        <input type="hidden" name="accion" value="crear_mesa">
        <input type="hidden" name="csrf_pedidos" value="<?= escaparPedido($_SESSION['csrf_pedidos']) ?>">

        <label>
            Número de mesa
            <input type="number" name="numero" min="1" required>
        </label>
        <label>
            Capacidad
            <input type="number" name="capacidad" min="1" required>
        </label>
        <button type="submit">Agregar mesa</button>
    </form>

    <div class="lista-mesas">
        <?php if (empty($mesas)): ?>
            <p>No hay mesas registradas.</p>
        <?php else: ?>
            <?php foreach ($mesas as $mesa): ?>
                <form action="../controladores/PedidoController.php" method="POST" class="mesa-fila">
                    <input type="hidden" name="accion" value="estado_mesa">
                    <input type="hidden" name="csrf_pedidos" value="<?= escaparPedido($_SESSION['csrf_pedidos']) ?>">
                    <input type="hidden" name="id_mesa" value="<?= (int)$mesa['id_mesa'] ?>">

                    <div>
                        <strong>Mesa #<?= (int)$mesa['numero'] ?></strong>
                        <small><?= (int)$mesa['capacidad'] ?> personas</small>
                    </div>

                    <select name="estado">
                        <?php
                        $estadosMesa = [
                            'libre'     => 'Libre',
                            'ocupada'   => 'Ocupada',
                            'reservada' => 'Reservada'
                        ];
                        ?>
                        <?php foreach ($estadosMesa as $valor => $texto): ?>
                            <option value="<?= escaparPedido($valor) ?>" <?= $mesa['estado'] === $valor ? 'selected' : '' ?>>
                                <?= escaparPedido($texto) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit">Guardar</button>
                </form>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<!-- ÁREA PRINCIPAL: NUEVO PEDIDO -->
<main class="nuevo-pedido">
    <h2>Nuevo pedido</h2>

    <form id="form-nuevo-pedido" action="../controladores/PedidoController.php" method="POST">
        <input type="hidden" name="accion" value="crear_pedido">
        <input type="hidden" name="csrf_pedidos" value="<?= escaparPedido($_SESSION['csrf_pedidos']) ?>">

        <div class="datos-pedido">
            <label>
                Tipo de pedido
                <select name="tipo" id="tipo-pedido" required>
                    <option value="mesa">En mesa</option>
                    <option value="para_llevar">Para llevar</option>
                </select>
            </label>

            <label id="campo-mesa">
                Mesa
                <select name="id_mesa" id="mesa-pedido">
                    <option value="">Seleccionar mesa</option>
                    <?php foreach ($mesas as $mesa): ?>
                        <option value="<?= (int)$mesa['id_mesa'] ?>">
                            Mesa #<?= (int)$mesa['numero'] ?> (<?= escaparPedido($mesa['estado']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>
                Notas generales
                <input type="text" name="notas" placeholder="Opcional">
            </label>
        </div>

        <div class="area-venta">
            <section class="catalogo">
                <h3>Productos</h3>

                <div class="filtros-catalogo">
                    <select id="filtro-tipo-pos" aria-label="Filtrar por tipo">
                        <option value="todos">Todos los tipos</option>
                        <option value="comidas">Comidas</option>
                        <option value="bebidas">Bebidas</option>
                        <option value="postres">Postres</option>
                    </select>

                    <select id="filtro-categoria-pos" aria-label="Filtrar por categoría">
                        <option value="todas" data-tipo="todos">Todas las categorías</option>
                        <?php foreach ($categoriasFiltro as $idCat => $cat): ?>
                            <option value="<?= (int)$idCat ?>" data-tipo="<?= escaparPedido($cat['tipo']) ?>">
                                <?= escaparPedido($cat['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <input type="search" id="buscar-producto" placeholder="Buscar producto..." aria-label="Buscar producto">

                <div class="lista-productos">
                    <?php if (empty($productos)): ?>
                        <p>No hay productos disponibles.</p>
                    <?php else: ?>
                        <?php foreach ($productos as $producto): ?>
                            <article class="producto-fila"
                                    data-nombre="<?= escaparPedido($producto['nombre']) ?>"
                                    data-categoria="<?= escaparPedido($producto['categoria']) ?>"
                                    data-id-categoria="<?= (int)$producto['id_categoria'] ?>"
                                    data-tipo="<?= escaparPedido($producto['tipo_categoria']) ?>"
                                    data-precio="<?= escaparPedido($producto['precio']) ?>">
                                <div class="producto-info">
                                    <strong><?= escaparPedido($producto['nombre']) ?></strong>
                                    <small><?= escaparPedido($producto['categoria']) ?> · $<?= number_format((float)$producto['precio'], 2) ?></small>
                                </div>

                                <div class="cantidad-control">
                                    <button type="button" class="btn-restar" aria-label="Restar <?= escaparPedido($producto['nombre']) ?>">−</button>
                                    <input type="number" class="cantidad" name="cantidad[<?= (int)$producto['id_producto'] ?>]"
                                        value="0" min="0" readonly aria-label="Cantidad de <?= escaparPedido($producto['nombre']) ?>">
                                    <button type="button" class="btn-sumar" aria-label="Sumar <?= escaparPedido($producto['nombre']) ?>">+</button>
                                </div>

                                <input type="text" class="observacion" name="observaciones[<?= (int)$producto['id_producto'] ?>]"
                                    placeholder="Observaciones (opcional)">
                            </article>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </section>

            <aside class="resumen-pedido">
                <h3>Pedido actual</h3>
                <div id="resumen-productos">
                    <p class="resumen-vacio">No has agregado productos.</p>
                </div>
                <div class="resumen-total">
                    <span>Total estimado</span>
                    <strong id="total-pedido">$0.00</strong>
                </div>
                <button type="submit" id="registrar-pedido" class="btn-registrar" disabled>Registrar pedido</button>
            </aside>
        </div>
    </form>
</main>

</body>
</html>