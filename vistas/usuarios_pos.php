<?php

require_once __DIR__ . '/../config/verificar_sesion.php';
require_once __DIR__ . '/../modelos/UsuarioModel.php';

verificarSesion(['administrador']);

// Generar token CSRF para esta sesión.
if (empty($_SESSION['csrf_usuarios'])) {
    $_SESSION['csrf_usuarios'] = bin2hex(random_bytes(32));
}

$modelo = new UsuarioModel();

$usuarios = $modelo->listarTodos();
$roles = $modelo->listarRoles();

// Obtener usuario a editar.
$editando = null;

if (isset($_GET['editar'])) {

    $idEditar = filter_var(
        $_GET['editar'],
        FILTER_VALIDATE_INT
    );

    if ($idEditar && $idEditar > 0) {
        $editando = $modelo->obtenerPorId($idEditar);
    }
}

// Mensajes.
$mensajesOk = [
    'creado' => 'Usuario creado correctamente.',
    'editado' => 'Usuario actualizado correctamente.',
    'estado' => 'Estado del usuario actualizado.'
];

$mensajesError = [
    'campos' => 'Completa todos los campos obligatorios.',
    'duplicado' => 'Ese nombre de usuario ya existe.',
    'propio' => 'No puedes desactivar tu propia cuenta.',
    'bd' => 'No se pudo completar la operación.',
    'csrf' => 'La sesión del formulario expiró. Intenta nuevamente.'
];

$msgOk = $mensajesOk[$_GET['ok'] ?? ''] ?? '';
$msgError = $mensajesError[$_GET['error'] ?? ''] ?? '';

// Escapar valores HTML.
function escaparUsuario($valor): string {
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
    <script src="../assets/pos_scroll.js" defer></script>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>MipiWeb POS - Gestión de Usuarios</title>

    <link
        rel="stylesheet"
        href="assets/css/usuarios_pos.css">
</head>

<body class="usuarios-pos">

    <!-- ENCABEZADO -->
    <div class="top">

        <h1>Gestión de Usuarios</h1>

        <a href="panel_pos.php">
            ← Volver al panel
        </a>

    </div>

    <!-- MENSAJES -->

    <?php if ($msgOk): ?>

        <div class="ok">
            <?= escaparUsuario($msgOk) ?>
        </div>

    <?php endif; ?>

    <?php if ($msgError): ?>

        <div class="error">
            <?= escaparUsuario($msgError) ?>
        </div>

    <?php endif; ?>


    <!-- CREAR / EDITAR USUARIO -->

    <form
        class="box"
        action="../controladores/UsuarioController.php"
        method="POST">

        <h3>
            <?= $editando ? 'Editar usuario' : 'Nuevo usuario' ?>
        </h3>

        <!-- Acción -->
        <input
            type="hidden"
            name="accion"
            value="<?= $editando ? 'editar' : 'crear' ?>">

        <!-- Token CSRF -->
        <input
            type="hidden"
            name="csrf_usuarios"
            value="<?= escaparUsuario($_SESSION['csrf_usuarios']) ?>">

        <?php if ($editando): ?>

            <input
                type="hidden"
                name="id_usuario"
                value="<?= (int)$editando['id_usuario'] ?>">

        <?php endif; ?>


        <div class="grid">

            <!-- NOMBRE -->
            <div>
                <label for="nombre">Nombre</label>

                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    required
                    value="<?= escaparUsuario(
                        $editando['nombre'] ?? ''
                    ) ?>">
            </div>

            <!-- APELLIDOS -->
            <div>
                <label for="apellidos">Apellidos</label>

                <input
                    type="text"
                    id="apellidos"
                    name="apellidos"
                    required
                    value="<?= escaparUsuario(
                        $editando['apellidos'] ?? ''
                    ) ?>">
            </div>

            <!-- USUARIO -->
            <div>
                <label for="usuario">Usuario</label>

                <input
                    type="text"
                    id="usuario"
                    name="usuario"
                    required
                    value="<?= escaparUsuario(
                        $editando['usuario'] ?? ''
                    ) ?>">
            </div>

            <!-- ROL -->
            <div>
                <label for="id_rol">Rol</label>

                <select
                    name="id_rol"
                    id="id_rol"
                    required>

                    <?php foreach ($roles as $r): ?>

                        <option
                            value="<?= (int)$r['id_rol'] ?>"
                            <?= (
                                $editando &&
                                (int)$editando['id_rol'] ===
                                (int)$r['id_rol']
                            ) ? 'selected' : '' ?>>

                            <?= escaparUsuario(
                                ucfirst($r['nombre'])
                            ) ?>

                        </option>

                    <?php endforeach; ?>

                </select>
            </div>

            <!-- CONTRASEÑA -->
            <div>

                <label for="contrasena">
                    <?= $editando
                        ? 'Nueva contraseña (opcional)'
                        : 'Contraseña' ?>
                </label>

                <input
                    type="password"
                    id="contrasena"
                    name="contrasena"
                    autocomplete="new-password"
                    <?= $editando ? '' : 'required' ?>>

            </div>

        </div>

        <!-- BOTÓN PRINCIPAL -->

        <button type="submit">
            <?= $editando
                ? 'Guardar cambios'
                : 'Crear usuario' ?>
        </button>

        <?php if ($editando): ?>

            <a
                href="usuarios_pos.php"
                class="cancelar">

                Cancelar edición
            </a>

        <?php endif; ?>

    </form>


    <!-- LISTADO DE USUARIOS -->

    <div class="box">

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre completo</th>
                    <th>Usuario</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($usuarios as $u): ?>

                    <?php
                    $activo = filter_var(
                        $u['activo'],
                        FILTER_VALIDATE_BOOLEAN
                    );

                    $esCuentaActual =
                        (int)$u['id_usuario'] ===
                        (int)$_SESSION['id_usuario'];
                    ?>

                    <tr>

                        <!-- ID -->
                        <td>
                            <?= (int)$u['id_usuario'] ?>
                        </td>

                        <!-- Nombre completo -->
                        <td>
                            <?= escaparUsuario(
                                $u['nombre'] . ' ' . $u['apellidos']
                            ) ?>
                        </td>

                        <!-- Usuario -->
                        <td>
                            <?= escaparUsuario($u['usuario']) ?>
                        </td>

                        <!-- Rol -->
                        <td>
                            <?= escaparUsuario(
                                ucfirst($u['rol'])
                            ) ?>
                        </td>

                        <!-- Estado -->
                        <td class="<?= $activo
                            ? 'badge-on'
                            : 'badge-off' ?>">

                            <?= $activo ? 'Activo' : 'Inactivo' ?>

                        </td>

                        <!-- ACCIONES -->
                        <td>

                            <!-- Editar -->

                            <a href="usuarios_pos.php?editar=<?= (int)$u['id_usuario'] ?>">
                                Editar
                            </a>

                            |

                            <!-- Activar / Desactivar mediante POST -->

                            <?php if ($esCuentaActual): ?>

                                <span>
                                    Cuenta actual
                                </span>

                            <?php else: ?>

                                <form
                                    action="../controladores/UsuarioController.php"
                                    method="POST"
                                    style="display:inline;">

                                    <input
                                        type="hidden"
                                        name="accion"
                                        value="toggle">

                                    <input
                                        type="hidden"
                                        name="id_usuario"
                                        value="<?= (int)$u['id_usuario'] ?>">

                                    <input
                                        type="hidden"
                                        name="csrf_usuarios"
                                        value="<?= escaparUsuario(
                                            $_SESSION['csrf_usuarios']
                                        ) ?>">

                                    <button
                                        type="submit"
                                        class="btn-accion-usuario">

                                        <?= $activo
                                            ? 'Desactivar'
                                            : 'Activar' ?>

                                    </button>

                                </form>

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</body>
</html>
