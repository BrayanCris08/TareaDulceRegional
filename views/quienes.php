<?php
session_start();
require_once __DIR__ . '/../controller/AuthController.php';
AuthController::verificarSesion();

function e($valor): string {
    return htmlspecialchars((string)($valor ?? ''), ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiénes Somos - Doña Solina</title>
    <link rel="stylesheet" href="../assetes/css/quienes.css">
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
                <div class="historia-seccion">
                    <h2>Dulcería Regional Doña Solina</h2>
                    <p>Fundada con el corazón en las tradiciones de nuestra selva, **Doña Solina** inició como un pequeño emprendimiento familiar dedicado a preservar los sabores auténticos de la región. Con años de experiencia, nos hemos convertido en un referente de calidad en la elaboración de dulces regionales, utilizando insumos naturales y técnicas artesanales.</p>
                    
                    <p>Cada producto que sale de nuestras manos lleva consigo el aroma del cacao, el dulzor de nuestras frutas exóticas y el compromiso de brindar una experiencia única a cada cliente.</p>
                </div>

                <div class="mision-vision">
                    <div class="cuadro">
                        <h3>Nuestra Misión</h3>
                        <p>Endulzar la vida de las familias peruanas ofreciendo productos regionales de la más alta calidad, manteniendo siempre el respeto por nuestras recetas ancestrales y el medio ambiente.</p>
                    </div>
                    <div class="cuadro">
                        <h3>Nuestra Visión</h3>
                        <p>Ser la dulcería líder a nivel nacional, reconocida por nuestra innovación en productos derivados de frutos regionales y por promover la cultura gastronómica de la Amazonía.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>