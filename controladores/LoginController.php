<?php
require_once __DIR__ . '/../config/verificar_sesion.php';
require_once __DIR__ . '/../modelos/UsuarioModel.php';

function redirigirLogin(string $error = ''): void {
    $destino = '../vistas/login_pos.php';
    if ($error !== '') {
        $destino .= '?error=' . urlencode($error);
    }
    header('Location: ' . $destino);
    exit;
}

function cerrarSesionPOS(): void {
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $cookie = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $cookie['path'],
            'domain' => $cookie['domain'],
            'secure' => $cookie['secure'],
            'httponly' => $cookie['httponly'],
            'samesite' => $cookie['samesite'] ?? 'Lax',
        ]);
    }

    session_destroy();
}

// Nunca modificar la sesión desde enlaces GET.
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    redirigirLogin();
}

if (!validarTokenCSRF($_POST['csrf_token'] ?? null)) {
    redirigirLogin('csrf');
}

$accion = $_POST['accion'] ?? '';

if ($accion === 'logout') {
    // No permitir que un formulario anónimo cierre sesiones ajenas.
    if (!sesionIniciada()) {
        redirigirLogin();
    }
    cerrarSesionPOS();
    redirigirLogin();
}

if ($accion !== 'login') {
    redirigirLogin();
}

$usuario = $_POST['usuario'] ?? '';
$password = $_POST['contrasena'] ?? '';

if (!is_string($usuario) || !is_string($password)) {
    redirigirLogin('campos');
}
$usuario = trim($usuario);

if ($usuario === '' || $password === '') {
    redirigirLogin('campos');
}

try {
    $modelo = new UsuarioModel();
    $datos = $modelo->obtenerPorUsuario($usuario);

    // Respuesta uniforme para usuarios inexistentes, inactivos o clave incorrecta.
    if (!$datos
        || !filter_var($datos['activo'], FILTER_VALIDATE_BOOLEAN)
        || !is_string($datos['contrasena_hash'] ?? null)
        || !password_verify($password, $datos['contrasena_hash'])
    ) {
        redirigirLogin('credenciales');
    }

    session_regenerate_id(true);
    $_SESSION = [];

    $_SESSION['id_usuario'] = (int)$datos['id_usuario'];
    $_SESSION['nombre'] = $datos['nombre'] . ' ' . $datos['apellidos'];
    $_SESSION['usuario'] = $datos['usuario'];
    $_SESSION['id_rol'] = (int)$datos['id_rol'];
    $_SESSION['rol'] = strtolower($datos['rol']);

    obtenerTokenCSRF();

    header('Location: ../vistas/panel_pos.php');
    exit;
} catch (Throwable $e) {
    error_log('Error de autenticación POS: ' . $e->getMessage());
    redirigirLogin('servidor');
}
