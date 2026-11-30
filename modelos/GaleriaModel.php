
<?php
require_once __DIR__ . '/conexion.php';

class GaleriaModel {

    private PDO $pdo;

    public function __construct() {
        $conexion = new Conexion();
        $this->pdo = $conexion->conectar();
    }

    // Obtener fotografías activas para inicio.php
    public function listarActivas(): array {
        $sql = "SELECT *
                FROM galeria_historia
                WHERE activo = TRUE
                ORDER BY orden ASC, id_imagen ASC";

        return $this->pdo->query($sql)->fetchAll();
    }

    // Obtener todas las fotografías para el administrador
    public function listarTodas(): array {
        $sql = "SELECT *
                FROM galeria_historia
                ORDER BY orden ASC, id_imagen ASC";

        return $this->pdo->query($sql)->fetchAll();
    }

    // Buscar una fotografía por su ID
    public function obtenerPorId(int $idImagen): ?array {
        $sql = "SELECT *
                FROM galeria_historia
                WHERE id_imagen = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $idImagen]);

        $imagen = $stmt->fetch();

        return $imagen ?: null;
    }

    // Registrar una fotografía nueva
    public function crear(
        string $ruta,
        ?string $descripcion,
        int $orden
    ): int {

        $sql = "INSERT INTO galeria_historia
                    (imagen, descripcion, orden, activo)
                VALUES
                    (:imagen, :descripcion, :orden, TRUE)
                RETURNING id_imagen";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':imagen' => $ruta,
            ':descripcion' => $descripcion,
            ':orden' => $orden
        ]);

        return (int)$stmt->fetchColumn();
    }

    // Actualizar descripción y orden
    public function actualizar(
        int $idImagen,
        ?string $descripcion,
        int $orden
    ): bool {

        $sql = "UPDATE galeria_historia
                SET descripcion = :descripcion,
                    orden = :orden
                WHERE id_imagen = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':descripcion' => $descripcion,
            ':orden' => $orden,
            ':id' => $idImagen
        ]);

        return $stmt->rowCount() === 1;
    }

    // Cambiar la fotografía manteniendo su registro
    public function actualizarImagen(
        int $idImagen,
        string $ruta
    ): bool {

        $sql = "UPDATE galeria_historia
                SET imagen = :imagen
                WHERE id_imagen = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            ':imagen' => $ruta,
            ':id' => $idImagen
        ]);

        return $stmt->rowCount() === 1;
    }

    // Activar o desactivar una fotografía
    public function cambiarEstado(int $idImagen): bool {
        $sql = "UPDATE galeria_historia
                SET activo = NOT activo
                WHERE id_imagen = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $idImagen]);

        return $stmt->rowCount() === 1;
    }

    // Eliminar el registro de una fotografía
    public function eliminar(int $idImagen): bool {
        $sql = "DELETE FROM galeria_historia
                WHERE id_imagen = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $idImagen]);

        return $stmt->rowCount() === 1;
    }
}
