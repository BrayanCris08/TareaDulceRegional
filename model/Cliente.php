<?php
require_once __DIR__ . '/../config/Database.php';

class Cliente {
    private PDO $pdo;

    public function __construct() {
        $database = new Database();
        $this->pdo = $database->conectar();
    }

    public function listar(): array {
        // Tabla: cliente | Ordenado por el ID más reciente
        $sql = "SELECT * FROM cliente ORDER BY id_cliente DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId(int $idCliente): ?array {
        $sql = "SELECT * FROM cliente WHERE id_cliente = :id_cliente LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id_cliente' => $idCliente]);
        $cliente = $stmt->fetch(PDO::FETCH_ASSOC);
        return $cliente ?: null;
    }

    public function registrar(array $datos): int {
        // Ajustado a los campos de tu script SQL: nombre, apellido, dni, telefono, direccion, correo
        $sql = "INSERT INTO cliente (nombre, apellido, dni, telefono, direccion, correo) 
                VALUES (:nombre, :apellido, :dni, :telefono, :direccion, :correo)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'nombre'    => $datos['nombre'],
            'apellido'  => $datos['apellido'],
            'dni'       => $datos['dni'],
            'telefono'  => $datos['telefono'],
            'direccion' => $datos['direccion'],
            'correo'    => $datos['correo']
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function actualizar(int $idCliente, array $datos): bool {
        $sql = "UPDATE cliente SET 
                    nombre = :nombre, 
                    apellido = :apellido, 
                    dni = :dni, 
                    telefono = :telefono, 
                    direccion = :direccion, 
                    correo = :correo 
                WHERE id_cliente = :id_cliente";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'nombre'     => $datos['nombre'],
            'apellido'   => $datos['apellido'],
            'dni'        => $datos['dni'],
            'telefono'   => $datos['telefono'],
            'direccion'  => $datos['direccion'],
            'correo'     => $datos['correo'],
            'id_cliente' => $idCliente
        ]);
    }

    public function eliminar(int $idCliente): bool {
        $sql = "DELETE FROM cliente WHERE id_cliente = :id_cliente";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['id_cliente' => $idCliente]);
    }
}
?>