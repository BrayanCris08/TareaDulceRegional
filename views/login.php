<?php
session_start();
require_once __DIR__ . '/../controller/AuthController.php';
$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['txtUser'] ?? '');
    $clave = trim($_POST['txtPass'] ?? '');
    if ($nombre === '' || $clave === '') {
        $mensaje = 'Complete todos los campos';
    } else {
        $auth = new AuthController();
        if ($auth->login($nombre, $clave)) {
            header('Location: home.php');
            exit;
        }
        $mensaje = 'Usuario o Clave incorrectos';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index, follow">
    <meta name="description" content="Software dulces regionales, util y facil de usar">
    <meta name="keywords" content="Dulces Regionales", facil, interactivo> 
    <meta name="author" content="BC TECH, Dulcería">

    <link rel="stylesheet" href="../assetes/css/login.css">
    <link rel="icon" href="../imagenes/iconoPag.ico">
    <title>Login Dulces Regionales</title>
</head>
<body>
    <header>
        <main class="caja">
            <form action="" method="POST" id="frmLogin">
                <img src="../imagenes/login.png" alt="Logo empresarial">
                <h1>Acceso al sistema</h1>
                <h2>Dulces Regionales</h2>
                <p>Credenciales</p>
                <input type="text" name="txtUser" id="txtUser" placeholder="Ingresar Usuario" required>
                <input type="password" name="txtPass" id="txtPass" placeholder="Ingresa Contraseña" required>
                <div class="buttons">
                    <button type="submit" id="btnPrimary">Ingresar</button>
                    <button type="reset" id="btnSecondary">Cancelar</button>
                </div>
            </form>
        </main>
    </Header>
</body>
</html>