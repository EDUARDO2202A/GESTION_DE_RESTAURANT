
<?php

require_once __DIR__ . '/../config/verificar_sesion.php';
require_once __DIR__ . '/../modelos/UsuarioModel.php';

// Solo administradores.
verificarSesion(['administrador']);

$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($metodo !== 'POST') {
    header('Location: ../vistas/usuarios_pos.php');
    exit;
}

// Verificar el token antes de procesar acciones.
$tokenRecibido = $_POST['csrf_usuarios'] ?? '';

if (
    !is_string($tokenRecibido) ||
    empty($_SESSION['csrf_usuarios']) ||
    !hash_equals(
        $_SESSION['csrf_usuarios'],
        $tokenRecibido
    )
) {
    header('Location: ../vistas/usuarios_pos.php?error=csrf');
    exit;
}

$modelo = new UsuarioModel();

$accion = $_POST['accion'] ?? '';
// Centralizar las redirecciones.
function redirigirUsuarios(string $tipo, string $mensaje): void {

    header(
        'Location: ../vistas/usuarios_pos.php?'
        . $tipo . '=' . urlencode($mensaje)
    );

    exit;
}

// Leer datos comunes de creación y edición.
function obtenerDatosUsuario(): array {

    $campos = [
        'nombre',
        'apellidos',
        'usuario',
        'contrasena'
    ];

    $datos = [];

    foreach ($campos as $campo) {
        $valor = $_POST[$campo] ?? '';

        if (!is_string($valor)) {
            redirigirUsuarios('error', 'campos');
        }

        $datos[$campo] = $campo === 'contrasena'
            ? $valor
            : trim($valor);
    }

    $datos['id_rol'] = filter_var(
        $_POST['id_rol'] ?? null,
        FILTER_VALIDATE_INT
    );

    return $datos;
}

// Validar los campos obligatorios.
function datosUsuarioValidos(
    array $datos,
    bool $requiereContrasena = false
): bool {

    if (
        !$datos['id_rol'] ||
        $datos['id_rol'] <= 0 ||
        $datos['nombre'] === '' ||
        $datos['apellidos'] === '' ||
        $datos['usuario'] === ''
    ) {
        return false;
    }

    if (
        $requiereContrasena &&
        $datos['contrasena'] === ''
    ) {
        return false;
    }

    return true;
}

try {

    // CREAR USUARIO
    if ($accion === 'crear' && $metodo === 'POST') {

        $datos = obtenerDatosUsuario();

        if (!datosUsuarioValidos($datos, true)) {
            redirigirUsuarios('error', 'campos');
        }

        $creado = $modelo->crear(
            $datos['id_rol'],
            $datos['nombre'],
            $datos['apellidos'],
            $datos['usuario'],
            $datos['contrasena']
        );

        if (!$creado) {
            redirigirUsuarios('error', 'bd');
        }

        redirigirUsuarios('ok', 'creado');
    }

    // EDITAR USUARIO
    if ($accion === 'editar' && $metodo === 'POST') {

        $id = filter_var(
            $_POST['id_usuario'] ?? null,
            FILTER_VALIDATE_INT
        );

        $datos = obtenerDatosUsuario();

        if (
            !$id ||
            $id <= 0 ||
            !datosUsuarioValidos($datos)
        ) {
            redirigirUsuarios('error', 'campos');
        }

        // Evitar indicar éxito para un ID inexistente.
        if (!$modelo->obtenerPorId($id)) {
            redirigirUsuarios('error', 'campos');
        }

        $actualizado = $modelo->actualizar(
            $id,
            $datos['id_rol'],
            $datos['nombre'],
            $datos['apellidos'],
            $datos['usuario'],
            $datos['contrasena']
        );

        if (!$actualizado) {
            redirigirUsuarios('error', 'bd');
        }

        redirigirUsuarios('ok', 'editado');
    }

    // CAMBIAR ESTADO
    // Compatibilidad temporal con enlaces GET
    // existentes en usuarios_pos.php.
    if ($accion === 'toggle' && $metodo === 'GET') {

        $id = filter_var(
            $_GET['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$id || $id <= 0) {
            redirigirUsuarios('error', 'campos');
        }

        // El administrador no puede desactivarse.
        if ($id === (int)$_SESSION['id_usuario']) {
            redirigirUsuarios('error', 'propio');
        }

        $cambiado = $modelo->cambiarEstado($id);

        if (!$cambiado) {
            redirigirUsuarios('error', 'campos');
        }

        redirigirUsuarios('ok', 'estado');
    }
if ($accion === 'toggle' && $metodo === 'POST') {

    $id = filter_var(
        $_POST['id_usuario'] ?? null,
        FILTER_VALIDATE_INT
    );

    if (!$id || $id <= 0) {
        redirigirUsuarios('error', 'campos');
    }

    // Impedir modificar el estado de la propia cuenta.
    if ($id === (int)$_SESSION['id_usuario']) {
        redirigirUsuarios('error', 'propio');
    }

    // Verificar que exista el usuario.
    if (!$modelo->obtenerPorId($id)) {
        redirigirUsuarios('error', 'campos');
    }

    $cambiado = $modelo->cambiarEstado($id);

    if (!$cambiado) {
        redirigirUsuarios('error', 'bd');
    }

    redirigirUsuarios('ok', 'estado');
}


} catch (PDOException $e) {

    // PostgreSQL: 23505 indica una clave duplicada.
    $codigo = $e->errorInfo[0] ?? $e->getCode();

    if ((string)$codigo === '23505') {
        redirigirUsuarios('error', 'duplicado');
    }

    // Registrar errores inesperados sin mostrarlos.
    error_log(
        'UsuarioController: ' . $e->getMessage()
    );

    redirigirUsuarios('error', 'bd');

} catch (Throwable $e) {

    error_log(
        'UsuarioController: ' . $e->getMessage()
    );

    redirigirUsuarios('error', 'bd');
}

// Acción no reconocida.
header('Location: ../vistas/usuarios_pos.php');
exit;
