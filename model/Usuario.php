<?php
require_once '../config/Database.php';

class Usuario {
    private PDO $pdo;

    public function __construct() {
        $database = new Database(); 
        $this->pdo = $database->conectar();
    }

    public function Login(string $nombre, string $clave): ?array {
        $sql = "SELECT * FROM usuario WHERE nombre_usuario = :nombre LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['nombre' => $nombre]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$usuario) {
            return null;
        }

        if ($clave === $usuario['contrasena'] || password_verify($clave, $usuario['contrasena'])) {
            return $usuario;
        }

        return null;
    }
}
?>