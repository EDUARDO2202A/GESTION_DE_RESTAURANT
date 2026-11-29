<?php
require_once __DIR__ . '/../config/verificar_sesion.php';

if (sesionIniciada()) {
    header('Location: panel_pos.php');
    exit;
}

$token = obtenerTokenCSRF();

$errores = [
    'campos' => 'Completa usuario y contraseña.',
    'inactivo' => 'Usuario o contraseña incorrectos.',
    'credenciales' => 'Usuario o contraseña incorrectos.',
    'csrf' => 'La sesión del formulario expiró. Intenta nuevamente.',
    'servidor' => 'No se pudo iniciar sesión. Intenta nuevamente más tarde.',
];
$msgError = $errores[$_GET['error'] ?? ''] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MipiWeb POS - Iniciar sesión</title>
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body class="login-page">
    <form class="card" action="../controladores/LoginController.php" method="POST">
        <h2>Iniciar Sesión</h2>
        <?php if ($msgError): ?>
            <div class="error"><?= htmlspecialchars($msgError, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <input type="hidden" name="accion" value="login">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">

        <label for="usuario">Usuario de trabajo</label>
        <input type="text" id="usuario" name="usuario" autocomplete="username" required>

        <label for="contrasena">Contraseña</label>
        <input type="password" id="contrasena" name="contrasena" autocomplete="current-password" required>

        <button type="submit">Entrar</button>
    </form>
</body>
</html>
