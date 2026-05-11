<?php
require_once __DIR__ . '/../model/Cliente.php';

class ClienteController
{
    public function listar(): array
    {
        $clienteModel = new Cliente();
        return $clienteModel->listar();
    }

    public function obtenerPorId(int $idCliente): ?array
    {
        $clienteModel = new Cliente();
        return $clienteModel->obtenerPorId($idCliente);
    }

    public function registrar(array $post): array
    {
        $validacion = $this->validarDatos($post);

        if (!$validacion['ok']) {
            return $validacion;
        }

        try {
            $clienteModel = new Cliente();
            $idCliente = $clienteModel->registrar($validacion['datos']);

            if ($idCliente > 0) {
                return [
                    'ok' => true,
                    'mensaje' => 'Cliente registrado correctamente'
                ];
            }

            return [
                'ok' => false,
                'mensaje' => 'No se pudo registrar el cliente'
            ];
        } catch (PDOException $e) {
            return [
                'ok' => false,
                'mensaje' => 'Error al registrar el cliente: ' . $e->getMessage()
            ];
        }
    }

    public function actualizar(array $post): array
    {
        $idCliente = (int)($post['idCliente'] ?? 0);

        if ($idCliente <= 0) {
            return [
                'ok' => false,
                'mensaje' => 'Cliente no válido'
            ];
        }

        $validacion = $this->validarDatos($post);

        if (!$validacion['ok']) {
            return $validacion;
        }

        try {
            $clienteModel = new Cliente();
            $actualizado = $clienteModel->actualizar($idCliente, $validacion['datos']);

            if ($actualizado) {
                return [
                    'ok' => true,
                    'mensaje' => 'Cliente actualizado correctamente'
                ];
            }

            return [
                'ok' => false,
                'mensaje' => 'No se pudo actualizar el cliente'
            ];
        } catch (PDOException $e) {
            return [
                'ok' => false,
                'mensaje' => 'Error al actualizar el cliente'
            ];
        }
    }

    public function eliminar(int $idCliente): array
    {
        if ($idCliente <= 0) {
            return [
                'ok' => false,
                'mensaje' => 'Cliente no válido'
            ];
        }

        try {
            $clienteModel = new Cliente();
            $eliminado = $clienteModel->eliminar($idCliente);

            if ($eliminado) {
                return [
                    'ok' => true,
                    'mensaje' => 'Cliente eliminado correctamente'
                ];
            }

            return [
                'ok' => false,
                'mensaje' => 'No se pudo eliminar el cliente'
            ];
        } catch (PDOException $e) {
            return [
                'ok' => false,
                'mensaje' => 'No se puede eliminar el cliente porque tiene pedidos asociados'
            ];
        }
    }

    private function validarDatos(array $post): array
    {
        $nombre = trim($post['txtNombre'] ?? '');
        $apellido = trim($post['txtApellido'] ?? '');
        $dni = trim($post['txtDni'] ?? '');
        $telefono = trim($post['txtTelefono'] ?? '');
        $direccion = trim($post['txtDireccion'] ?? '');
        $correo = trim($post['txtCorreo'] ?? '');

        // Validación de campos obligatorios según BD (nombre, apellido)
        // He incluido DNI como obligatorio por lógica de negocio común
        if ($nombre === '' || $apellido === '' || $dni === '') {
            return [
                'ok' => false,
                'mensaje' => 'Nombre, Apellido y DNI son obligatorios'
            ];
        }

        // Validación de longitudes según script SQL (VARCHAR 100 y 15)
        if (strlen($nombre) > 100 || strlen($apellido) > 100) {
            return [
                'ok' => false,
                'mensaje' => 'Nombre y Apellido no deben superar los 100 caracteres'
            ];
        }

        if (strlen($dni) > 15) {
            return [
                'ok' => false,
                'mensaje' => 'El DNI no debe superar los 15 caracteres'
            ];
        }

        // Validación de correo
        if ($correo !== '' && !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            return [
                'ok' => false,
                'mensaje' => 'Ingrese un formato de correo electrónico válido'
            ];
        }

        return [
            'ok' => true,
            'datos' => [
                'nombre' => $nombre,
                'apellido' => $apellido,
                'dni' => $dni,
                'telefono' => $telefono !== '' ? $telefono : null,
                'direccion' => $direccion !== '' ? $direccion : null,
                'correo' => $correo !== '' ? $correo : null
            ]
        ];
    }
}