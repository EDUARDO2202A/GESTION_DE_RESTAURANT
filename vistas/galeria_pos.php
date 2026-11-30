
<?php
require_once __DIR__ . '/../config/verificar_sesion.php';
require_once __DIR__ . '/../modelos/GaleriaModel.php';

// Solo administradores
verificarSesion(['administrador']);

$modelo = new GaleriaModel();
$fotos = $modelo->listarTodas();

$token = obtenerTokenCSRF();

$mensajesOk = [
    'creada' => 'Fotografía agregada correctamente.',
    'editada' => 'Información actualizada.',
    'reemplazada' => 'Fotografía reemplazada.',
    'estado' => 'Visibilidad actualizada.',
    'eliminada' => 'Fotografía eliminada.'
];

$mensajesError = [
    'imagen' => 'Selecciona una imagen JPG, PNG o WebP de máximo 2 MB.',
    'datos' => 'Revisa la descripción y el orden.',
    'csrf' => 'La sesión expiró. Actualiza la página.',
    'metodo' => 'Operación no permitida.',
    'accion' => 'Acción desconocida.',
    'no_encontrada' => 'La fotografía ya no existe.',
    'servidor' => 'Ocurrió un error al guardar los cambios.'
];

$ok = $mensajesOk[$_GET['ok'] ?? ''] ?? '';
$error = $mensajesError[$_GET['error'] ?? ''] ?? '';

function escaparGaleria($valor): string {
    return htmlspecialchars(
        (string)$valor,
        ENT_QUOTES,
        'UTF-8'
    );
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>MipiWeb POS - Galería</title>

    <link rel="stylesheet"
          href="assets/css/galeria_pos.css">
</head>

<body>

<header class="encabezado">
    <div>
        <h1>Galería del restaurante</h1>
        <p>Administra las fotografías de Nuestra historia.</p>
    </div>

    <a href="panel_pos.php">Volver al panel</a>
</header>

<main class="contenedor">

    <?php if ($ok): ?>
        <p class="mensaje exito">
            <?= escaparGaleria($ok) ?>
        </p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p class="mensaje error">
            <?= escaparGaleria($error) ?>
        </p>
    <?php endif; ?>

    <!-- AGREGAR NUEVA FOTOGRAFÍA -->
    <section class="tarjeta">

        <h2>Agregar fotografía</h2>

        <form
            action="../controladores/GaleriaController.php"
            method="POST"
            enctype="multipart/form-data"
            class="formulario">

            <input type="hidden"
                   name="accion"
                   value="crear">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= escaparGaleria($token) ?>">

            <label>
                Fotografía
                <input
                    type="file"
                    name="imagen"
                    accept="image/jpeg,image/png,image/webp"
                    required>
            </label>

            <label>
                Descripción
                <input
                    type="text"
                    name="descripcion"
                    maxlength="200"
                    placeholder="Ej. Interior del restaurante">
            </label>

            <label>
                Orden de aparición
                <input
                    type="number"
                    name="orden"
                    min="0"
                    value="0"
                    required>
            </label>

            <button type="submit">
                Agregar fotografía
            </button>
        </form>
    </section>

    <!-- FOTOGRAFÍAS REGISTRADAS -->
    <section class="tarjeta">

        <h2>Fotografías registradas</h2>

        <?php if (empty($fotos)): ?>

            <p>Todavía no has agregado fotografías.</p>

        <?php else: ?>

            <div class="lista-fotos">

                <?php foreach ($fotos as $foto): ?>
                    <?php
                    $activa = filter_var(
                        $foto['activo'],
                        FILTER_VALIDATE_BOOLEAN
                    );
                    ?>

                    <article class="foto-card">

                        <img
                            src="../<?= escaparGaleria(ltrim($foto['imagen'], '/')) ?>"
                            alt="<?= escaparGaleria($foto['descripcion'] ?? 'Fotografía del restaurante') ?>"
                            loading="lazy">

                        <div class="foto-contenido">

                            <span class="<?= $activa ? 'estado-activo' : 'estado-inactivo' ?>">
                                <?= $activa ? 'Visible' : 'Oculta' ?>
                            </span>

                            <!-- EDITAR -->
                            <form
                                action="../controladores/GaleriaController.php"
                                method="POST"
                                class="formulario">

                                <input type="hidden"
                                       name="accion"
                                       value="editar">

                                <input type="hidden"
                                       name="csrf_token"
                                       value="<?= escaparGaleria($token) ?>">

                                <input type="hidden"
                                       name="id_imagen"
                                       value="<?= (int)$foto['id_imagen'] ?>">

                                <label>
                                    Descripción
                                    <input
                                        type="text"
                                        name="descripcion"
                                        maxlength="200"
                                        value="<?= escaparGaleria($foto['descripcion'] ?? '') ?>">
                                </label>

                                <label>
                                    Orden
                                    <input
                                        type="number"
                                        name="orden"
                                        min="0"
                                        value="<?= (int)$foto['orden'] ?>">
                                </label>

                                <button type="submit">
                                    Guardar cambios
                                </button>
                            </form>

                            <!-- REEMPLAZAR IMAGEN -->
                            <form
                                action="../controladores/GaleriaController.php"
                                method="POST"
                                enctype="multipart/form-data"
                                class="formulario">

                                <input type="hidden"
                                       name="accion"
                                       value="reemplazar">

                                <input type="hidden"
                                       name="csrf_token"
                                       value="<?= escaparGaleria($token) ?>">

                                <input type="hidden"
                                       name="id_imagen"
                                       value="<?= (int)$foto['id_imagen'] ?>">

                                <label>
                                    Reemplazar fotografía
                                    <input
                                        type="file"
                                        name="imagen"
                                        accept="image/jpeg,image/png,image/webp"
                                        required>
                                </label>

                                <button type="submit" class="boton-secundario">
                                    Reemplazar
                                </button>
                            </form>

                            <!-- ACTIVAR / OCULTAR -->
                            <form
                                action="../controladores/GaleriaController.php"
                                method="POST">

                                <input type="hidden"
                                       name="accion"
                                       value="toggle">

                                <input type="hidden"
                                       name="csrf_token"
                                       value="<?= escaparGaleria($token) ?>">

                                <input type="hidden"
                                       name="id_imagen"
                                       value="<?= (int)$foto['id_imagen'] ?>">

                                <button type="submit" class="boton-secundario">
                                    <?= $activa ? 'Ocultar' : 'Mostrar' ?>
                                </button>
                            </form>

                            <!-- ELIMINAR -->
                            <form
                                action="../controladores/GaleriaController.php"
                                method="POST"
                                onsubmit="return confirm('¿Eliminar esta fotografía permanentemente?');">

                                <input type="hidden"
                                       name="accion"
                                       value="eliminar">

                                <input type="hidden"
                                       name="csrf_token"
                                       value="<?= escaparGaleria($token) ?>">

                                <input type="hidden"
                                       name="id_imagen"
                                       value="<?= (int)$foto['id_imagen'] ?>">

                                <button type="submit" class="boton-eliminar">
                                    Eliminar
                                </button>
                            </form>

                        </div>
                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </section>

</main>

</body>
</html>
