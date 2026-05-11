<?php

require_once __DIR__ . '/../model/Usuario.php';

class AuthController
{
    public function login(string $usuario, string $clave): bool
    {
        $usuarioModel = new Usuario();
        $user = $usuarioModel->login($usuario, $clave);

        if ($user) {
            $_SESSION['id_usuario'] = $user['id_usuario'];
            $_SESSION['usuario'] = $user['nombre'] ?: $user['contrasena'];
            $_SESSION['contrasena'] = $user['contrasena'];
            return true;
        }
        return false;
    }

    public static function verificarSesion(): void      
    {
        if (empty($_SESSION['id_usuario'])) {
            header('Location: login.php');
            exit;
        }
    }
}