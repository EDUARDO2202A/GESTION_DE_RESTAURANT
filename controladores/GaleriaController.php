
<?php
require_once __DIR__ . '/../config/verificar_sesion.php';
require_once __DIR__ . '/../modelos/GaleriaModel.php';

// Solo los administradores pueden gestionar la galería.
verificarSesion(['administrador']);

function redirigirGaleria(string $tipo, string $mensaje): void {
    header(
        'Location: ../vistas/galeria_pos.php?' .
        $tipo . '=' . urlencode($mensaje)
    );
    exit;
}

// Guarda una imagen validada y devuelve su ruta pública.
function subirImagenHistoria(): string {
    if (
        !isset($_FILES['imagen']) ||
        !is_array($_FILES['imagen']) ||
        ($_FILES['imagen']['error'] ?? null) !== UPLOAD_ERR_OK
    ) {
        throw new InvalidArgumentException('imagen');
    }

    $archivo = $_FILES['imagen'];
    $temporal = $archivo['tmp_name'] ?? '';

    if (
        !is_string($temporal) ||
        !is_uploaded_file($temporal) ||
        !isset($archivo['size']) ||
        !is_numeric($archivo['size']) ||
        (int)$archivo['size'] <= 0 ||
        (int)$archivo['size'] > 2 * 1024 * 1024
    ) {
        throw new InvalidArgumentException('imagen');
    }

    // Validar el contenido real, no solo la extensión.
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($temporal);
    $info = @getimagesize($temporal);

    $formatos = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    if (
        $info === false ||
        !isset($formatos[$mime]) ||
        $info['mime'] !== $mime
    ) {
        throw new InvalidArgumentException('imagen');
    }

    $carpeta = __DIR__ . '/../vistas/assets/img/historia';

    if (!is_dir($carpeta) &&
        !mkdir($carpeta, 0755, true) &&
        !is_dir($carpeta)
    ) {
        throw new RuntimeException('No se pudo crear la carpeta');
    }

    $nombre = 'hist_' . bin2hex(random_bytes(16)) .
              '.' . $formatos[$mime];

    if (!move_uploaded_file($temporal, $carpeta . '/' . $nombre)) {
        throw new RuntimeException('No se pudo guardar la imagen');
    }

    return 'vistas/assets/img/historia/' . $nombre;
}

// Solo permite borrar archivos creados por este controlador.
function borrarArchivoHistoria(?string $ruta): void {
    if (
        !$ruta ||
        !preg_match(
            '#^vistas/assets/img/historia/(hist_[a-f0-9]{32}\.(?:jpg|png|webp))$#',
            $ruta,
            $coincidencias
        )
    ) {
        return;
    }

    $archivo = __DIR__ .
        '/../vistas/assets/img/historia/' .
        $coincidencias[1];

    if (is_file($archivo) && !unlink($archivo)) {
        error_log('No se pudo eliminar una imagen de la galería');
    }
}

// Las operaciones solo se aceptan mediante POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigirGaleria('error', 'metodo');
}

// Validar token CSRF de la sesión.
if (!validarTokenCSRF($_POST['csrf_token'] ?? null)) {
    redirigirGaleria('error', 'csrf');
}

$accion = $_POST['accion'] ?? '';
$nuevaRuta = null;

try {
    $modelo = new GaleriaModel();

    // CREAR FOTOGRAFÍA
    if ($accion === 'crear') {
        $descripcion = $_POST['descripcion'] ?? '';

        $orden = filter_var(
            $_POST['orden'] ?? 0,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 0]]
        );

        if (
            !is_string($descripcion) ||
            mb_strlen(trim($descripcion)) > 200 ||
            $orden === false
        ) {
            throw new InvalidArgumentException('datos');
        }

        $descripcion = trim($descripcion);
        $nuevaRuta = subirImagenHistoria();

        $id = $modelo->crear(
            $nuevaRuta,
            $descripcion !== '' ? $descripcion : null,
            $orden
        );

        if ($id <= 0) {
            throw new RuntimeException('No se registró la imagen');
        }

        redirigirGaleria('ok', 'creada');
    }

    // OBTENER ID PARA LAS DEMÁS OPERACIONES
    $id = filter_var(
        $_POST['id_imagen'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if ($id === false) {
        throw new InvalidArgumentException('datos');
    }

    $foto = $modelo->obtenerPorId($id);

    if (!$foto) {
        redirigirGaleria('error', 'no_encontrada');
    }

    // EDITAR DESCRIPCIÓN Y ORDEN
    if ($accion === 'editar') {
        $descripcion = $_POST['descripcion'] ?? '';

        $orden = filter_var(
            $_POST['orden'] ?? 0,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 0]]
        );

        if (
            !is_string($descripcion) ||
            mb_strlen(trim($descripcion)) > 200 ||
            $orden === false
        ) {
            throw new InvalidArgumentException('datos');
        }

        $descripcion = trim($descripcion);

        if (!$modelo->actualizar(
            $id,
            $descripcion !== '' ? $descripcion : null,
            $orden
        )) {
            redirigirGaleria('error', 'no_encontrada');
        }

        redirigirGaleria('ok', 'editada');
    }

    // REEMPLAZAR IMAGEN
    if ($accion === 'reemplazar') {
        $nuevaRuta = subirImagenHistoria();

        if (!$modelo->actualizarImagen($id, $nuevaRuta)) {
            redirigirGaleria('error', 'no_encontrada');
        }

        // El registro ya apunta a la nueva fotografía.
        $nuevaRuta = null;
        borrarArchivoHistoria($foto['imagen']);

        redirigirGaleria('ok', 'reemplazada');
    }

    // ACTIVAR O DESACTIVAR
    if ($accion === 'toggle') {
        if (!$modelo->cambiarEstado($id)) {
            redirigirGaleria('error', 'no_encontrada');
        }

        redirigirGaleria('ok', 'estado');
    }

    // ELIMINAR
    if ($accion === 'eliminar') {
        if (!$modelo->eliminar($id)) {
            redirigirGaleria('error', 'no_encontrada');
        }

        borrarArchivoHistoria($foto['imagen']);
        redirigirGaleria('ok', 'eliminada');
    }

    redirigirGaleria('error', 'accion');

} catch (InvalidArgumentException $e) {
    if ($nuevaRuta !== null) {
        borrarArchivoHistoria($nuevaRuta);
    }

    redirigirGaleria('error', $e->getMessage());

} catch (Throwable $e) {
    if ($nuevaRuta !== null) {
        borrarArchivoHistoria($nuevaRuta);
    }

    error_log('Error en GaleriaController: ' . $e->getMessage());

    redirigirGaleria('error', 'servidor');
}
