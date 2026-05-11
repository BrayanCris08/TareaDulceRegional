<?php
session_start();
require_once __DIR__ . '/../controller/AuthController.php';
AuthController::verificarSesion();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - Sistema Regional</title>
    <link rel="stylesheet" href="../assetes/css/contacto.css">
</head>
<body>
    <header>
        <section class="lineaSuperior">
            <div class="lineaSupIzquierda">
                <img src="../imagenes/logo.png" alt="Logo">
                <h1>Sistema Regional</h1>
            </div>
            <div class="lineaSupDerecha">
                <a href="quienes.php">Quiénes somos</a>
                <a href="contacto.php">Contacto</a>
            </div>
        </section>
        <section class="lineaInferior">
            <nav>
                <ul>
                    <li><a href="home.php">Inicio</a></li>
                    <li><a href="producto.php">Productos</a></li>
                    <li><a href="cliente.php">Clientes</a></li>
                    <li><a href="pedido.php">Pedidos</a></li>
                    <li><a href="logout.php">Cerrar Sesión</a></li>
                </ul>
            </nav>
        </section>
    </header>

    <main>
        <aside class="menuVertical">
            <ul>
                <li><a href="home.php">Inicio</a></li>
                <li><a href="producto.php">Productos</a></li>
                <li><a href="cliente.php">Clientes</a></li>
                <li><a href="logout.php">Cerrar Sesión</a></li>
            </ul>
        </aside>

        <section class="contenido">
            <div class="panel-clientes">
                <h1>Canales de Atención</h1>
                <p>¿Tienes alguna duda sobre tus pedidos o el funcionamiento del sistema? Estamos aquí para ayudarte.</p>

                <div class="contacto-grid">
                    <div class="tarjeta-contacto">
                        <h3>Atención al Cliente - Doña Solina</h3>
                        <p>📍 Dirección: Av. Centenario, Pucallpa - Perú</p>
                        <p>📞 Teléfono: +51 987 654 321</p>
                        <p>📧 Correo: ventas@donasolina.pe</p>
                        <p>⏰ Horario: Lun - Sáb: 8:00 AM - 8:00 PM</p>
                    </div>

                    <div class="tarjeta-contacto">
                        <h3>Soporte Técnico - Brayan</h3>
                        <p>💻 Desarrollado por: NovaSolutions Soluciones Tecnológicas</p>
                        <p>📧 Soporte: soporte@NovaSolutions.com</p>
                        <p>🚀 Estado del Sistema: Operativo</p>
                        <p>Si experimentas errores en la carga de productos o registros de clientes, por favor contacta a soporte.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>