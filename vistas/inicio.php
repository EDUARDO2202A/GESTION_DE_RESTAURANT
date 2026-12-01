<?php
session_start();

// Mensaje de estado para el formulario de reservaciones.
$estadoReserva = isset($_GET['reserva']) && is_string($_GET['reserva'])
    ? $_GET['reserva']
    : '';

// Token de seguridad para reservaciones
if (empty($_SESSION['csrf_reserva'])) {
    $_SESSION['csrf_reserva'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/../modelos/conexion.php';
require_once __DIR__ . '/../modelos/GaleriaModel.php';

$conexion = new Conexion();
$db = $conexion->conectar();

// Información del restaurante
$stmtRest = $db->prepare("SELECT * FROM restaurante LIMIT 1");
$stmtRest->execute();
$restaurante = $stmtRest->fetch();

// Productos disponibles
$sqlProductos = "SELECT p.*, c.nombre AS categoria, COALESCE(c.tipo, 'comidas') AS tipo_categoria
                 FROM productos p
                 INNER JOIN categorias c
                    ON p.id_categoria = c.id_categoria
                 WHERE p.disponible = TRUE
                 ORDER BY p.id_producto DESC";

$stmtProd = $db->prepare($sqlProductos);
$stmtProd->execute();
$platillos = $stmtProd->fetchAll();

// Fotografías visibles de Nuestra historia (ordenadas desde el POS).
$galeriaModel = new GaleriaModel();
$fotosHistoria = $galeriaModel->listarActivas();

$categoriasMenu = [];
foreach ($platillos as $producto) {
    $categoriasMenu[(int)$producto['id_categoria']] = [
        'nombre' => $producto['categoria'],
        'tipo'   => $producto['tipo_categoria'],
    ];
}

uasort($categoriasMenu, fn($a, $b) => strcmp($a['nombre'], $b['nombre']));

function escapar($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= escapar($restaurante['nombre'] ?? 'MipiWeb') ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="assets/css/variables-publicas.css">
    <link rel="stylesheet" href="assets/css/inicio.css">

    <!-- Estilos de las fotografías de los productos -->
    <style>
        .producto-foto {
            position: relative;
            width: 100%;
            height: 190px;
            background: var(--crema);
            overflow: hidden;
        }

        .producto-foto img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            transition: transform 0.35s ease;
        }

        .producto-card:hover .producto-foto img {
            transform: scale(1.05);
        }

        .producto-etiqueta {
            position: absolute;
            left: 14px;
            bottom: 14px;
            padding: 8px 14px;
            border-radius: 999px;
            background: var(--blanco);
            color: var(--texto);
            font-size: 0.85rem;
            font-weight: 700;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.12);
        }

        @media (prefers-reduced-motion: reduce) {
            .producto-foto img {
                transition: none;
            }
        }
    </style>

    <!-- JavaScript -->
    <script src="../assets/inicio.js?v=3" defer></script>
    <script src="../assets/reservas_disponibilidad.js?v=1" defer></script>
</head>

<body class="inicio-page">

    <!-- ===== BARRA DE NAVEGACIÓN ===== -->
    <header class="navbar" id="navbar">
        <nav class="nav-contenedor" aria-label="Navegación principal">
            <a href="#inicio" class="nav-logo">MIPI IWEB</a>

            <button class="nav-toggle" id="nav-toggle" type="button"
                    aria-label="Abrir menú" aria-expanded="false" aria-controls="nav-enlaces">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <div class="nav-enlaces" id="nav-enlaces">
                <a href="#inicio">Inicio</a>
                <a href="#menu">Menú</a>
                <a href="#nosotros">Nosotros</a>
                <a href="#reservar" class="nav-reservar">Reservar mesa</a>
            </div>
        </nav>
    </header>

    <!-- ===== CONTENIDO PRINCIPAL ===== -->
    <main class="pagina-principal">

        <!-- ===== PORTADA ===== -->
        <section id="inicio" class="hero">
            <div class="hero-contenido">
                <span class="etiqueta">BIENVENIDO A MIPI IWEB</span>

                <h1><?= escapar($restaurante['nombre'] ?? 'MipiWeb') ?></h1>

                <p class="hero-descripcion">
                    <?= escapar($restaurante['descripcion'] ?? 'Cocina para uno, cocina para todos.') ?>
                </p>

                <div class="hero-botones">
                    <a href="#menu" class="boton boton-principal">Explorar menú</a>
                    <a href="pedido_domicilio.php" class="boton boton-secundario">Pedir a domicilio</a>
                    <a href="#nosotros" class="boton boton-secundario">Conócenos</a>
                </div>

                <span class="indicador-scroll">Desliza para descubrir ↓</span>
            </div>
        </section>

        <!-- ===== MENÚ ===== -->
        <section id="menu" class="seccion-menu">
            <div class="contenedor">
                <div class="encabezado-seccion revelar">
                    <span class="etiqueta-seccion">NUESTROS SABORES</span>
                    <h2>Descubre nuestro menú</h2>
                    <p>Platillos preparados para disfrutar y compartir.</p>
                </div>

                <?php if (!empty($platillos)): ?>
                    <div class="menu-filtro">
                        <div class="filtro-grupo">
                            <label for="filtro-tipo">Tipo</label>
                            <select id="filtro-tipo">
                                <option value="comidas">Comidas</option>
                                <option value="bebidas">Bebidas</option>
                                <option value="postres">Postres</option>
                            </select>
                        </div>

                        <div class="filtro-grupo">
                            <label for="filtro-categoria">Explorar por categoría</label>
                            <select id="filtro-categoria">
                                <option value="todas" data-tipo="todos">Todas las categorías</option>
                                <?php foreach ($categoriasMenu as $id => $cat): ?>
                                    <option value="<?= (int)$id ?>" data-tipo="<?= escapar($cat['tipo']) ?>">
                                        <?= escapar($cat['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="productos-grid">
                    <?php foreach ($platillos as $producto): ?>
                        <article
                            class="producto-card revelar"
                            data-tipo="<?= escapar($producto['tipo_categoria']) ?>"
                            data-categoria="<?= (int)$producto['id_categoria'] ?>">

                            <?php if (!empty($producto['imagen'])): ?>
                                <div class="producto-foto">
                                    <img
                                        src="../<?= escapar(ltrim((string)$producto['imagen'], '/')) ?>"
                                        alt="<?= escapar($producto['nombre']) ?>"
                                        loading="lazy"
                                        decoding="async">
                                    <span class="producto-etiqueta">
                                        <?= escapar($producto['categoria']) ?>
                                    </span>
                                </div>
                            <?php else: ?>
                                <div class="producto-decoracion">
                                    <span><?= escapar($producto['categoria']) ?></span>
                                </div>
                            <?php endif; ?>

                            <div class="producto-info">
                                <h3><?= escapar($producto['nombre']) ?></h3>
                                <p><?= escapar($producto['descripcion'] ?? '') ?></p>
                                <strong>$<?= number_format((float)$producto['precio'], 2) ?></strong>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <?php if (empty($platillos)): ?>
                    <p class="mensaje-vacio">Próximamente tendremos nuevos platillos.</p>
                <?php endif; ?>
            </div>
        </section>

        <!-- ===== RESERVACIONES ===== -->
        <section id="reservar" class="seccion-reservaciones">
            <div class="contenedor reservas-contenido">
                <div class="reservas-encabezado revelar">
                    <span class="reservas-etiqueta">RESERVACIONES</span>
                    <h2>Una mesa te espera.</h2>
                    <p>Los mejores momentos se comparten. Solicita tu mesa y disfruta con nosotros.</p>
                </div>

                
<?php if ($estadoReserva === 'ok'): ?>
    <p class="reserva-exito" role="status">
        ¡Tu reservación ha sido confirmada!
        <?php if (!empty($_SESSION['reserva_confirmada'])): ?>
            Folio #<?= (int)$_SESSION['reserva_confirmada'] ?>.
        <?php endif; ?>
        Te esperamos.
    </p>
    <?php unset($_SESSION['reserva_confirmada']); ?>

<?php elseif ($estadoReserva === 'ocupada'): ?>
    <p class="reserva-error" role="alert">
        La mesa seleccionada acaba de ocuparse.
        Elige otra mesa u otro horario.
    </p>

<?php elseif ($estadoReserva === 'error'): ?>
    <p class="reserva-error" role="alert">
        No fue posible completar la reservación.
        Revisa tus datos e inténtalo nuevamente.
    </p>
<?php endif; ?>


                <form class="form-reservacion revelar" id="form-reservacion"
                      action="../controladores/ReservacionController.php" method="POST">
                    <input type="hidden" name="csrf" value="<?= escapar($_SESSION['csrf_reserva']) ?>">

                    <div class="campo-reserva">
                        <label for="nombre_contacto">Nombre completo</label>
                        <input type="text" id="nombre_contacto" name="nombre_contacto"
                               placeholder="Escribe tu nombre completo" maxlength="120"
                               autocomplete="name" required>
                    </div>

                    <div class="campo-reserva">
                        <label for="telefono">Teléfono</label>
                        <input type="tel" id="telefono" name="telefono"
                               placeholder="Ej. 9861234567" inputmode="numeric"
                               pattern="[0-9]{10}" minlength="10" maxlength="10" required>
                    </div>

                    <div class="reservas-grid">
                        <div class="campo-reserva">
                            <label for="fecha">Fecha</label>
                            <input type="date" id="fecha" name="fecha" min="<?= date('Y-m-d') ?>" required>
                        </div>

                        <div class="campo-reserva">
                            <label for="hora">Hora</label>
                            <input type="time" id="hora" name="hora" required>
                        </div>
                    </div>

                    <div class="campo-reserva">
                        <label for="num_personas">Número de personas</label>
                        <select id="num_personas" name="num_personas" required>
                            <option value="">Selecciona una opción</option>
                            <?php for ($i = 1; $i <= 12; $i++): ?>
                                <option value="<?= $i ?>"><?= $i ?> persona<?= $i > 1 ? 's' : '' ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>

<!-- SELECCIÓN DE MESAS DISPONIBLES -->
<div class="selector-mesas">
    <h3>Elige tu mesa</h3>

    <p id="mensaje-mesas" role="status" aria-live="polite">
        Selecciona una fecha, hora y número de personas
        para consultar la disponibilidad.
    </p>

    <div
        id="mesas-disponibles"
        class="mesas-disponibles"
        aria-label="Mesas disponibles">
    </div>

    <input
        type="hidden"
        name="id_mesa"
        id="id_mesa"
        required>
</div>


                    <button
    type="submit"
    class="boton-reservar"
    id="confirmar-reserva"
    disabled>
    Confirmar reservación
</button>

                    <p class="reservas-nota">
    Cada reservación contempla un periodo de 2 horas.
    La disponibilidad se verifica nuevamente al confirmar.
</p>
                </form>
            </div>
        </section>

        <!-- ===== SOBRE NOSOTROS ===== -->
        <section id="nosotros" class="seccion-nosotros">
            <div class="contenedor nosotros-contenido revelar">
                <span class="etiqueta-seccion">NUESTRA HISTORIA</span>
                <h2>Más que comida, momentos.</h2>
                <p>
                    <?= escapar(
                        !empty($restaurante['historia'])
                            ? $restaurante['historia']
                            : 'Un espacio donde la buena comida reúne a las personas.'
                    ) ?>
                </p>
                <?php if (!empty($fotosHistoria)): ?>
                    <div class="galeria-historia" aria-label="Fotografías de nuestra historia">
                        <?php foreach ($fotosHistoria as $foto): ?>
                            <img
                                src="../<?= escapar(ltrim((string)$foto['imagen'], '/')) ?>"
                                alt="<?= escapar(!empty($foto['descripcion']) ? $foto['descripcion'] : 'Fotografía del restaurante') ?>"
                                loading="lazy"
                                tabindex="0">
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <a href="#inicio" class="boton boton-principal">Volver al inicio</a>
            </div>
        </section>

    </main>

    <!-- ===== PIE DE PÁGINA ===== -->
    <footer class="pie-pagina">
        <p><?= escapar($restaurante['nombre'] ?? 'MipiWeb') ?> · Creado por equipo de diseño MIPI_SD</p>
    </footer>

</body>
</html>