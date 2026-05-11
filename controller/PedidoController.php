<?php
require_once __DIR__ . '/../model/Pedido.php';

class PedidoController {
    private Pedido $modelo;

    public function __construct() {
        $this->modelo = new Pedido();
    }

    public function listar() {
        return $this->modelo->listar();
    }

    public function registrar(array $post): array {
        if (empty($post['idCliente']) || empty($post['idProducto']) || empty($post['txtCantidad'])) {
            return ['ok' => false, 'mensaje' => 'Complete todos los campos obligatorios'];
        }

        $datos = [
            'id_cliente'  => (int)$post['idCliente'],
            'id_producto' => (int)$post['idProducto'],
            'cantidad'    => (int)$post['txtCantidad'],
            'total'       => (float)$post['txtTotal'],
            'estado'      => $post['txtEstado'] ?? 'Pendiente'
        ];

        return $this->modelo->registrar($datos);
    }

    public function eliminar(int $id) {
        return $this->modelo->eliminar($id) 
            ? ['ok' => true, 'mensaje' => 'Pedido eliminado correctamente']
            : ['ok' => false, 'mensaje' => 'No se pudo eliminar el registro'];
    }
}