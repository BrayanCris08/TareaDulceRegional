<?php
require_once __DIR__ . '/../config/Database.php';

class Pedido {
    private PDO $pdo;

    public function __construct() {
        $database = new Database();
        $this->pdo = $database->conectar();
    }

    public function listar(): array {
        $sql = "SELECT p.*, c.nombre as cliente_nombre, c.apellido as cliente_apellido, 
                       pr.nombre_producto as producto_nombre 
                FROM pedido p
                INNER JOIN cliente c ON p.id_cliente = c.id_cliente
                INNER JOIN producto_regional pr ON p.id_producto = pr.id_producto
                ORDER BY p.fecha_pedido DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function registrar(array $datos): array {
        try {
            $this->pdo->beginTransaction();

            $sqlStock = "SELECT stock FROM producto_regional WHERE id_producto = :id FOR UPDATE";
            $stmtStock = $this->pdo->prepare($sqlStock);
            $stmtStock->execute(['id' => $datos['id_producto']]);
            $producto = $stmtStock->fetch(PDO::FETCH_ASSOC);

            if (!$producto || $producto['stock'] < $datos['cantidad']) {
                $this->pdo->rollBack();
                return ['ok' => false, 'mensaje' => 'Stock insuficiente. Disponibles: ' . ($producto['stock'] ?? 0)];
            }

            $sqlPedido = "INSERT INTO pedido (id_cliente, id_producto, fecha_pedido, cantidad, total, estado_pedido) 
                          VALUES (:id_cliente, :id_producto, NOW(), :cantidad, :total, :estado)";
            $stmtPed = $this->pdo->prepare($sqlPedido);
            $stmtPed->execute([
                'id_cliente'  => $datos['id_cliente'],
                'id_producto' => $datos['id_producto'],
                'cantidad'    => $datos['cantidad'],
                'total'       => $datos['total'],
                'estado'      => $datos['estado']
            ]);

            $sqlUpdate = "UPDATE producto_regional SET stock = stock - :cantidad WHERE id_producto = :id";
            $stmtUpd = $this->pdo->prepare($sqlUpdate);
            $stmtUpd->execute([
                'cantidad' => $datos['cantidad'],
                'id'       => $datos['id_producto']
            ]);

            $this->pdo->commit();
            return ['ok' => true, 'mensaje' => 'Pedido procesado y stock actualizado'];

        } catch (Exception $e) {
            $this->pdo->rollBack();
            return ['ok' => false, 'mensaje' => 'Error en el sistema: ' . $e->getMessage()];
        }
    }

    public function eliminar(int $id): bool {
        $sql = "DELETE FROM pedido WHERE id_pedido = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}