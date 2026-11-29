<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Comprueba la estructura mínima de la sesión autenticada.
 */
function sesionIniciada(): bool {
    return isset($_SESSION['id_usuario'], $_SESSION['rol'])
        && filter_var($_SESSION['id_usuario'], FILTER_VALIDATE_INT) !== false
        && (int)$_SESSION['id_usuario'] > 0
        && is_string($_SESSION['rol'])
        && $_SESSION['rol'] !== '';
}

/**
 * Limita el acceso según los roles autorizados.
 */
function verificarSesion(array $rolesPermitidos = []): void {
    if (!sesionIniciada()) {
        header('Location: ../vistas/login_pos.php');
        exit;
    }

    if ($rolesPermitidos !== [] && !in_array($_SESSION['rol'], $rolesPermitidos, true)) {
        http_response_code(403);
        header('Content-Type: text/html; charset=utf-8');
        echo '<h2>Acceso denegado</h2><p>No tienes permisos para ver esta sección.</p><a href="../vistas/panel_pos.php">Volver al panel</a>';
        exit;
    }
}

/**
 * Token CSRF para formularios de inicio y cierre de sesión.
 * Los módulos existentes mantienen sus propios tokens.
 */
function obtenerTokenCSRF(): string {
    if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token']) || $_SESSION['csrf_token'] === '') {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function validarTokenCSRF($token): bool {
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && is_string($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}
