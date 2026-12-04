<?php


require_once __DIR__ . '/../config/verificar_sesion.php';
require_once __DIR__ . '/../modelos/UsuarioModel.php';


verificarSesion(['administrador']);

// Validación del método POST
$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($metodo !== 'POST') {
    header('Location: ../vistas/usuarios_pos.php');
    exit;
}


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

// Función de redirección
function redirigirUsuarios(string $tipo, string $mensaje): void {

    header(
        'Location: ../vistas/usuarios_pos.php?'
        . $tipo . '=' . urlencode($mensaje)
    );

    exit;
}

// Obtener datos del usuario
function obtenerDatosUsuario(): array {

    $campos = [
        'nombre',
        'apellidos',
        'usuario',
        'contrasena'
    ];

    $datos = [];

    // Recorrido y limpieza de campos
    foreach ($campos as $campo) {
        $valor = $_POST[$campo] ?? '';

        if (!is_string($valor)) {
            redirigirUsuarios('error', 'campos');
        }

        $datos[$campo] = $campo === 'contrasena'
            ? $valor
            : trim($valor);
    }

    // Identificador del rol
    $datos['id_rol'] = filter_var(
        $_POST['id_rol'] ?? null,
        FILTER_VALIDATE_INT
    );

    return $datos;
}

// Validación de datos del usuario
function datosUsuarioValidos(
    array $datos,
    bool $requiereContrasena = false
): bool {

    // Campos obligatorios
    if (
        !$datos['id_rol'] ||
        $datos['id_rol'] <= 0 ||
        $datos['nombre'] === '' ||
        $datos['apellidos'] === '' ||
        $datos['usuario'] === ''
    ) {
        return false;
    }

    // Validación de contraseña
    if (
        $requiereContrasena &&
        $datos['contrasena'] === ''
    ) {
        return false;
    }

    return true;
}

// Gestión de usuarios
try {

    // Crear usuario
    if ($accion === 'crear' && $metodo === 'POST') {

        $datos = obtenerDatosUsuario();

        if (!datosUsuarioValidos($datos, true)) {
            redirigirUsuarios('error', 'campos');
        }

        // Guardar nuevo usuario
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

    // Editar usuario
    if ($accion === 'editar' && $metodo === 'POST') {

        $id = filter_var(
            $_POST['id_usuario'] ?? null,
            FILTER_VALIDATE_INT
        );

        $datos = obtenerDatosUsuario();

        // Validación de datos de edición
        if (
            !$id ||
            $id <= 0 ||
            !datosUsuarioValidos($datos)
        ) {
            redirigirUsuarios('error', 'campos');
        }

        // Verificación de existencia del usuario
        if (!$modelo->obtenerPorId($id)) {
            redirigirUsuarios('error', 'campos');
        }

        // Actualizar datos del usuario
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

    // Cambiar estado del usuario mediante GET
    if ($accion === 'toggle' && $metodo === 'GET') {

        $id = filter_var(
            $_GET['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$id || $id <= 0) {
            redirigirUsuarios('error', 'campos');
        }

        // Protección de la propia cuenta
        if ($id === (int)$_SESSION['id_usuario']) {
            redirigirUsuarios('error', 'propio');
        }

        // Activar o desactivar usuario
        $cambiado = $modelo->cambiarEstado($id);

        if (!$cambiado) {
            redirigirUsuarios('error', 'campos');
        }

        redirigirUsuarios('ok', 'estado');
    }

    // Cambiar estado del usuario mediante POST
    if ($accion === 'toggle' && $metodo === 'POST') {

        $id = filter_var(
            $_POST['id_usuario'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$id || $id <= 0) {
            redirigirUsuarios('error', 'campos');
        }

        // Protección de la propia cuenta
        if ($id === (int)$_SESSION['id_usuario']) {
            redirigirUsuarios('error', 'propio');
        }

        // Verificación de existencia del usuario
        if (!$modelo->obtenerPorId($id)) {
            redirigirUsuarios('error', 'campos');
        }

        // Activar o desactivar usuario
        $cambiado = $modelo->cambiarEstado($id);

        if (!$cambiado) {
            redirigirUsuarios('error', 'bd');
        }

        redirigirUsuarios('ok', 'estado');
    }

// Manejo de errores de base de datos
} catch (PDOException $e) {

    // Código de error PostgreSQL
    $codigo = $e->errorInfo[0] ?? $e->getCode();

    // Validación de usuario duplicado
    if ((string)$codigo === '23505') {
        redirigirUsuarios('error', 'duplicado');
    }

    // Registro de errores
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


header('Location: ../vistas/usuarios_pos.php');
exit;