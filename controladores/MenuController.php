<?php

// Importación de archivos
require_once __DIR__ . '/../config/verificar_sesion.php';
require_once __DIR__ . '/../modelos/MenuModel.php';

// Verificación de sesión y rol
verificarSesion(['administrador']);

// Inicialización del modelo
$modelo = new MenuModel();
$accion = $_POST['accion'] ?? '';

// Validación CSRF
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

// Subir imagen
function subirImagen(): ?string {

    // Verificación del archivo
    if (!isset($_FILES['imagen']) || $_FILES['imagen']['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('imagen');
    }

    // Tamaño máximo de imagen
    if ((int)$_FILES['imagen']['size'] > 10 * 1024 * 1024) {
        throw new RuntimeException('imagen');
    }

    // Formatos de imagen permitidos
    $info = @getimagesize($_FILES['imagen']['tmp_name']);
    $mimesPermitidos = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    if ($info === false || !isset($mimesPermitidos[$info['mime']])) {
        throw new RuntimeException('imagen');
    }

    // Carpeta de almacenamiento
    $ext = $mimesPermitidos[$info['mime']];
    $carpeta = __DIR__ . '/../vistas/assets/img/productos';

    if (!is_dir($carpeta)) {
        mkdir($carpeta, 0777, true);
    }

    // Guardar imagen
    $nombreArchivo = uniqid('prod_', true) . '.' . $ext;

    if (move_uploaded_file($_FILES['imagen']['tmp_name'], $carpeta . '/' . $nombreArchivo)) {
        return 'vistas/assets/img/productos/' . $nombreArchivo;
    }

    throw new RuntimeException('imagen');
}

// Gestión de categorías y productos
try {

    // Crear categoría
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

    // Editar categoría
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

    // Crear producto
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

    // Editar producto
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

    // Cambiar disponibilidad del producto
    if ($accion === 'toggle_producto' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        validarCsrfMenu();
        $id = (int)($_POST['id_producto'] ?? 0);

        if ($id > 0) {
            $modelo->cambiarDisponibilidad($id);
        }

        header('Location: ../vistas/menu_pos.php?ok=prod_estado');
        exit;
    }

    // Eliminar categoría
    if ($accion === 'eliminar_categoria' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        validarCsrfMenu();
        $id = (int)($_POST['id_categoria'] ?? 0);

        if ($id > 0) {
            $modelo->eliminarCategoria($id);
        }

        header('Location: ../vistas/menu_pos.php?ok=cat_eliminada');
        exit;
    }

    // Eliminar producto
    if ($accion === 'eliminar_producto' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        validarCsrfMenu();
        $id = (int)($_POST['id_producto'] ?? 0);

        if ($id > 0) {
            $modelo->eliminarProducto($id);
        }

        header('Location: ../vistas/menu_pos.php?ok=prod_eliminado');
        exit;
    }

// Errores de base de datos
} catch (PDOException $e) {
    $err = $e->getCode() === '23503' ? 'en_uso' : 'bd';
    header('Location: ../vistas/menu_pos.php?error=' . $err);
    exit;

// Errores de imagen
} catch (RuntimeException $e) {
    header('Location: ../vistas/menu_pos.php?error=imagen');
    exit;
}

// Redirección final
header('Location: ../vistas/menu_pos.php');
exit;