<?php
require_once __DIR__ . '/../model/Producto.php';

class ProductoController {
    private Producto $modelo;

    public function __construct() {
        $this->modelo = new Producto();
    }

    public function listar() { return $this->modelo->listar(); }

    public function obtenerPorId($id) { return $this->modelo->obtenerPorId($id); }

    public function registrar(array $post): array {
        $val = $this->validar($post);
        if (!$val['ok']) return $val;

        try {
            if ($this->modelo->registrar($val['datos']) > 0) {
                return ['ok' => true, 'mensaje' => 'Producto guardado exitosamente'];
            }
            return ['ok' => false, 'mensaje' => 'Error al guardar'];
        } catch (Exception $e) {
            return ['ok' => false, 'mensaje' => 'Error: ' . $e->getMessage()];
        }
    }

    public function eliminar($id) {
        try {
            return $this->modelo->eliminar($id) 
                ? ['ok' => true, 'mensaje' => 'Producto eliminado']
                : ['ok' => false, 'mensaje' => 'No se pudo eliminar'];
        } catch (Exception $e) {
            return ['ok' => false, 'mensaje' => 'Tiene pedidos asociados'];
        }
    }

    private function validar($post): array {
        $nombre = trim($post['txtNombre'] ?? '');
        $precio = $post['txtPrecio'] ?? 0;
        $stock  = $post['txtStock'] ?? 0;

        if ($nombre === '' || $precio <= 0) {
            return ['ok' => false, 'mensaje' => 'Nombre y Precio son requeridos'];
        }

        return [
            'ok' => true,
            'datos' => [
                'nombre'      => $nombre,
                'categoria'   => trim($post['txtCategoria'] ?? 'General'),
                'region'      => trim($post['txtRegion'] ?? 'Ucayali'),
                'precio'      => (float)$precio,
                'stock'       => (int)$stock,
                'descripcion' => trim($post['txtDescripcion'] ?? '')
            ]
        ];
    }
}