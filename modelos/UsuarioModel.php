
<?php

require_once __DIR__ . '/conexion.php';

class UsuarioModel {

    private PDO $pdo;

    public function __construct() {
        $db = new Conexion();
        $this->pdo = $db->conectar();
    }

    // Buscar usuario para autenticación.
    public function obtenerPorUsuario(string $usuario) {

        $sql = "SELECT
                    u.id_usuario,
                    u.nombre,
                    u.apellidos,
                    u.usuario,
                    u.contrasena_hash,
                    u.activo,
                    r.id_rol,
                    r.nombre AS rol
                FROM usuarios u
                INNER JOIN roles r
                    ON u.id_rol = r.id_rol
                WHERE u.usuario = :usuario
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':usuario' => $usuario]);

        return $stmt->fetch();
    }

    // Obtener todos los usuarios.
    public function listarTodos(): array {

        $sql = "SELECT
                    u.id_usuario,
                    u.nombre,
                    u.apellidos,
                    u.usuario,
                    u.activo,
                    r.id_rol,
                    r.nombre AS rol
                FROM usuarios u
                INNER JOIN roles r
                    ON u.id_rol = r.id_rol
                ORDER BY u.id_usuario ASC";

        return $this->pdo->query($sql)->fetchAll();
    }

    // Obtener los roles disponibles.
    public function listarRoles(): array {

        $sql = "SELECT id_rol, nombre
                FROM roles
                ORDER BY id_rol ASC";

        return $this->pdo->query($sql)->fetchAll();
    }

    // Buscar un usuario por su identificador.
    public function obtenerPorId(int $id) {

        $sql = "SELECT
                    id_usuario,
                    id_rol,
                    nombre,
                    apellidos,
                    usuario,
                    activo
                FROM usuarios
                WHERE id_usuario = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch();
    }

    // Crear un usuario.
    public function crear(
        int $idRol,
        string $nombre,
        string $apellidos,
        string $usuario,
        string $password
    ): bool {

        $sql = "INSERT INTO usuarios (
                    id_rol,
                    nombre,
                    apellidos,
                    usuario,
                    contrasena_hash,
                    activo
                )
                VALUES (
                    :id_rol,
                    :nombre,
                    :apellidos,
                    :usuario,
                    :hash,
                    true
                )";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':id_rol' => $idRol,
            ':nombre' => $nombre,
            ':apellidos' => $apellidos,
            ':usuario' => $usuario,
            ':hash' => password_hash(
                $password,
                PASSWORD_DEFAULT
            )
        ]);
    }

    // Actualizar datos de un usuario.
    public function actualizar(
        int $id,
        int $idRol,
        string $nombre,
        string $apellidos,
        string $usuario,
        ?string $password = null
    ): bool {

        // Campos que siempre se actualizan.
        $campos = [
            'id_rol = :id_rol',
            'nombre = :nombre',
            'apellidos = :apellidos',
            'usuario = :usuario'
        ];

        $parametros = [
            ':id' => $id,
            ':id_rol' => $idRol,
            ':nombre' => $nombre,
            ':apellidos' => $apellidos,
            ':usuario' => $usuario
        ];

        // La contraseña solo cambia si se proporciona.
        if ($password !== null && $password !== '') {

            $campos[] = 'contrasena_hash = :hash';

            $parametros[':hash'] = password_hash(
                $password,
                PASSWORD_DEFAULT
            );
        }

        $sql = "UPDATE usuarios
                SET " . implode(', ', $campos) . "
                WHERE id_usuario = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute($parametros);
    }

    // Activar o desactivar un usuario.
    public function cambiarEstado(int $id): bool {

        $sql = "UPDATE usuarios
                SET activo = NOT activo
                WHERE id_usuario = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() > 0;
    }
}
