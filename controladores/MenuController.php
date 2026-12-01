<?php
require_once __DIR__ . '/../config/verificar_sesion.php';
require_once __DIR__ . '/../modelos/MenuModel.php';

verificarSesion(['administrador']);

$modelo = new MenuModel();
$accion = $_POST['accion'] ?? '';

function validarCsrfMenu(): void {
    $token = $_POST['csrf_menu'] ?? '';
    if (
        !is_string($token) ||
        empty($_SESSION['csrf_menu']) ||
        !hash_equals($_SESSION['csrf_menu'], $token)
    ) {
        header('Location: ../vistas/menu_pos.php?error=csrf');
        exit;
    }
}

function subirImagen(): ?string {
    if (!isset($_FILES['imagen']) || $_FILES['imagen']['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('imagen');
    }

    // Máximo 10 MB
    if ((int)$_FILES['imagen']['size'] > 10 * 1024 * 1024) {
        throw new RuntimeException('imagen');
    }

    // Validar contenido real de la imagen (no solo la extensión)
    $info = @getimagesize($_FILES['imagen']['tmp_name']);
    $mimesPermitidos = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    if ($info === false || !isset($mimesPermitidos[$info['mime']])) {
        throw new RuntimeException('imagen');
    }

    $ext = $mimesPermitidos[$info['mime']];
    $carpeta = __DIR__ . '/../vistas/assets/img/productos';
    if (!is_dir($carpeta)) {
        mkdir($carpeta, 0777, true);
    }

    $nombreArchivo = uniqid('prod_', true) . '.' . $ext;
    if (move_uploaded_file($_FILES['imagen']['tmp_name'], $carpeta . '/' . $nombreArchivo)) {
        return 'vistas/assets/img/productos/' . $nombreArchivo;
    }

    throw new RuntimeException('imagen');
}

try {
    if ($accion === 'crear_categoria' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        validarCsrfMenu();
        $nombre = trim($_POST['nombre'] ?? '');
        $area   = $_POST['area'] ?? 'cocina';
        $tipo   = $_POST['tipo'] ?? 'comidas';
        if ($nombre === '' || !in_array($area, ['cocina', 'barra'], true) || !in_array($tipo, ['comidas', 'bebidas', 'postres'], true)) {
            header('Location: ../vistas/menu_pos.php?error=campos');
            exit;
        }
        $modelo->crearCategoria($nombre, $area, $tipo);
        header('Location: ../vistas/menu_pos.php?ok=cat_creada');
        exit;
    }

    if ($accion === 'editar_categoria' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        validarCsrfMenu();
        $id     = (int)($_POST['id_categoria'] ?? 0);
        $nombre = trim($_POST['nombre'] ?? '');
        $area   = $_POST['area'] ?? 'cocina';
        $tipo   = $_POST['tipo'] ?? 'comidas';
        if ($id <= 0 || $nombre === '' || !in_array($area, ['cocina', 'barra'], true) || !in_array($tipo, ['comidas', 'bebidas', 'postres'], true)) {
            header('Location: ../vistas/menu_pos.php?error=campos');
            exit;
        }
        $modelo->actualizarCategoria($id, $nombre, $area, $tipo);
        header('Location: ../vistas/menu_pos.php?ok=cat_editada');
        exit;
    }

    if ($accion === 'crear_producto' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        validarCsrfMenu();
        $idCat  = (int)($_POST['id_categoria'] ?? 0);
        $nombre = trim($_POST['nombre'] ?? '');
        $desc   = trim($_POST['descripcion'] ?? '');
        $precio = (float)($_POST['precio'] ?? -1);

        if ($idCat <= 0 || $nombre === '' || $precio < 0) {
            header('Location: ../vistas/menu_pos.php?error=campos');
            exit;
        }
        $imagen = subirImagen();
        $modelo->crearProducto($idCat, $nombre, $desc, $precio, $imagen);
        header('Location: ../vistas/menu_pos.php?ok=prod_creado');
        exit;
    }

    if ($accion === 'editar_producto' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        validarCsrfMenu();
        $id     = (int)($_POST['id_producto'] ?? 0);
        $idCat  = (int)($_POST['id_categoria'] ?? 0);
        $nombre = trim($_POST['nombre'] ?? '');
        $desc   = trim($_POST['descripcion'] ?? '');
        $precio = (float)($_POST['precio'] ?? -1);

        if ($id <= 0 || $idCat <= 0 || $nombre === '' || $precio < 0) {
            header('Location: ../vistas/menu_pos.php?error=campos');
            exit;
        }
        $imagen = subirImagen();
        $modelo->actualizarProducto($id, $idCat, $nombre, $desc, $precio, $imagen);
        header('Location: ../vistas/menu_pos.php?ok=prod_editado');
        exit;
    }

    if ($accion === 'toggle_producto' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        validarCsrfMenu();
        $id = (int)($_POST['id_producto'] ?? 0);
        if ($id > 0) {
            $modelo->cambiarDisponibilidad($id);
        }
        header('Location: ../vistas/menu_pos.php?ok=prod_estado');
        exit;
    }

    if ($accion === 'eliminar_categoria' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        validarCsrfMenu();
        $id = (int)($_POST['id_categoria'] ?? 0);
        if ($id > 0) {
            $modelo->eliminarCategoria($id);
        }
        header('Location: ../vistas/menu_pos.php?ok=cat_eliminada');
        exit;
    }

    if ($accion === 'eliminar_producto' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        validarCsrfMenu();
        $id = (int)($_POST['id_producto'] ?? 0);
        if ($id > 0) {
            $modelo->eliminarProducto($id);
        }
        header('Location: ../vistas/menu_pos.php?ok=prod_eliminado');
        exit;
    }
} catch (PDOException $e) {
    $err = $e->getCode() === '23503' ? 'en_uso' : 'bd';
    header('Location: ../vistas/menu_pos.php?error=' . $err);
    exit;
} catch (RuntimeException $e) {
    header('Location: ../vistas/menu_pos.php?error=imagen');
    exit;
}

header('Location: ../vistas/menu_pos.php');
exit;