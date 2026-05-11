<?php
require_once __DIR__ . '/../config/Database.php';

class Producto {
    private PDO $pdo;

    public function __construct() {
        $database = new Database();
        $this->pdo = $database->conectar();
    }

    public function listar(): array {
        $sql = "SELECT * FROM producto_regional ORDER BY nombre_producto ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId(int $id): ?array {
        $sql = "SELECT * FROM producto_regional WHERE id_producto = :id LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function registrar(array $datos): int {
        $sql = "INSERT INTO producto_regional (nombre_producto, categoria, region_origen, precio, stock, descripcion) 
                VALUES (:nombre, :categoria, :region, :precio, :stock, :descripcion)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'nombre'      => $datos['nombre'],
            'categoria'   => $datos['categoria'],
            'region'      => $datos['region'],
            'precio'      => $datos['precio'],
            'stock'       => $datos['stock'],
            'descripcion' => $datos['descripcion']
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function actualizar(int $id, array $datos): bool {
        $sql = "UPDATE producto_regional SET 
                    nombre_producto = :nombre, categoria = :categoria, 
                    region_origen = :region, precio = :precio, 
                    stock = :stock, descripcion = :descripcion 
                WHERE id_producto = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            'nombre'      => $datos['nombre'],
            'categoria'   => $datos['categoria'],
            'region'      => $datos['region'],
            'precio'      => $datos['precio'],
            'stock'       => $datos['stock'],
            'descripcion' => $datos['descripcion'],
            'id'          => $id
        ]);
    }

    public function eliminar(int $id): bool {
        $sql = "DELETE FROM producto_regional WHERE id_producto = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}